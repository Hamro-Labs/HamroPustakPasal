/**
 * Dual Mode Book Entry System - Enhanced UI
 * Handles Automated (OCR) and Manual (AI-Assisted) workflows with local services
 */

document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const modeSelection = document.getElementById('modeSelection');
    const autoSection = document.getElementById('autoSection');
    const manualSection = document.getElementById('manualSection');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const entryForm = document.getElementById('entryFormSection');

    // Buttons
    const btnModeAuto = document.getElementById('btnModeAuto');
    const btnModeManual = document.getElementById('btnModeManual');
    const btnBack = document.querySelectorAll('.btn-back-mode');
    
    // Auto Mode Elements
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    
    // Manual Mode Elements
    const manualInput = document.getElementById('manualInput');
    const btnAnalyzeManual = document.getElementById('btnAnalyzeManual');

    // -- State Management --
    
    function switchMode(mode) {
        modeSelection.style.display = 'none';
        entryForm.style.display = 'block';
        
        if (mode === 'auto') {
            autoSection.style.display = 'block';
            manualSection.style.display = 'none';
        } else if (mode === 'manual') {
            autoSection.style.display = 'none';
            manualSection.style.display = 'block';
            if (manualInput) manualInput.focus();
        } else {
            modeSelection.style.display = 'flex';
            autoSection.style.display = 'none';
            manualSection.style.display = 'none';
            entryForm.style.display = 'none';
        }
    }

    // -- Event Listeners --

    if(btnModeAuto) btnModeAuto.addEventListener('click', () => switchMode('auto'));
    if(btnModeManual) btnModeManual.addEventListener('click', () => switchMode('manual'));
    
    btnBack.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            switchMode('reset');
        });
    });

    // Auto Mode: Drag & Drop
    if (dropZone) {
        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('active');
        });
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('active'));
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('active');
            if (e.dataTransfer.files.length) {
                handleAutoUpload(e.dataTransfer.files[0]);
            }
        });
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length) handleAutoUpload(e.target.files[0]);
        });
    }

    // Manual Mode: Analyze
    if (btnAnalyzeManual) {
        btnAnalyzeManual.addEventListener('click', () => {
            const text = manualInput.value.trim();
            if (!text) {
                showNotification('Please enter some details first.', 'warning');
                return;
            }
            handleManualAnalyze(text);
        });
        
        // Enter key support for textarea
        manualInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && e.ctrlKey) {
                btnAnalyzeManual.click();
            }
        });
    }

    // -- Logic --

    async function handleAutoUpload(file) {
        if (!file.type.startsWith('image/')) {
            showNotification('Please upload a valid image file.', 'error');
            return;
        }
        
        // File size check (10MB)
        if (file.size > 10 * 1024 * 1024) {
            showNotification('File size must be less than 10MB.', 'error');
            return;
        }
        
        setLoading(true, 'Processing Image...', 'Preparing image for OCR analysis...');
        
        // Show preview
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = document.getElementById('previewImage');
            if(img) {
                img.src = e.target.result;
                img.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);

        // Upload with progress
        const formData = new FormData();
        formData.append('mode', 'auto');
        formData.append('image', file);

        try {
            setLoading(true, 'Extracting Text...', 'Running OCR on the image...');
            
            const res = await fetch('book-entry-handler.php', { 
                method: 'POST', 
                body: formData 
            });
            const json = await res.json();
            
            if (json.success) {
                setLoading(true, 'Analyzing with AI...', 'Extracting book metadata...');
                
                // Small delay for visual feedback
                await new Promise(r => setTimeout(r, 500));
                
                populateForm(json.data);
                
                // Set the main form file input
                const mainFileInput = document.querySelector('input[name="cover_image"]');
                if (mainFileInput) {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    mainFileInput.files = dt.files;
                }
                
                showNotification('Book details extracted successfully!', 'success');
            } else {
                showNotification('Error: ' + json.error, 'error');
            }
        } catch (e) {
            console.error(e);
            showNotification('An error occurred during analysis.', 'error');
        } finally {
            setLoading(false);
        }
    }

    async function handleManualAnalyze(text) {
        setLoading(true, 'Analyzing Text...', 'AI is processing your input...');
        
        const formData = new FormData();
        formData.append('mode', 'manual');
        formData.append('user_input', text);

        try {
            const res = await fetch('book-entry-handler.php', { 
                method: 'POST', 
                body: formData 
            });
            const json = await res.json();
            
            if (json.success) {
                populateForm(json.data);
                showNotification('AI analysis complete!', 'success');
            } else {
                showNotification('Error: ' + json.error, 'error');
            }
        } catch (e) {
            console.error(e);
            showNotification('An error occurred.', 'error');
        } finally {
            setLoading(false);
        }
    }

    function populateForm(data) {
        console.log("AI Data:", data);
        
        // Helper
        const setVal = (name, val) => {
            const el = document.querySelector(`[name="${name}"]`);
            if (el) el.value = val || '';
        };

        setVal('title', data.title);
        setVal('author', data.author);
        setVal('isbn', data.isbn);
        setVal('price', data.price_estimate_npr);
        setVal('stock', data.stock || 10);
        setVal('edition', data.edition);
        setVal('publication_year', data.publication_year);
        
        // Textareas
        const shortDescEl = document.getElementById('shortDescription');
        if(shortDescEl) shortDescEl.value = data.description || '';
        
        const keywordsEl = document.getElementById('searchKeywords');
        if(keywordsEl) keywordsEl.value = Array.isArray(data.keywords) ? data.keywords.join(', ') : (data.keywords || '');

        // Dropdown Logic: Publisher
        if (data.publisher) {
            setVal('publisher_name_temp', data.publisher);
            matchDropdownText('publisher_id', data.publisher);
        }

        // Dropdown Logic: Category / Subject
        const categorySearch = data.academic_level || data.subject || data.book_type;
        if (categorySearch) {
             matchDropdownText('category_id', categorySearch);
        }
        
        // Dropdown: Language
        if (data.language) {
            matchDropdownText('language', data.language);
        }

        // Loksewa Specific
        const postContainer = document.getElementById('postFieldContainer');
        if (data.exam_focus) {
            setVal('post_name', data.exam_focus);
            if(postContainer) postContainer.style.display = 'block';
        } else if (data.academic_level && data.academic_level.toLowerCase().includes('loksewa')) {
            if(postContainer) postContainer.style.display = 'block';
        }

        // Show AI suggestions as notes if entities not found
        if (data.publisher) {
            const pubSelect = document.querySelector('select[name="publisher_id"]');
            if (pubSelect && pubSelect.selectedIndex === 0) {
                showAiSuggestion(`Suggested publisher: "${data.publisher}". Please select from list or add new.`);
            }
        }

        if (categorySearch) {
            const catSelect = document.querySelector('select[name="category_id"]');
            if (catSelect && catSelect.selectedIndex === 0) {
                showAiSuggestion(`Suggested category: "${categorySearch}". Please select from list or add new.`);
            }
        }

        // Visual feedback with confidence
        const feedback = document.getElementById('aiFeedback');
        if (feedback) {
            let confidenceHtml = '';
            if (data.confidence) {
                const confParts = [];
                for (const [field, value] of Object.entries(data.confidence)) {
                    const percent = Math.round(value * 100);
                    const color = percent >= 80 ? 'success' : (percent >= 60 ? 'warning' : 'danger');
                    confParts.push(`<span class="badge bg-${color}">${field}: ${percent}%</span>`);
                }
                confidenceHtml = `<div class="mb-2">${confParts.join(' ')}</div>`;
            }
            
            feedback.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>
                            <strong>AI Analysis Complete!</strong>
                            ${confidenceHtml}
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            feedback.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function showAiSuggestion(message) {
        const feedback = document.getElementById('aiFeedback');
        if (feedback) {
            const existing = feedback.innerHTML;
            feedback.innerHTML = existing + `<div class="alert alert-info alert-dismissible fade show mt-2" role="alert"><i class="bi bi-info-circle-fill me-2"></i>${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
        }
    }

    function matchDropdownText(selectName, text) {
        const select = document.querySelector(`select[name="${selectName}"]`);
        if (!select || !text) return;
        
        const lowerText = text.toLowerCase();
        let bestMatch = -1;
        
        for (let i = 0; i < select.options.length; i++) {
            const optText = select.options[i].text.toLowerCase();
            if (optText === lowerText) {
                select.selectedIndex = i;
                return;
            }
            if (optText.includes(lowerText) || lowerText.includes(optText)) {
                bestMatch = i;
            }
        }
        
        if (bestMatch !== -1) select.selectedIndex = bestMatch;
    }

    function setLoading(isLoading, title, status) {
        if (isLoading) {
            if(loadingOverlay) {
                const titleEl = loadingOverlay.querySelector('.loading-text');
                const statusEl = loadingOverlay.querySelector('.service-status-text');
                if(titleEl) titleEl.textContent = title;
                if(statusEl) statusEl.textContent = status || '';
                loadingOverlay.style.display = 'flex';
            }
        } else {
            if(loadingOverlay) loadingOverlay.style.display = 'none';
        }
    }

    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : (type === 'error' ? 'danger' : 'warning')} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);';
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi bi-${type === 'success' ? 'check-circle' : (type === 'error' ? 'x-circle' : 'info-circle')} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }
});
