// Initialize book manager for edit mode
window.bookManager = window.bookManager || {};
window.bookManager.isEditMode = true;

$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        placeholder: function() {
            return $(this).data('placeholder') || 'Select an option';
        }
    });

    // Load subcategories when main category changes
    $('#main_category').on('change', function() {
        const mainCatId = $(this).val();
        const subCatSelect = $('#category_id');
        if (mainCatId) {
            $.get('edit_book.php?parent_id=' + mainCatId)
                .done(function(response) {
                    if (response.success) {
                        subCatSelect.html(response.options);
                        subCatSelect.prop('disabled', false);
                    } else {
                        subCatSelect.html('<option value="">No Sub Categories</option>');
                        subCatSelect.prop('disabled', true);
                    }
                })
                .fail(function() {
                    subCatSelect.html('<option value="">Error loading subcategories</option>');
                    subCatSelect.prop('disabled', true);
                });
        } else {
            subCatSelect.html('<option value="">Select Main Category First</option>');
            subCatSelect.prop('disabled', true);
        }
    });

    // On page load, if no main category, disable subcategory
    if (!$('#main_category').val()) {
        $('#category_id').prop('disabled', true);
    }

    // Add quick action links for admin
    // Add quick action links to a suitable container (e.g., #quickActions)
    const quickActionsHtml = `
        <div id="quickActions" class="mb-3">
            <a href="add_book.php" class="btn btn-primary me-2"><i class="bi bi-plus-circle"></i> Add Book</a>
            <a href="sale-form.php" class="btn btn-success me-2"><i class="bi bi-cash-coin"></i> New Sale</a>
            <a href="kharid-entry-form.php" class="btn btn-warning"><i class="bi bi-cart-plus"></i> New Purchase</a>
        </div>
    `;
    // Insert at the top of the main form or a suitable location
    if ($('.container-fluid').length) {
        $('.container-fluid').prepend(quickActionsHtml);
    }
});

// Additional helpers for edit mode can be added here

