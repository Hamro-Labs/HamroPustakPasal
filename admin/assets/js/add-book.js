/**
 * admin/assets/js/add-book.js
 * Professional Logic for Add Book Page
 */
(function($) {
    'use strict';

    const BookManager = {
        keywords: [],

        init: function() {
            console.log('BookManager Initializing (Professional Version)...');
            this.initPlugins();
            this.bindEvents();
            this.initPreview();
        },

        initPlugins: function() {
            // Initialize Select2
            $('.select2').each(function() {
                $(this).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    dropdownParent: $(this).parent()
                });
            });

            // Specific Publisher config
            if ($('#publisher_id').length) {
                $('#publisher_id').select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Select Publisher',
                    allowClear: true,
                    dropdownParent: $('#publisher_id').parent()
                });
            }
        },

        bindEvents: function() {
            const self = this;

            // --- Subcategory Logic ---
            $('#main_category').on('change', function() {
                const parentId = $(this).val();
                const $subCat = $('#category_id');

                console.log('Main category changed:', parentId);

                // Reset and Disable
                $subCat.val(null).trigger('change'); 
                $subCat.prop('disabled', true);
                
                if (parentId) {
                    $subCat.html('<option value="">Loading...</option>').trigger('change');
                    
                    $.ajax({
                        url: 'get_subcategories.php',
                        type: 'GET',
                        data: { parent_id: parentId },
                        dataType: 'json',
                        success: function(res) {
                            if (res.success) {
                                $subCat.html(res.options);
                                $subCat.prop('disabled', false);
                                $subCat.trigger('change');
                            } else {
                                $subCat.html('<option value="">No subcategories</option>').trigger('change');
                                $subCat.prop('disabled', false);
                            }
                        },
                        error: function() {
                            $subCat.html('<option value="">Error charging</option>').trigger('change');
                        }
                    });
                } else {
                    $subCat.html('<option value="">Select Main Category First</option>').trigger('change');
                }
            });

            // --- Title Suggestions ---
            $('#btnGenTitle').on('click', function() {
                const author = $('#author').val();
                const cat = $('#main_category option:selected').text();
                
                if(!author) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Author Required',
                        text: 'Please enter the author name first for better suggestions.'
                    });
                    return;
                }

                const btn = $(this);
                const originalHtml = btn.html();
                btn.html('<span class="spinner-border spinner-border-sm"></span>').prop('disabled', true);

                $.getJSON('description.php', { action: 'suggest_titles', author: author, category: cat })
                    .done(function(res) {
                        if(res.success && res.titles) {
                             let html = '<div class="list-group mt-2 border rounded shadow-sm">';
                             res.titles.forEach(t => {
                                 html += `<button type="button" class="list-group-item list-group-item-action small py-2 d-flex justify-content-between align-items-center" onclick="$('#title').val('${t.replace(/'/g, "\\'")}').trigger('input'); $('#titleSuggestionsContainer').empty();">
                                            <span>${t}</span>
                                            <i class="bi bi-plus-circle text-primary"></i>
                                         </button>`;
                             });
                             html += '</div>';
                             $('#titleSuggestionsContainer').html(html);
                        } else {
                            Swal.fire('Info', 'No specific suggestions found for this criteria.', 'info');
                        }
                    })
                    .always(function() {
                        btn.html(originalHtml).prop('disabled', false);
                    });
            });

            // --- Description Generator ---
            $('#btnGenDesc').on('click', function() {
                const title = $('#title').val();
                const author = $('#author').val();
                const category = $('#main_category option:selected').text();
                
                if(!title) {
                    Swal.fire('Warning', 'Please enter a title before generating description.', 'warning');
                    return;
                }

                const btn = $(this);
                const originalHtml = btn.html();
                const field = $('#description');
                
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Processing...');
                field.prop('disabled', true);

                $.ajax({
                    url: 'description.php',
                    data: { 
                        action: 'generate_description', 
                        title: title, 
                        author: author, 
                        lang: 'mixed',
                        category: category
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.success) {
                            let currentVal = field.val();
                            if(currentVal) currentVal += "\n\n";
                            field.val(currentVal + res.description).trigger('input');
                        } else {
                            Swal.fire('Error', res.message || 'Generation failed', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Connection to generation service failed.', 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalHtml);
                        field.prop('disabled', false);
                    }
                });
            });

            // --- Keyword System ---
            $('#keywordInput').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    const val = $(this).val().trim();
                    if (val) {
                        self.addKeyword(val);
                        $(this).val('');
                    }
                }
            });

            $('#btnMagicKeywords').on('click', function() {
                const title = $('#title').val();
                const author = $('#author').val();
                const category = $('#main_category option:selected').text();
                
                if (!title) {
                    Swal.fire('Info', 'Enter title first to generate magic keywords.', 'info');
                    return;
                }
                
                const btn = $(this);
                const originalHtml = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                $.ajax({
                    url: 'description.php',
                    data: { 
                        action: 'generate_keywords', 
                        title: title, 
                        author: author, 
                        category: category 
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.success && res.keywords) {
                            // res.keywords is usually a comma separated string
                            const tags = res.keywords.split(',');
                            tags.forEach(t => self.addKeyword(t.trim()));
                        } else {
                            // Fallback to local extraction if server fails or returns empty
                            const fallback = (title + ' ' + author).split(/\s+/).filter(t => t.length > 3);
                            fallback.slice(0, 8).forEach(t => self.addKeyword(t.replace(/[^a-zA-Z\u0900-\u097F]/g, '')));
                        }
                    },
                    error: function() {
                        // Fallback on error
                        const fallback = (title + ' ' + author).split(/\s+/).filter(t => t.length > 3);
                        fallback.slice(0, 8).forEach(t => self.addKeyword(t.replace(/[^a-zA-Z\u0900-\u097F]/g, '')));
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(originalHtml);
                    }
                });
            });

            // --- Preview Sync ---
            $('#title').on('input', function() { $('#previewTitle').text($(this).val() || 'New Book Entry'); });
            $('#author').on('input', function() { $('#previewAuthor').text($(this).val() || '-'); });
            $('#price').on('input', function() { 
                const val = parseFloat($(this).val()) || 0;
                $('#previewPrice').text('रु ' + val.toFixed(2));
            });
            $('#main_category').on('change', function() {
                const val = $(this).val();
                const text = $(this).find('option:selected').text();
                $('#previewBadge').text(val ? text : 'Uncategorized');
            });

            // --- Image Preview ---
            $('#cover_image').on('change', function(e) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                         $('#sidebarPreviewImg').html(`<img src="${e.target.result}" class="img-fluid rounded shadow-sm" style="max-height: 250px;">`);
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });

            // --- Form Submit ---
            $('#bookForm').on('submit', function(e) {
                e.preventDefault();
                
                if (!this.checkValidity()) {
                    e.stopPropagation();
                    $(this).addClass('was-validated');
                    return;
                }

                // Sync keywords to hidden field
                $('#search_keywords_hidden').val(self.keywords.join(', '));

                const formData = new FormData(this);
                
                $.ajax({
                    url: 'process_add_book.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Saving Record',
                            text: 'Please wait while we secure your data...',
                            allowOutsideClick: false,
                            didOpen: () => { Swal.showLoading(); }
                        });
                    },
                    success: function(res) {
                        try {
                            const data = typeof res === 'string' ? JSON.parse(res) : res;
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Saved!',
                                    text: 'The book has been added to your inventory.',
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    window.location.href = 'books.php';
                                });
                            } else {
                                Swal.fire('Error', data.message || 'Operation failed.', 'error');
                            }
                        } catch(e) {
                            Swal.fire('Error', 'Invalid server response.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Network or server error encountered.', 'error');
                    }
                });
            });
        },

        addKeyword: function(tag) {
            tag = tag.toLowerCase().replace(/,/g, '').trim();
            if (this.keywords.includes(tag) || !tag) return;
            
            this.keywords.push(tag);
            this.renderKeywords();
        },

        removeKeyword: function(tag) {
            this.keywords = this.keywords.filter(k => k !== tag);
            this.renderKeywords();
        },

        renderKeywords: function() {
            const self = this;
            const container = $('#keywordsContainer');
            container.empty();
            
            this.keywords.forEach(tag => {
                const chip = $(`<span class="keyword-chip">${tag}</span>`);
                const closeBtn = $('<span class="remove-tag">×</span>');
                closeBtn.on('click', () => self.removeKeyword(tag));
                chip.append(closeBtn);
                container.append(chip);
            });
        },
        
        initPreview: function() {
            // Initial price/title sync if values exist
            $('#title').trigger('input');
        }
    };

    $(document).ready(function() {
        BookManager.init();
    });

})(jQuery);
