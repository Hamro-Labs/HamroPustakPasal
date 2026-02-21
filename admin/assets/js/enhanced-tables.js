/**
 * Enhanced Table Management System
 * Features: Bulk operations, inline editing, column sorting, export
 */

class EnhancedTable {
    constructor(tableId, options = {}) {
        this.table = document.getElementById(tableId);
        if (!this.table) return;
        
        this.options = {
            enableBulkSelect: true,
            enableInlineEdit: false,
            enableSort: true,
            enableExport: true,
            bulkActions: [],
            editableColumns: [],
            ...options
        };
        
        this.selectedRows = new Set();
        this.init();
    }
    
    init() {
        if (this.options.enableBulkSelect) this.initBulkSelect();
        if (this.options.enableInlineEdit) this.initInlineEdit();
        if (this.options.enableSort) this.initColumnSort();
        if (this.options.enableExport) this.addExportButton();
    }
    
    // Bulk Selection
    initBulkSelect() {
        const thead = this.table.querySelector('thead tr');
        const tbody = this.table.querySelector('tbody');
        
        if (!thead || !tbody) return;
        
        // Add checkbox column header
        const checkboxTh = document.createElement('th');
        checkboxTh.className = 'ps-3 py-3';
        checkboxTh.style.width = '40px';
        checkboxTh.innerHTML = `
            <div class="form-check">
                <input class="form-check-input select-all-checkbox" type="checkbox" id="selectAll">
            </div>
        `;
        thead.insertBefore(checkboxTh, thead.firstChild);
        
        // Add checkboxes to each row
        const rows = tbody.querySelectorAll('tr');
        rows.forEach((row, index) => {
            const checkboxTd = document.createElement('td');
            checkboxTd.className = 'ps-3';
            const rowId = row.dataset.id || index;
            checkboxTd.innerHTML = `
                <div class="form-check">
                    <input class="form-check-input row-checkbox" type="checkbox" data-id="${rowId}">
                </div>
            `;
            row.insertBefore(checkboxTd, row.firstChild);
        });
        
        // Event listeners
        const selectAllCheckbox = this.table.querySelector('.select-all-checkbox');
        selectAllCheckbox?.addEventListener('change', (e) => this.toggleSelectAll(e.target.checked));
        
        this.table.querySelectorAll('.row-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', (e) => this.toggleRow(e.target.dataset.id, e.target.checked));
        });
        
        // Add bulk actions toolbar
        this.addBulkActionsToolbar();
    }
    
    toggleSelectAll(checked) {
        this.table.querySelectorAll('.row-checkbox').forEach(checkbox => {
            checkbox.checked = checked;
            this.toggleRow(checkbox.dataset.id, checked);
        });
        this.updateBulkActionsToolbar();
    }
    
    toggleRow(id, checked) {
        if (checked) {
            this.selectedRows.add(id);
        } else {
            this.selectedRows.delete(id);
        }
        this.updateBulkActionsToolbar();
    }
    
    addBulkActionsToolbar() {
        const wrapper = this.table.closest('.card') || this.table.parentElement;
        const toolbar = document.createElement('div');
        toolbar.id = 'bulkActionsToolbar';
        toolbar.className = 'bulk-actions-toolbar';
        toolbar.style.display = 'none';
        toolbar.innerHTML = `
            <div class="d-flex align-items-center justify-content-between p-3 bg-primary bg-opacity-10 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-bold text-primary">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span id="selectedCount">0</span> selected
                    </span>
                    <button class="btn btn-link text-decoration-none p-0" onclick="window.enhancedTable.clearSelection()">
                        Clear selection
                    </button>
                </div>
                <div class="d-flex gap-2" id="bulkActionButtons">
                    ${this.renderBulkActionButtons()}
                </div>
            </div>
        `;
        
        wrapper.insertBefore(toolbar, this.table.parentElement);
    }
    
    renderBulkActionButtons() {
        return this.options.bulkActions.map(action => `
            <button class="btn btn-${action.variant || 'outline-secondary'} btn-sm" 
                    onclick="window.enhancedTable.executeBulkAction('${action.name}')">
                <i class="bi bi-${action.icon} me-1"></i>${action.label}
            </button>
        `).join('');
    }
    
    updateBulkActionsToolbar() {
        const toolbar = document.getElementById('bulkActionsToolbar');
        const countSpan = document.getElementById('selectedCount');
        
        if (toolbar && countSpan) {
            const count = this.selectedRows.size;
            countSpan.textContent = count;
            toolbar.style.display = count > 0 ? 'block' : 'none';
        }
    }
    
    clearSelection() {
        this.selectedRows.clear();
        this.table.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = false);
        this.table.querySelector('.select-all-checkbox').checked = false;
        this.updateBulkActionsToolbar();
    }
    
    async executeBulkAction(actionName) {
        const action = this.options.bulkActions.find(a => a.name === actionName);
        if (!action) return;
        
        const ids = Array.from(this.selectedRows);
        
        // Confirmation dialog
        if (action.confirm) {
            const result = await Swal.fire({
                title: action.confirmTitle || 'Confirm Action',
                text: action.confirmText || `Apply this action to ${ids.length} items?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed'
            });
            
            if (!result.isConfirmed) return;
        }
        
        // Execute action
        if (action.handler) {
            action.handler(ids);
        }
    }
    
    // Inline Editing
    initInlineEdit() {
        this.options.editableColumns.forEach(columnConfig => {
            const cells = this.table.querySelectorAll(`td[data-field="${columnConfig.field}"]`);
            
            cells.forEach(cell => {
                cell.style.cursor = 'pointer';
                cell.title = 'Double-click to edit';
                
                cell.addEventListener('dblclick', () => {
                    this.makeEditable(cell, columnConfig);
                });
            });
        });
    }
    
    makeEditable(cell, config) {
        const originalValue = cell.textContent.trim();
        const rowId = cell.closest('tr').dataset.id;
        
        let input;
        if (config.type === 'number') {
            input = document.createElement('input');
            input.type = 'number';
            input.className = 'form-control form-control-sm';
            input.value = originalValue;
            input.step = config.step || '1';
            input.min = config.min || '0';
        } else if (config.type === 'select') {
            input = document.createElement('select');
            input.className = 'form-select form-select-sm';
            config.options.forEach(opt => {
                const option = document.createElement('option');
                option.value = opt.value;
                option.textContent = opt.label;
                option.selected = opt.value == originalValue;
                input.appendChild(option);
            });
        } else {
            input = document.createElement('input');
            input.type = 'text';
            input.className = 'form-control form-control-sm';
            input.value = originalValue;
        }
        
        cell.innerHTML = '';
        cell.appendChild(input);
        input.focus();
        input.select();
        
        const saveEdit = async () => {
            const newValue = input.value;
            if (newValue === originalValue) {
                cell.textContent = originalValue;
                return;
            }
            
            // Show loading
            cell.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            
            try {
                const response = await fetch(config.updateUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `id=${rowId}&field=${config.field}&value=${encodeURIComponent(newValue)}&csrf_token=${window.CSRF_TOKEN}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    cell.textContent = newValue;
                    showToast('Updated successfully', 'success');
                } else {
                    cell.textContent = originalValue;
                    showToast(data.message || 'Update failed', 'error');
                }
            } catch (error) {
                cell.textContent = originalValue;
                showToast('Network error', 'error');
            }
        };
        
        input.addEventListener('blur', saveEdit);
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                saveEdit();
            } else if (e.key === 'Escape') {
                cell.textContent = originalValue;
            }
        });
    }
    
    // Column Sorting
    initColumnSort() {
        const headers = this.table.querySelectorAll('thead th[data-sortable]');
        
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.innerHTML += ' <i class="bi bi-arrow-down-up ms-1 text-muted small"></i>';
            
            header.addEventListener('click', () => {
                const field = header.dataset.sortable;
                const currentOrder = header.dataset.order || 'asc';
                const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';
                
                this.sortTable(field, newOrder);
                
                // Update UI
                headers.forEach(h => {
                    h.dataset.order = '';
                    h.querySelector('i').className = 'bi bi-arrow-down-up ms-1 text-muted small';
                });
                
                header.dataset.order = newOrder;
                header.querySelector('i').className = `bi bi-arrow-${newOrder === 'asc' ? 'up' : 'down'} ms-1 text-primary small`;
            });
        });
    }
    
    sortTable(field, order) {
        const tbody = this.table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.sort((a, b) => {
            const aValue = a.querySelector(`td[data-field="${field}"]`)?.textContent.trim() || '';
            const bValue = b.querySelector(`td[data-field="${field}"]`)?.textContent.trim() || '';
            
            const aNum = parseFloat(aValue);
            const bNum = parseFloat(bValue);
            
            if (!isNaN(aNum) && !isNaN(bNum)) {
                return order === 'asc' ? aNum - bNum : bNum - aNum;
            }
            
            return order === 'asc' 
                ? aValue.localeCompare(bValue) 
                : bValue.localeCompare(aValue);
        });
        
        rows.forEach(row => tbody.appendChild(row));
    }
    
    // Export to CSV
    addExportButton() {
        const wrapper = this.table.closest('.card');
        if (!wrapper) return;
        
        const header = wrapper.querySelector('.card-header');
        if (!header) return;
        
        const exportBtn = document.createElement('button');
        exportBtn.className = 'btn btn-outline-secondary btn-sm';
        exportBtn.innerHTML = '<i class="bi bi-download me-1"></i>Export CSV';
        exportBtn.onclick = () => this.exportToCSV();
        
        if (!header.querySelector('.d-flex')) {
            const flexDiv = document.createElement('div');
            flexDiv.className = 'd-flex justify-content-between align-items-center';
            flexDiv.innerHTML = header.innerHTML;
            header.innerHTML = '';
            header.appendChild(flexDiv);
        }
        
        header.querySelector('.d-flex').appendChild(exportBtn);
    }
    
    exportToCSV() {
        const headers = Array.from(this.table.querySelectorAll('thead th'))
            .filter(th => !th.querySelector('.select-all-checkbox'))
            .map(th => th.textContent.trim());
        
        const rows = Array.from(this.table.querySelectorAll('tbody tr')).map(row => {
            return Array.from(row.querySelectorAll('td'))
                .filter((td, index) => index > 0 || !td.querySelector('.row-checkbox'))
                .map(td => {
                    let text = td.textContent.trim();
                    // Escape quotes
                    text = text.replace(/"/g, '""');
                    return `"${text}"`;
                });
        });
        
        const csv = [
            headers.join(','),
            ...rows.map(row => row.join(','))
        ].join('\n');
        
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.setAttribute('href', url);
        link.setAttribute('download', `export_${Date.now()}.csv`);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showToast('Table exported successfully', 'success');
    }
}

// Toast Notification Helper
function showToast(message, type = 'info') {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
    
    Toast.fire({
        icon: type,
        title: message
    });
}

// Global reference
window.EnhancedTable = EnhancedTable;
window.showToast = showToast;
