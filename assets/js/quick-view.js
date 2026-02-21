document.addEventListener('DOMContentLoaded', function() {
    const quickViewModalEl = document.getElementById('quickViewModal');
    if (!quickViewModalEl) return;

    const quickViewModal = new bootstrap.Modal(quickViewModalEl);
    const contentContainer = document.getElementById('quickViewContent');

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.quick-view-btn');
        if (btn) {
            e.preventDefault();
            e.stopPropagation(); // Prevent card click
            
            const productId = btn.dataset.id;
            const productType = btn.dataset.type;

            // Show Loading
            if (contentContainer) {
                contentContainer.innerHTML = `
                    <div class="p-5 text-center">
                        <div class="spinner-border text-primary" role="status"></div>
                    </div>
                `;
            }
            quickViewModal.show();

            // Fetch Data
            fetch(`api/quick_view.php?id=${productId}&type=${productType}`)
                .then(response => response.json())
                .then(data => {
                    if (contentContainer) {
                        if (data.success) {
                            contentContainer.innerHTML = data.html;
                        } else {
                            contentContainer.innerHTML = `<div class="p-4 text-center text-danger">${data.message}</div>`;
                        }
                    }
                })
                .catch(err => {
                    console.error(err);
                    if (contentContainer) {
                        contentContainer.innerHTML = `<div class="p-4 text-center text-danger">Failed to load details.</div>`;
                    }
                });
        }
    });
});

function buyViaWhatsApp(product) {
    const msg = `नमस्ते! म यो उत्पादन किन्न चाहन्छु:\n\n` +
                `📦 सामान: ${product.name}\n` +
                `🆔 आईडी: ${product.id}\n` +
                `💰 मूल्य: NPR ${parseFloat(product.final_price).toLocaleString()}\n` +
                `🔗 लिङ्क: ${window.location.origin}/product-detail.php?id=${product.id}&type=${product.type}\n\n`;
    
    // We need the number from PHP, but since this is JS separate file, we hope it's global or we inject it.
    // For now hardcoding or using the one from header if available. 
    // Actually header usually doesn't output JS variables globally. 
    // Let's use the one in search.js logic or hardcode for now as it matches the other files.
    // Better: use the one from the API response? 
    // Or just use the global constant if I can.
    window.open(`https://wa.me/9779855085088?text=${encodeURIComponent(msg)}`, '_blank');
}
