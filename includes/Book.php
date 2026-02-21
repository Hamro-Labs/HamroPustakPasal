<?php
/**
 * Consolidated Book Model - Handles all book-related database operations
 * Includes: Books, Publishers, Exams, Categories management
 * Integrated with FULLTEXT search functionality
 */

require_once 'db.php';

class BookModel {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // ============================================
    // BOOK CRUD OPERATIONS
    // ============================================
    
    /**
     * Get all books with optional filters and pagination
     */
    public function getAllBooks($options = []) {
        try {
            $sql = "SELECT b.*, 
                            p.name as publisher_name, 
                           p.slug as publisher_slug,
                           c.name as category_name,
                           c.slug as category_slug,
                           e.exam_name,
                           e.exam_type,
                           ROUND(b.price - COALESCE(b.discount_price, 0), 2) as discount_amount,
                           CASE 
                               WHEN b.discount_price > 0 AND b.discount_price < b.price
                               THEN ROUND(((b.price - b.discount_price) / b.price) * 100, 2)
                               ELSE 0 
                           END as discount_percentage
                    FROM books b 
                    LEFT JOIN publishers p ON b.publisher_id = p.id 
                    LEFT JOIN book_categories c ON b.category_id = c.id 
                    LEFT JOIN exams e ON b.exam_id = e.id 
                    WHERE b.deleted_at IS NULL";
            
            $params = [];
            $types = '';
            
            // Apply filters
            if (!empty($options['category_id'])) {
                $sql .= " AND b.category_id = ?";
                $params[] = $options['category_id'];
                $types .= 'i';
            }
            
            if (!empty($options['publisher_id'])) {
                $sql .= " AND b.publisher_id = ?";
                $params[] = $options['publisher_id'];
                $types .= 'i';
            }
            
            if (!empty($options['exam_id'])) {
                $sql .= " AND b.exam_id = ?";
                $params[] = $options['exam_id'];
                $types .= 'i';
            }
            
            if (!empty($options['language'])) {
                $sql .= " AND b.language = ?";
                $params[] = $options['language'];
                $types .= 's';
            }
            
            if (isset($options['is_best_seller'])) {
                $sql .= " AND b.is_best_seller = ?";
                $params[] = (int)$options['is_best_seller'];
                $types .= 'i';
            }
            
            if (isset($options['is_active'])) {
                $sql .= " AND b.is_active = ?";
                $params[] = (int)$options['is_active'];
                $types .= 'i';
            }
            
            if (!empty($options['in_stock'])) {
                $sql .= " AND b.stock > 0";
            }
            
            if (!empty($options['on_discount'])) {
                $sql .= " AND b.discount_price > 0 AND b.discount_price < b.price";
            }
            
            if (!empty($options['search'])) {
                $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.search_keywords LIKE ?)";
                $search = "%{$options['search']}%";
                $params[] = $search;
                $params[] = $search;
                $params[] = $search;
                $types .= 'sss';
            }
            
            // Order by
            $orderBy = $options['order_by'] ?? 'b.created_at';
            $orderDir = strtoupper($options['order_dir'] ?? 'DESC');
            $orderDir = in_array($orderDir, ['ASC', 'DESC']) ? $orderDir : 'DESC';
            $allowedCols = ['b.id', 'b.title', 'b.price', 'b.stock', 'b.created_at', 'b.is_best_seller'];
            $orderBy = in_array($orderBy, $allowedCols) ? $orderBy : 'b.created_at';
            $sql .= " ORDER BY $orderBy $orderDir";
            
            // Pagination
            if (!empty($options['limit'])) {
                $sql .= " LIMIT ?";
                $params[] = (int)$options['limit'];
                $types .= 'i';
                
                if (!empty($options['offset'])) {
                    $sql .= " OFFSET ?";
                    $params[] = (int)$options['offset'];
                    $types .= 'i';
                }
            }
            
            $stmt = $this->conn->prepare($sql);
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getAllBooks() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get book by ID with all related data
     */
    public function getBookById($id) {
        try {
            $stmt = $this->conn->prepare("
                SELECT b.*, 
                       p.name as publisher_name, 
                       p.slug as publisher_slug,
                       p.contact_email as publisher_email,
                       p.contact_phone as publisher_phone,
                       p.website as publisher_website,
                       c.name as category_name,
                       c.slug as category_slug,
                       c.parent_id as category_parent_id,
                       e.exam_name,
                       e.exam_type,
                       e.conducting_body,
                       ROUND(b.price - COALESCE(b.discount_price, 0), 2) as discount_amount,
                       CASE 
                           WHEN b.discount_price > 0 AND b.discount_price < b.price
                           THEN ROUND(((b.price - b.discount_price) / b.price) * 100, 2)
                           ELSE 0 
                       END as discount_percentage
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                LEFT JOIN exams e ON b.exam_id = e.id 
                WHERE b.id = ? AND b.deleted_at IS NULL
            ");
            
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $book = $stmt->get_result()->fetch_assoc();
            
            if ($book) {
                // Get related books
                $book['related_books'] = $this->getRelatedBooks($book['category_id'], $id, 4);
                // Get reviews
                $book['reviews'] = $this->getBookReviews($id);
            }
            
            return $book;
            
        } catch (Exception $e) {
            error_log("BookModel::getBookById() Error: " . $e->getMessage());
            return null;
        }
    }
    

    
    /**
     * Create a new book
     */
    public function createBook($data) {
        try {
            // Validate required fields
            if (empty($data['title']) || empty($data['price'])) {
                throw new Exception("Title and price are required");
            }
            
            if ($data['price'] <= 0) {
                throw new Exception("Price must be greater than 0");
            }
            
            $this->conn->begin_transaction();
            
            $stmt = $this->conn->prepare("
                INSERT INTO books (
                    title, author, publisher_id, category_id, price, discount_price, stock,
                    language, edition, syllabus_year, exam_id, post_name,
                    cover_image, description, search_keywords, 
                    is_best_seller, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            // Extract and sanitize data
            $title = sanitize($this->conn, $data['title']);
            $author = sanitize($this->conn, $data['author'] ?? '');
            $publisher_id = !empty($data['publisher_id']) ? (int)$data['publisher_id'] : null;
            $category_id = !empty($data['category_id']) ? (int)$data['category_id'] : null;
            $price = (float)$data['price'];
            $discount_price = !empty($data['discount_price']) ? (float)$data['discount_price'] : null;
            $stock = (int)($data['stock'] ?? 0);
            $language = sanitize($this->conn, $data['language'] ?? 'Nepali');
            $edition = sanitize($this->conn, $data['edition'] ?? '');
            $syllabus_year = sanitize($this->conn, $data['syllabus_year'] ?? '');
            $exam_id = !empty($data['exam_id']) ? (int)$data['exam_id'] : null;
            $post_name = sanitize($this->conn, $data['post_name'] ?? '');
            $cover_image = sanitize($this->conn, $data['cover_image'] ?? '');
            $description = sanitize($this->conn, $data['description'] ?? '');
            $search_keywords = sanitize($this->conn, $data['search_keywords'] ?? '');
            $is_best_seller = isset($data['is_best_seller']) ? 1 : 0;
            $is_active = isset($data['is_active']) ? 1 : 1;
            
            // Build parameters array dynamically
            $params = [
                $title, $author, $publisher_id, $category_id, $price, $discount_price, $stock,
                $language, $edition, $syllabus_year, $exam_id, $post_name,
                $cover_image, $description, $search_keywords, $is_best_seller, $is_active
            ];
            
            // Build type string
            $types = '';
            foreach ($params as $param) {
                if (is_null($param)) {
                    $types .= 's'; // Use 's' for null values
                } elseif (is_int($param)) {
                    $types .= 'i';
                } elseif (is_float($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
            }
            
            $stmt->bind_param($types, ...$params);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to create book: " . $stmt->error);
            }
            
            $bookId = $this->conn->insert_id;
            $this->conn->commit();
            return $bookId;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log("BookModel::createBook() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update a book
     */
    public function updateBook($id, $data) {
        try {
            $existing = $this->getBookById($id);
            if (!$existing) {
                throw new Exception("Book not found");
            }
            
            $this->conn->begin_transaction();
            
            $fields = [];
            $params = [];
            $types = '';
            
            $allowed_fields = [
                'title', 'author', 'publisher_id', 'category_id', 'price', 'discount_price', 
                'stock', 'language', 'edition', 'syllabus_year', 
                'exam_id', 'post_name', 'cover_image', 'description', 
                'search_keywords', 'is_best_seller', 'is_active'
            ];
            
            foreach ($allowed_fields as $field) {
                if (array_key_exists($field, $data)) {
                    $fields[] = "$field = ?";
                    $value = $data[$field];
                    
                    if (in_array($field, ['publisher_id', 'category_id', 'exam_id', 'stock', 'is_best_seller', 'is_active'])) {
                        if (in_array($field, ['publisher_id', 'category_id', 'exam_id']) && empty($value)) {
                            $params[] = null;
                            $types .= 's'; // Use 's' for null
                        } else {
                            $params[] = (int)$value;
                            $types .= 'i';
                        }
                    } elseif (in_array($field, ['price', 'discount_price'])) {
                        $params[] = (float)$value;
                        $types .= 'd';
                    } else {
                        $params[] = sanitize($this->conn, $value);
                        $types .= 's';
                    }
                }
            }
            
            if (empty($fields)) {
                return false;
            }
            
            $params[] = $id;
            $types .= 'i';
            
            $sql = "UPDATE books SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            
            if (!$stmt) {
                throw new Exception("Prepare failed: " . $this->conn->error);
            }
            
            $stmt->bind_param($types, ...$params);
            
            if (!$stmt->execute()) {
                throw new Exception("Update failed: " . $stmt->error);
            }
            
            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log("BookModel::updateBook() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Soft delete a book
     */
    public function deleteBook($id) {
        try {
            $stmt = $this->conn->prepare("UPDATE books SET deleted_at = NOW(), updated_at = NOW() WHERE id = ? AND deleted_at IS NULL");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            return $stmt->affected_rows > 0;
            
        } catch (Exception $e) {
            error_log("BookModel::deleteBook() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Hard delete a book (use with caution)
     */
    public function hardDeleteBook($id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM books WHERE id = ?");
            $stmt->bind_param('i', $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            error_log("BookModel::hardDeleteBook() Error: " . $e->getMessage());
            return false;
        }
    }
    
    // ============================================
    // SEARCH FUNCTIONALITY
    // ============================================
    
    /**
     * Search books using FULLTEXT index with relevance scoring
     */
    public function searchBooks($keyword, $filters = [], $limit = 20, $offset = 0) {
        try {
            $keyword = sanitize($this->conn, $keyword);
            
            $sql = "
                SELECT b.*, 
                       p.name as publisher_name, 
                       c.name as category_name,
                       MATCH(b.title, b.author, b.search_keywords) AGAINST(? IN NATURAL LANGUAGE MODE) as relevance_score,
                       ROUND(b.price - COALESCE(b.discount_price, 0), 2) as discount_amount
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                WHERE b.deleted_at IS NULL 
                AND b.is_active = 1
                AND (MATCH(b.title, b.author, b.search_keywords) AGAINST(? IN NATURAL LANGUAGE MODE)
                     OR b.title LIKE ? OR b.author LIKE ? OR b.search_keywords LIKE ?)
            ";
            
            $params = [$keyword, $keyword, "%$keyword%", "%$keyword%", "%$keyword%"];
            $types = 'sssss';
            
            // Apply additional filters
            if (!empty($filters['category_id'])) {
                $sql .= " AND b.category_id = ?";
                $params[] = $filters['category_id'];
                $types .= 'i';
            }
            
            if (!empty($filters['publisher_id'])) {
                $sql .= " AND b.publisher_id = ?";
                $params[] = $filters['publisher_id'];
                $types .= 'i';
            }
            
            if (!empty($filters['exam_id'])) {
                $sql .= " AND b.exam_id = ?";
                $params[] = $filters['exam_id'];
                $types .= 'i';
            }
            
            if (!empty($filters['language'])) {
                $sql .= " AND b.language = ?";
                $params[] = $filters['language'];
                $types .= 's';
            }
            
            if (!empty($filters['in_stock'])) {
                $sql .= " AND b.stock > 0";
            }
            
            if (!empty($filters['min_price'])) {
                $sql .= " AND b.price >= ?";
                $params[] = $filters['min_price'];
                $types .= 'd';
            }
            
            if (!empty($filters['max_price'])) {
                $sql .= " AND b.price <= ?";
                $params[] = $filters['max_price'];
                $types .= 'd';
            }
            
            $sql .= " ORDER BY relevance_score DESC, b.created_at DESC LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
            $types .= 'ii';
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::searchBooks() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get search suggestions (autocomplete)
     */
    public function getSearchSuggestions($keyword, $limit = 10) {
        try {
            $keyword = sanitize($this->conn, $keyword);
            
            $sql = "
                SELECT DISTINCT b.id, b.title, b.author, b.price, b.cover_image,
                       c.name as category_name, p.name as publisher_name
                FROM books b 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                WHERE b.deleted_at IS NULL 
                AND b.is_active = 1
                AND (b.title LIKE ? OR b.author LIKE ? OR b.search_keywords LIKE ?)
                ORDER BY b.is_best_seller DESC, b.created_at DESC
                LIMIT ?
            ";
            
            $search = "%$keyword%";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param('sssi', $search, $search, $search, $limit);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getSearchSuggestions() Error: " . $e->getMessage());
            return [];
        }
    }
    
    // ============================================
    // PUBLISHER MANAGEMENT
    // ============================================
    
    /**
     * Get all publishers
     */
    public function getAllPublishers($options = []) {
        try {
            $sql = "SELECT * FROM publishers WHERE is_active = 1";
            $params = [];
            $types = '';
            
            if (!empty($options['with_book_count'])) {
                $sql = "SELECT p.*, COUNT(b.id) as book_count 
                        FROM publishers p 
                        LEFT JOIN books b ON p.id = b.publisher_id AND b.deleted_at IS NULL
                        WHERE p.is_active = 1
                        GROUP BY p.id";
            }
            
            $sql .= " ORDER BY name ASC";
            
            if (!empty($options['limit'])) {
                $sql .= " LIMIT ?";
                $params[] = (int)$options['limit'];
                $types .= 'i';
            }
            
            $stmt = $this->conn->prepare($sql);
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getAllPublishers() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get publisher by ID
     */
    public function getPublisherById($id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM publishers WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
            
        } catch (Exception $e) {
            error_log("BookModel::getPublisherById() Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Create a publisher
     */
    public function createPublisher($data) {
        try {
            $name = sanitize($this->conn, $data['name']);
            $slug = $this->generateSlug($name);
            $contact_email = sanitize($this->conn, $data['contact_email'] ?? '');
            $contact_phone = sanitize($this->conn, $data['contact_phone'] ?? '');
            $address = sanitize($this->conn, $data['address'] ?? '');
            $website = sanitize($this->conn, $data['website'] ?? '');
            $is_active = isset($data['is_active']) ? 1 : 1;
            
            $stmt = $this->conn->prepare("
                INSERT INTO publishers (name, slug, contact_email, contact_phone, address, website, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param('ssssssi', $name, $slug, $contact_email, $contact_phone, $address, $website, $is_active);
            
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
            
        } catch (Exception $e) {
            error_log("BookModel::createPublisher() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update a publisher
     */
    public function updatePublisher($id, $data) {
        try {
            $name = sanitize($this->conn, $data['name']);
            $slug = $this->generateSlug($name);
            $contact_email = sanitize($this->conn, $data['contact_email'] ?? '');
            $contact_phone = sanitize($this->conn, $data['contact_phone'] ?? '');
            $address = sanitize($this->conn, $data['address'] ?? '');
            $website = sanitize($this->conn, $data['website'] ?? '');
            $is_active = isset($data['is_active']) ? 1 : 0;
            
            $stmt = $this->conn->prepare("
                UPDATE publishers SET name=?, slug=?, contact_email=?, contact_phone=?, address=?, website=?, is_active=?
                WHERE id=?
            ");
            
            $stmt->bind_param('ssssssii', $name, $slug, $contact_email, $contact_phone, $address, $website, $is_active, $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            error_log("BookModel::updatePublisher() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete a publisher
     */
    public function deletePublisher($id) {
        try {
            $stmt = $this->conn->prepare("UPDATE publishers SET is_active = 0 WHERE id = ?");
            $stmt->bind_param('i', $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            error_log("BookModel::deletePublisher() Error: " . $e->getMessage());
            return false;
        }
    }
    
    // ============================================
    // EXAM MANAGEMENT
    // ============================================
    
    /**
     * Get all exams
     */
    public function getAllExams($options = []) {
        try {
            $sql = "SELECT * FROM exams WHERE is_active = 1";
            $params = [];
            $types = '';
            
            if (!empty($options['type'])) {
                $sql .= " AND exam_type = ?";
                $params[] = $options['type'];
                $types .= 's';
            }
            
            if (!empty($options['with_book_count'])) {
                $sql = "SELECT e.*, COUNT(b.id) as book_count 
                        FROM exams e 
                        LEFT JOIN books b ON e.id = b.exam_id AND b.deleted_at IS NULL
                        WHERE e.is_active = 1
                        GROUP BY e.id";
            }
            
            $sql .= " ORDER BY exam_name ASC";
            
            $stmt = $this->conn->prepare($sql);
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getAllExams() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get exam by ID
     */
    public function getExamById($id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM exams WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
            
        } catch (Exception $e) {
            error_log("BookModel::getExamById() Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Create an exam
     */
    public function createExam($data) {
        try {
            $exam_name = sanitize($this->conn, $data['exam_name']);
            $slug = $this->generateSlug($exam_name);
            $exam_type = sanitize($this->conn, $data['exam_type'] ?? 'Other');
            $conducting_body = sanitize($this->conn, $data['conducting_body'] ?? '');
            $description = sanitize($this->conn, $data['description'] ?? '');
            $exam_date = !empty($data['exam_date']) ? $data['exam_date'] : null;
            $application_deadline = !empty($data['application_deadline']) ? $data['application_deadline'] : null;
            $is_active = isset($data['is_active']) ? 1 : 1;
            
            $stmt = $this->conn->prepare("
                INSERT INTO exams (exam_name, slug, exam_type, conducting_body, description, exam_date, application_deadline, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param('sssssssi', $exam_name, $slug, $exam_type, $conducting_body, $description, $exam_date, $application_deadline, $is_active);
            
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
            
        } catch (Exception $e) {
            error_log("BookModel::createExam() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update an exam
     */
    public function updateExam($id, $data) {
        try {
            $exam_name = sanitize($this->conn, $data['exam_name']);
            $slug = $this->generateSlug($exam_name);
            $exam_type = sanitize($this->conn, $data['exam_type'] ?? 'Other');
            $conducting_body = sanitize($this->conn, $data['conducting_body'] ?? '');
            $description = sanitize($this->conn, $data['description'] ?? '');
            $exam_date = !empty($data['exam_date']) ? $data['exam_date'] : null;
            $application_deadline = !empty($data['application_deadline']) ? $data['application_deadline'] : null;
            $is_active = isset($data['is_active']) ? 1 : 0;
            
            $stmt = $this->conn->prepare("
                UPDATE exams SET exam_name=?, slug=?, exam_type=?, conducting_body=?, description=?, exam_date=?, application_deadline=?, is_active=?
                WHERE id=?
            ");
            
            $stmt->bind_param('sssssssii', $exam_name, $slug, $exam_type, $conducting_body, $description, $exam_date, $application_deadline, $is_active, $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            error_log("BookModel::updateExam() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete an exam
     */
    public function deleteExam($id) {
        try {
            $stmt = $this->conn->prepare("UPDATE exams SET is_active = 0 WHERE id = ?");
            $stmt->bind_param('i', $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            error_log("BookModel::deleteExam() Error: " . $e->getMessage());
            return false;
        }
    }
    
    // ============================================
    // CATEGORY MANAGEMENT
    // ============================================
    
    /**
     * Get all book categories
     */
    public function getAllCategories($options = []) {
        try {
            $sql = "SELECT * FROM book_categories WHERE is_active = 1";
            $params = [];
            $types = '';
            
            if (!empty($options['parent_id'])) {
                $sql .= " AND parent_id = ?";
                $params[] = $options['parent_id'];
                $types .= 'i';
            } elseif (isset($options['parent_id']) && $options['parent_id'] === 0) {
                $sql .= " AND parent_id IS NULL";
            }
            
            if (!empty($options['with_book_count'])) {
                $sql = "SELECT bc.*, COUNT(b.id) as book_count
                        FROM book_categories bc
                        LEFT JOIN books b ON bc.id = b.category_id AND b.deleted_at IS NULL
                        WHERE bc.is_active = 1
                        GROUP BY bc.id";
            }
            
            if (!empty($options['featured'])) {
                $sql = "SELECT bc.*, COUNT(b.id) as book_count
                        FROM book_categories bc
                        LEFT JOIN books b ON bc.id = b.category_id AND b.deleted_at IS NULL
                        WHERE bc.is_active = 1 AND bc.is_featured = 1
                        GROUP BY bc.id";
            }
            
            $sql .= " ORDER BY sort_order ASC, name ASC";
            
            $stmt = $this->conn->prepare($sql);
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getAllCategories() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get category by ID
     */
    public function getCategoryById($id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM book_categories WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
            
        } catch (Exception $e) {
            error_log("BookModel::getCategoryById() Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get category hierarchy (tree structure)
     */
    public function getCategoryTree() {
        try {
            $categories = $this->getAllCategories();
            $tree = [];
            
            foreach ($categories as $cat) {
                if (empty($cat['parent_id'])) {
                    $cat['subcategories'] = [];
                    foreach ($categories as $subcat) {
                        if ($subcat['parent_id'] == $cat['id']) {
                            $cat['subcategories'][] = $subcat;
                        }
                    }
                    $tree[] = $cat;
                }
            }
            
            return $tree;
            
        } catch (Exception $e) {
            error_log("BookModel::getCategoryTree() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create a category
     */
    public function createCategory($data) {
        try {
            $name = sanitize($this->conn, $data['name']);
            $slug = $this->generateSlug($name);
            $description = sanitize($this->conn, $data['description'] ?? '');
            $parent_id = !empty($data['parent_id']) ? (int)$data['parent_id'] : null;
            $sort_order = (int)($data['sort_order'] ?? 0);
            $is_featured = isset($data['is_featured']) ? 1 : 0;
            $is_active = isset($data['is_active']) ? 1 : 1;
            
            $stmt = $this->conn->prepare("
                INSERT INTO book_categories (name, slug, description, parent_id, sort_order, is_featured, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param('sssiiii', $name, $slug, $description, $parent_id, $sort_order, $is_featured, $is_active);
            
            if ($stmt->execute()) {
                return $this->conn->insert_id;
            }
            return false;
            
        } catch (Exception $e) {
            error_log("BookModel::createCategory() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update a category
     */
    public function updateCategory($id, $data) {
        try {
            $name = sanitize($this->conn, $data['name']);
            $slug = $this->generateSlug($name);
            $description = sanitize($this->conn, $data['description'] ?? '');
            $parent_id = !empty($data['parent_id']) ? (int)$data['parent_id'] : null;
            $sort_order = (int)($data['sort_order'] ?? 0);
            $is_featured = isset($data['is_featured']) ? 1 : 0;
            $is_active = isset($data['is_active']) ? 1 : 0;
            
            $stmt = $this->conn->prepare("
                UPDATE book_categories SET name=?, slug=?, description=?, parent_id=?, sort_order=?, is_featured=?, is_active=?
                WHERE id=?
            ");
            
            $stmt->bind_param('sssiiiii', $name, $slug, $description, $parent_id, $sort_order, $is_featured, $is_active, $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            error_log("BookModel::updateCategory() Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete a category
     */
    public function deleteCategory($id) {
        try {
            $stmt = $this->conn->prepare("UPDATE book_categories SET is_active = 0 WHERE id = ?");
            $stmt->bind_param('i', $id);
            return $stmt->execute();
            
        } catch (Exception $e) {
            error_log("BookModel::deleteCategory() Error: " . $e->getMessage());
            return false;
        }
    }
    
    // ============================================
    // STOCK MANAGEMENT
    // ============================================
    
    /**
     * Update book stock
     */
    public function updateStock($bookId, $quantity, $reason = 'adjustment', $reference_type = null, $reference_id = null) {
        try {
            $this->conn->begin_transaction();
            
            // Get current stock
            $current = $this->getBookById($bookId);
            if (!$current) {
                throw new Exception("Book not found");
            }
            
            $previous_stock = $current['stock'];
            $new_stock = $previous_stock + $quantity;
            
            if ($new_stock < 0) {
                throw new Exception("Stock cannot be negative");
            }
            
            $stmt = $this->conn->prepare("UPDATE books SET stock = ?, updated_at = NOW() WHERE id = ?");
            $stmt->bind_param('ii', $new_stock, $bookId);
            
            if (!$stmt->execute()) {
                throw new Exception("Stock update failed: " . $stmt->error);
            }
            
            // Log to stock_logs table
            $logStmt = $this->conn->prepare("
                INSERT INTO stock_logs (item_id, type, quantity, previous_stock, new_stock, reason, reference_type, reference_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $type = $quantity > 0 ? 'in' : ($quantity < 0 ? 'out' : 'adjustment');
            $logStmt->bind_param(
                'isiiisss',
                $bookId,
                $type,
                $quantity,
                $previous_stock,
                $new_stock,
                $reason,
                $reference_type,
                $reference_id
            );
            
            if (!$logStmt->execute()) {
                throw new Exception("Stock log failed: " . $logStmt->error);
            }
            
            $this->conn->commit();
            return true;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log("BookModel::updateStock() Error: " . $e->getMessage());
            return false;
        }
    }
    
    // ============================================
    // REVIEWS
    // ============================================
    
    /**
     * Get reviews for a book
     */
    public function getBookReviews($bookId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT r.*, u.name as user_name, u.image_url as user_image
                FROM reviews r
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.item_id = ? AND r.item_type = 'book' AND r.is_active = 1
                ORDER BY r.created_at DESC
            ");
            $stmt->bind_param('i', $bookId);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getBookReviews() Error: " . $e->getMessage());
            return [];
        }
    }
    
    // ============================================
    // HELPER METHODS & UTILITIES
    // ============================================
    
    /**
     * Get related books
     */
    public function getRelatedBooks($category_id, $exclude_id, $limit = 4) {
        try {
            $stmt = $this->conn->prepare("
                SELECT b.*, p.name as publisher_name,
                       ROUND(b.price - COALESCE(b.discount_price, 0), 2) as discount_amount
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                WHERE b.category_id = ? 
                AND b.id != ? 
                AND b.is_active = 1 
                AND b.deleted_at IS NULL 
                AND b.stock > 0
                ORDER BY 
                    b.is_best_seller DESC,
                    b.created_at DESC 
                LIMIT ?
            ");
            $stmt->bind_param('iii', $category_id, $exclude_id, $limit);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getRelatedBooks() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get best sellers
     */
    public function getBestSellers($limit = 10) {
        try {
            $stmt = $this->conn->prepare("
                SELECT b.*, p.name as publisher_name, c.name as category_name,
                       ROUND(b.price - COALESCE(b.discount_price, 0), 2) as discount_amount,
                       (SELECT COUNT(*) FROM reviews r WHERE r.item_id = b.id AND r.item_type = 'book' AND r.is_active = 1) as review_count,
                       (SELECT AVG(rating) FROM reviews r WHERE r.item_id = b.id AND r.item_type = 'book' AND r.is_active = 1) as avg_rating
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                WHERE b.is_best_seller = 1 
                AND b.is_active = 1 
                AND b.deleted_at IS NULL 
                AND b.stock > 0
                ORDER BY b.created_at DESC 
                LIMIT ?
            ");
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getBestSellers() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get recently added books
     */
    public function getRecentlyAdded($limit = 10) {
        try {
            $stmt = $this->conn->prepare("
                SELECT b.*, p.name as publisher_name, c.name as category_name 
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                WHERE b.is_active = 1 
                AND b.deleted_at IS NULL 
                ORDER BY b.created_at DESC 
                LIMIT ?
            ");
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getRecentlyAdded() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get books on discount
     */
    public function getOnDiscount($limit = 10) {
        try {
            $stmt = $this->conn->prepare("
                SELECT b.*, 
                       p.name as publisher_name, 
                       c.name as category_name,
                       ROUND(b.price - COALESCE(b.discount_price, 0), 2) as discount_amount,
                       ROUND(((b.price - COALESCE(b.discount_price, 0)) / b.price) * 100, 2) as discount_percentage
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                WHERE b.discount_price > 0 
                AND b.discount_price < b.price 
                AND b.is_active = 1 
                AND b.deleted_at IS NULL 
                AND b.stock > 0
                ORDER BY discount_percentage DESC 
                LIMIT ?
            ");
            $stmt->bind_param('i', $limit);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getOnDiscount() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get low stock books
     */
    public function getLowStock($threshold = 5) {
        try {
            $stmt = $this->conn->prepare("
                SELECT b.*, p.name as publisher_name, c.name as category_name 
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                WHERE b.stock <= ? 
                AND b.stock > 0 
                AND b.is_active = 1 
                AND b.deleted_at IS NULL 
                ORDER BY b.stock ASC
            ");
            $stmt->bind_param('i', $threshold);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getLowStock() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get out of stock books
     */
    public function getOutOfStock() {
        try {
            $stmt = $this->conn->prepare("
                SELECT b.*, p.name as publisher_name, c.name as category_name 
                FROM books b 
                LEFT JOIN publishers p ON b.publisher_id = p.id 
                LEFT JOIN book_categories c ON b.category_id = c.id 
                WHERE b.stock <= 0 
                AND b.is_active = 1 
                AND b.deleted_at IS NULL 
                ORDER BY b.created_at DESC
            ");
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            
        } catch (Exception $e) {
            error_log("BookModel::getOutOfStock() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get statistics
     */
    public function getStatistics() {
        try {
            $stats = [];
            
            // Total books
            $result = $this->conn->query("
                SELECT COUNT(*) as total_books,
                       SUM(stock) as total_stock,
                       COUNT(CASE WHEN is_active = 1 AND deleted_at IS NULL THEN 1 END) as active_books,
                       COUNT(CASE WHEN is_best_seller = 1 THEN 1 END) as best_sellers,
                       COUNT(CASE WHEN stock <= 0 THEN 1 END) as out_of_stock,
                       COUNT(CASE WHEN stock > 0 AND stock <= 5 THEN 1 END) as low_stock
                FROM books 
                WHERE deleted_at IS NULL
            ");
            $stats = $result->fetch_assoc();
            
            // Total value
            $result = $this->conn->query("
                SELECT SUM(price * stock) as total_inventory_value,
                       SUM(CASE WHEN discount_price > 0 THEN discount_price * stock ELSE price * stock END) as total_discounted_value
                FROM books 
                WHERE deleted_at IS NULL AND is_active = 1
            ");
            $stats = array_merge($stats, $result->fetch_assoc());
            
            // By category
            $result = $this->conn->query("
                SELECT c.name as category_name, COUNT(b.id) as book_count
                FROM books b
                LEFT JOIN book_categories c ON b.category_id = c.id
                WHERE b.deleted_at IS NULL AND b.is_active = 1
                GROUP BY b.category_id
                ORDER BY book_count DESC
                LIMIT 5
            ");
            $stats['top_categories'] = $result->fetch_all(MYSQLI_ASSOC);
            
            // By publisher
            $result = $this->conn->query("
                SELECT p.name as publisher_name, COUNT(b.id) as book_count
                FROM books b
                LEFT JOIN publishers p ON b.publisher_id = p.id
                WHERE b.deleted_at IS NULL AND b.is_active = 1
                GROUP BY b.publisher_id
                ORDER BY book_count DESC
                LIMIT 5
            ");
            $stats['top_publishers'] = $result->fetch_all(MYSQLI_ASSOC);
            
            return $stats;
            
        } catch (Exception $e) {
            error_log("BookModel::getStatistics() Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Generate unique slug for book
     */
    private function generateBookSlug($title, $exclude_id = null) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $original_slug = $slug;
        $counter = 1;
        
        while ($this->bookSlugExists($slug, $exclude_id)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * Check if book slug exists
     */
    private function bookSlugExists($slug, $exclude_id = null) {
        $sql = "SELECT id FROM books WHERE slug = ?";
        $params = [$slug];
        $types = 's';
        
        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
            $types .= 'i';
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
    
    /**
     * Generate slug from string
     */
    public function generateSlug($text) {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text)));
    }
    
    /**
     * Get book count
     */
    public function getBookCount() {
        try {
            $result = $this->conn->query("SELECT COUNT(*) as cnt FROM books WHERE deleted_at IS NULL");
            return $result->fetch_assoc()['cnt'];
        } catch (Exception $e) {
            return 0;
        }
    }
    
    public function __destruct() {
        // Connection managed by db.php
    }
}

// ============================================
// HELPER FUNCTIONS FOR QUICK ACCESS
// ============================================

/**
 * Get all books with filters
 */
function get_all_books($options = []) {
    $bookModel = new BookModel();
    return $bookModel->getAllBooks($options);
}

/**
 * Get book by ID
 */
function get_book_by_id($id) {
    $bookModel = new BookModel();
    return $bookModel->getBookById($id);
}

/**
 * Get book by slug
 */
function get_book_by_slug($slug) {
    $bookModel = new BookModel();
    return $bookModel->getBookBySlug($slug);
}

/**
 * Search books
 */
function search_books($keyword, $filters = [], $limit = 20, $offset = 0) {
    $bookModel = new BookModel();
    return $bookModel->searchBooks($keyword, $filters, $limit, $offset);
}

/**
 * Get book search suggestions
 */
function get_book_suggestions($keyword, $limit = 10) {
    $bookModel = new BookModel();
    return $bookModel->getSearchSuggestions($keyword, $limit);
}

/**
 * Get all publishers
 */
function get_all_publishers($options = []) {
    $bookModel = new BookModel();
    return $bookModel->getAllPublishers($options);
}

/**
 * Get all exams
 */
function get_all_exams($options = []) {
    $bookModel = new BookModel();
    return $bookModel->getAllExams($options);
}

/**
 * Get all book categories
 */
function get_all_book_categories($options = []) {
    $bookModel = new BookModel();
    return $bookModel->getAllCategories($options);
}

/**
 * Get book category tree
 */
function get_book_category_tree() {
    $bookModel = new BookModel();
    return $bookModel->getCategoryTree();
}

/**
 * Get best selling books
 */
function get_best_selling_books($limit = 10) {
    $bookModel = new BookModel();
    return $bookModel->getBestSellers($limit);
}

/**
 * Get recently added books
 */
function get_recent_books($limit = 10) {
    $bookModel = new BookModel();
    return $bookModel->getRecentlyAdded($limit);
}

/**
 * Get books on discount
 */
function get_discounted_books($limit = 10) {
    $bookModel = new BookModel();
    return $bookModel->getOnDiscount($limit);
}

/**
 * Get book statistics
 */
function get_book_stats() {
    $bookModel = new BookModel();
    return $bookModel->getStatistics();
}

/**
 * Create a new book
 */
function create_book($data) {
    $bookModel = new BookModel();
    return $bookModel->createBook($data);
}

/**
 * Get book category by ID
 */
function get_book_category_by_id($id) {
    $bookModel = new BookModel();
    return $bookModel->getCategoryById($id);
}

/**
 * Create a book category
 */
function create_book_category($data) {
    $bookModel = new BookModel();
    return $bookModel->createCategory($data);
}

/**
 * Update a book category
 */
function update_book_category($id, $data) {
    $bookModel = new BookModel();
    return $bookModel->updateCategory($id, $data);
}

/**
 * Delete a book category
 */
function delete_book_category($id) {
    $bookModel = new BookModel();
    return $bookModel->deleteCategory($id);
}

/**
 * Update a book
 */
function update_book($id, $data) {
    $bookModel = new BookModel();
    return $bookModel->updateBook($id, $data);
}

/**
 * Update a publisher
 */
function update_publisher($id, $data) {
    $bookModel = new BookModel();
    return $bookModel->updatePublisher($id, $data);
}

/**
 * Update an exam
 */
function update_exam($id, $data) {
    $bookModel = new BookModel();
    return $bookModel->updateExam($id, $data);
}

/**
 * Create a publisher
 */
function create_publisher($data) {
    $bookModel = new BookModel();
    return $bookModel->createPublisher($data);
}

/**
 * Create an exam
 */
function create_exam($data) {
    $bookModel = new BookModel();
    return $bookModel->createExam($data);
}
