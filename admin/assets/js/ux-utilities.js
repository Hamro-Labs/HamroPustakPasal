/**
 * Admin UX Utilities
 * Loading states, session timeout, scroll-to-top, etc.
 */

// ==================== LOADING STATES ====================

class LoadingManager {
    constructor() {
        this.createOverlay();
    }
    
    createOverlay() {
        const overlay = document.createElement('div');
        overlay.className = 'loading-overlay';
        overlay.id = 'loadingOverlay';
        overlay.innerHTML = '<div class="loading-spinner"></div>';
        document.body.appendChild(overlay);
    }
    
    show() {
        document.getElementById('loadingOverlay')?.classList.add('active');
    }
    
    hide() {
        document.getElementById('loadingOverlay')?.classList.remove('active');
    }
}

window.loadingManager = new LoadingManager();

// ==================== SESSION TIMEOUT WARNING ====================

class SessionManager {
    constructor(timeoutMinutes = 30, warningMinutes = 5) {
        this.timeout = timeoutMinutes * 60 * 1000;
        this.warning = warningMinutes * 60 * 1000;
        this.warningShown = false;
        this.timer = null;
        this.warningTimer = null;
        
        this.init();
    }
    
    init() {
        this.resetTimer();
        
        // Reset on user activity
        ['mousedown', 'keypress', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, () => this.resetTimer(), true);
        });
    }
    
    resetTimer() {
        this.clearTimers();
        this.warningShown = false;
        this.hideWarning();
        
        // Set warning timer
        this.warningTimer = setTimeout(() => {
            this.showWarning();
        }, this.timeout - this.warning);
        
        // Set logout timer
        this.timer = setTimeout(() => {
            this.logout();
        }, this.timeout);
    }
    
    clearTimers() {
        if (this.timer) clearTimeout(this.timer);
        if (this.warningTimer) clearTimeout(this.warningTimer);
    }
    
    showWarning() {
        if (this.warningShown) return;
        this.warningShown = true;
        
        const warning = document.createElement('div');
        warning.id = 'sessionWarning';
        warning.className = 'session-warning-toast';
        warning.innerHTML = `
            <div class="d-flex gap-3">
                <div class="session-warning-toast-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">Session Expiring Soon</h6>
                    <p class="mb-2 small text-muted">Your session will expire in 5 minutes due to inactivity.</p>
                    <button class="btn btn-primary btn-sm" onclick="window.sessionManager.resetTimer()">
                        Stay Logged In
                    </button>
                </div>
                <button class="btn-close" onclick="window.sessionManager.hideWarning()"></button>
            </div>
        `;
        
        document.body.appendChild(warning);
        
        // Auto-hide after 10 seconds if user doesn't interact
        setTimeout(() => {
            if (this.warningShown && document.getElementById('sessionWarning')) {
                this.hideWarning();
            }
        }, 10000);
    }
    
    hideWarning() {
        const warning = document.getElementById('sessionWarning');
        if (warning) {
            warning.remove();
        }
    }
    
    logout() {
        Swal.fire({
            title: 'Session Expired',
            text: 'Your session has expired due to inactivity. You will be redirected to the login page.',
            icon: 'warning',
            allowOutsideClick: false,
            confirmButtonText: 'Login Again'
        }).then(() => {
            window.location.href = '/hm/admin/logout.php';
        });
    }
}

// Initialize session manager (30 min timeout, 5 min warning)
window.sessionManager = new SessionManager(30, 5);

// ==================== SCROLL TO TOP BUTTON ====================

class ScrollToTop {
    constructor() {
        this.createButton();
        this.bindEvents();
    }
    
    createButton() {
        const btn = document.createElement('button');
        btn.className = 'scroll-to-top';
        btn.id = 'scrollToTop';
        btn.innerHTML = '<i class="bi bi-arrow-up"></i>';
        btn.setAttribute('aria-label', 'Scroll to top');
        btn.onclick = () => this.scrollToTop();
        document.body.appendChild(btn);
    }
    
    bindEvents() {
        window.addEventListener('scroll', () => {
            const btn = document.getElementById('scrollToTop');
            if (window.scrollY > 300) {
                btn?.classList.add('visible');
            } else {
                btn?.classList.remove('visible');
            }
        });
    }
    
    scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
}

new ScrollToTop();

// ==================== FORM AUTO-SAVE ====================

class FormAutoSave {
    constructor(formId, saveInterval = 30000) {
        this.form = document.getElementById(formId);
        if (!this.form) return;
        
        this.saveInterval = saveInterval;
        this.storageKey = `draft_${formId}_${window.location.pathname}`;
        this.timer = null;
        
        this.init();
    }
    
    init() {
        this.checkForDraft();
        this.bindEvents();
    }
    
    checkForDraft() {
        const draft = localStorage.getItem(this.storageKey);
        if (draft) {
            Swal.fire({
                title: 'Draft Found',
                text: 'Would you like to restore your unsaved changes?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Restore',
                cancelButtonText: 'Discard'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.restoreDraft(JSON.parse(draft));
                    showToast('Draft restored', 'success');
                } else {
                    this.clearDraft();
                }
            });
        }
    }
    
    bindEvents() {
        // Save on input
        this.form.addEventListener('input', () => {
            if (this.timer) clearTimeout(this.timer);
            this.timer = setTimeout(() => this.saveDraft(), this.saveInterval);
        });
        
        // Clear draft on successful submit
        this.form.addEventListener('submit', () => {
            this.clearDraft();
        });
        
        // Save before leaving page
        window.addEventListener('beforeunload', () => {
            this.saveDraft();
        });
    }
    
    saveDraft() {
        const formData = new FormData(this.form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            // Skip CSRF tokens and submit buttons
            if (key !== 'csrf_token' && !key.includes('submit')) {
                data[key] = value;
            }
        }
        
        localStorage.setItem(this.storageKey, JSON.stringify({
            data,
            timestamp: Date.now()
        }));
        
        // Show subtle indicator
        this.showSaveIndicator();
    }
    
    restoreDraft(draft) {
        const { data } = draft;
        
        // Special handling for cascading selects
        const mainCategory = data.main_category;
        const subcategory = data.category_id;
        
        // First pass: restore all non-dependent fields
        for (let [key, value] of Object.entries(data)) {
            // Skip cascading selects for now
            if (key === 'main_category' || key === 'category_id') continue;
            
            const field = this.form.querySelector(`[name="${key}"]`);
            if (field) {
                this.restoreFieldValue(field, value);
            }
        }
        
        // Second pass: Handle cascading selects (main_category -> category_id)
        if (mainCategory) {
            const mainCategoryField = this.form.querySelector('[name="main_category"]');
            if (mainCategoryField) {
                this.restoreFieldValue(mainCategoryField, mainCategory);
                
                // Wait for main category to be set, then trigger change to load subcategories
                setTimeout(() => {
                    // Trigger change event to load subcategories
                    if (window.jQuery && jQuery(mainCategoryField).data('select2')) {
                        jQuery(mainCategoryField).val(mainCategory).trigger('change');
                    } else {
                        mainCategoryField.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    
                    // Wait for subcategories to load, then restore subcategory value
                    if (subcategory) {
                        setTimeout(() => {
                            const subcategoryField = this.form.querySelector('[name="category_id"]');
                            if (subcategoryField) {
                                this.restoreFieldValue(subcategoryField, subcategory);
                            }
                        }, 500); // Wait 500ms for AJAX to complete
                    }
                }, 100);
            }
        } else if (subcategory) {
            // If only subcategory is saved (shouldn't happen, but handle it)
            const subcategoryField = this.form.querySelector('[name="category_id"]');
            if (subcategoryField) {
                this.restoreFieldValue(subcategoryField, subcategory);
            }
        }
    }
    
    restoreFieldValue(field, value) {
        if (field.type === 'checkbox') {
            field.checked = value === 'on' || value === true || value === '1';
        } else if (field.type === 'radio') {
            const radio = this.form.querySelector(`[name="${field.name}"][value="${value}"]`);
            if (radio) radio.checked = true;
        } else {
            field.value = value;
            
            // If it's a Select2 element, trigger change
            if (window.jQuery && jQuery(field).data('select2')) {
                jQuery(field).val(value).trigger('change');
            } else {
                // Trigger change event for regular selects
                field.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    }
    
    clearDraft() {
        localStorage.removeItem(this.storageKey);
    }
    
    showSaveIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'position-fixed top-0 end-0 m-3 badge bg-success';
        indicator.textContent = 'Draft saved';
        indicator.style.zIndex = '9999';
        document.body.appendChild(indicator);
        
        setTimeout(() => indicator.remove(), 2000);
    }
}

// Auto-initialize for common forms
document.addEventListener('DOMContentLoaded', () => {
    // Initialize for add/edit book forms
    if (document.getElementById('bookForm')) {
        new FormAutoSave('bookForm');
    }
    
    // Initialize for other forms as needed
    document.querySelectorAll('form[data-autosave]').forEach(form => {
        new FormAutoSave(form.id);
    });
});

// ==================== INLINE EDIT API ENDPOINT ====================

// Create generic update endpoint handler
window.updateInlineField = async function(id, field, value, endpoint, csrfToken) {
    try {
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${id}&field=${field}&value=${encodeURIComponent(value)}&csrf_token=${csrfToken}`
        });
        
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('Inline update error:', error);
        return { success: false, message: 'Network error' };
    }
};

// ==================== THEME PERSISTENCE ====================

document.addEventListener('DOMContentLoaded', () => {
    // Load saved theme
    const savedTheme = localStorage.getItem('admin_theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    const themeIcon = document.querySelector('#themeToggle i');
    if (themeIcon) {
        themeIcon.className = savedTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
    }
    
    // Theme toggle handler
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme') || 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('admin_theme', newTheme);
            
            const icon = themeToggle.querySelector('i');
            if (icon) {
                icon.className = newTheme === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
            }
            
            showToast(`Switched to ${newTheme} mode`, 'success');
        });
    }
});

// ==================== PREVENT DOUBLE SUBMIT ====================

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
                
                // Re-enable after 5 seconds as fallback
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.dataset.originalText || 'Submit';
                }, 5000);
            }
        });
    });
});

// ==================== CONFIRMATION DIALOGS ====================

window.confirmDelete = function(message = 'Are you sure you want to delete this item?') {
    return Swal.fire({
        title: 'Confirm Deletion',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    });
};

// ==================== GLOBAL UTILITIES ====================

// Copy to clipboard
window.copyToClipboard = function(text) {
    navigator.clipboard.writeText(text).then(() => {
        showToast('Copied to clipboard', 'success');
    }).catch(() => {
        showToast('Failed to copy', 'error');
    });
};

// Export reference
window.FormAutoSave = FormAutoSave;
