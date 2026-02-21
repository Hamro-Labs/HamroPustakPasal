
document.addEventListener('DOMContentLoaded', function() {
    if (typeof initUnifiedSearch === 'function') {
        initUnifiedSearch();
        performUnifiedSearch(); // Initial load
    }
});

function initUnifiedSearch() {
    // Handle Pills (Desktop & Mobile)
    const typePills = document.querySelectorAll('.type-pill');
    typePills.forEach(pill => {
        pill.addEventListener('click', function() {
            const type = this.dataset.type;
            SEARCH_CONFIG.type = type;
            SEARCH_CONFIG.page = 1;
            
            // Sync all pill UI
            typePills.forEach(p => {
                if (p.dataset.type === type) p.classList.add('active');
                else p.classList.remove('active');
            });

            performUnifiedSearch();
        });
    });

    // Sidebar search btn in header (if exists on page)
    const sideSearchBtn = document.getElementById('side-search-btn');
    if (sideSearchBtn) {
        sideSearchBtn.onclick = () => {
            SEARCH_CONFIG.q = document.getElementById('side-search-q').value;
            SEARCH_CONFIG.page = 1;
            performUnifiedSearch();
        };
        document.getElementById('side-search-q').onkeypress = (e) => {
            if(e.key === 'Enter') document.getElementById('side-search-btn').click();
        };
    }

    // Reset/Clear
    const clearBtns = ['clear-filters-desktop', 'clear-filters-mobile', 'reset-search'];
    clearBtns.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.onclick = () => {
                SEARCH_CONFIG.q = '';
                SEARCH_CONFIG.type = 'all';
                const sideSearchQ = document.getElementById('side-search-q');
                if (sideSearchQ) sideSearchQ.value = '';

                typePills.forEach(p => {
                    if (p.dataset.type === 'all') p.classList.add('active');
                    else p.classList.remove('active');
                });

                performUnifiedSearch();
            };
        }
    });
}

async function performUnifiedSearch() {
    const grid = document.getElementById('results-grid');
    const container = document.getElementById('results-container');
    const loading = document.getElementById('results-loading');
    const empty = document.getElementById('results-empty');
    const titleEl = document.getElementById('page-title');
    const subtitleEl = document.getElementById('page-subtitle');
    const emptyQEl = document.getElementById('empty-q-display');

    if (!grid || !container) return;

    container.style.opacity = '0.5';
    if(empty) empty.style.display = 'none';
    if(loading) loading.style.display = 'block';

    // Update URL
    const url = new URL(window.location);
    url.searchParams.set('q', SEARCH_CONFIG.q);
    url.searchParams.set('type', SEARCH_CONFIG.type);
    url.searchParams.set('page', SEARCH_CONFIG.page);
    window.history.pushState({}, '', url);

    try {
        const response = await fetch(`api/search.php?mode=full&q=${encodeURIComponent(SEARCH_CONFIG.q)}&type=${SEARCH_CONFIG.type}&page=${SEARCH_CONFIG.page}&limit=${SEARCH_CONFIG.limit}`);
        const data = await response.json();

        if (data.success && data.data.length > 0) {
            renderGrid(data.data);
            renderPagination(data.pagination);
            if (titleEl) titleEl.textContent = (SEARCH_CONFIG.q) ? `Results for "${SEARCH_CONFIG.q}"` : (SEARCH_CONFIG.type === 'books' ? 'Book Collection' : (SEARCH_CONFIG.type === 'items' ? 'Stationery & Items' : 'Our Collection'));
            if (subtitleEl) subtitleEl.textContent = `Found ${data.total_count} matching items.`;
            container.style.display = 'block';
            container.style.opacity = '1';
        } else {
            if(empty) empty.style.display = 'block';
            container.style.display = 'none';
            if(emptyQEl) emptyQEl.textContent = SEARCH_CONFIG.q || 'your filters';
            if(titleEl) titleEl.textContent = "No Matches Found";
            if(subtitleEl) subtitleEl.textContent = "Try expanding your search parameters.";
        }
    } catch (e) {
        console.error(e);
        // if (typeof showToast === 'function') showToast("Search service unavailable", "danger");
    } finally {
        if(loading) loading.style.display = 'none';
    }
}

function renderGrid(items) {
    const grid = document.getElementById('results-grid');
    grid.innerHTML = items.map(item => {
        const isBook = item.type === 'book';
        const price = parseFloat(item.final_price || item.price).toFixed(2);
        const oldPrice = (item.discount_price > 0 && item.price > item.discount_price) ? `<span class="old-price">NPR ${parseFloat(item.price).toFixed(2)}</span>` : '';
        const fullImageUrl = item.image_url.startsWith('http') ? item.image_url : `${window.location.origin}/${item.image_url}`;
        const whatsappMsg = `नमस्ते! म यो उत्पादन किन्न चाहन्छु:\n\n📦 सामान: ${item.title}\n🆔 आईडी: ${item.id}\n💰 मूल्य: NPR ${price}\n🖼️ फोटो: ${fullImageUrl}\n🔗 लिङ्क: ${window.location.origin}/product-detail.php?id=${item.id}&type=${item.type}`;
        const whatsappLink = `https://wa.me/9779855085088?text=${encodeURIComponent(whatsappMsg)}`;
        return `

        <article class="product-card-v4" tabindex="0" aria-label="${item.title}">
            <!-- Main Card Link -->
            <a href="product-detail.php?id=${item.id}&type=${item.type}" class="stretched-link" aria-label="View details for ${item.title}"></a>
            
            <div class="img-container">
                <!-- Image (No longer an anchor, but wrapped in div for layout if needed, though simple img works) -->
                <img src="${item.image_url}"
                    onerror="this.src='assets/images/${isBook ? 'books' : 'products'}/default.jpg'"
                    alt="${item.title}" loading="lazy">

                <div class="badge-cat">${item.category_name || (isBook ? 'Books' : 'General')}</div>
                
                <div class="btn-action-group">
                    <!-- Action buttons -->
                    <button class="btn-icon-circle view position-relative z-3 quick-view-btn border-0" data-id="${item.id}" data-type="${item.type}" title="Quick View" aria-label="Quick View for ${item.title}">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    <a href="${whatsappLink}" target="_blank" rel="noopener" class="btn-icon-circle whatsapp position-relative z-3" title="Order via WhatsApp" aria-label="Order ${item.title} via WhatsApp">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="content">
                <h2 class="title" title="${item.title}">
                    <span class="text-dark">
                        ${item.title}
                    </span>
                </h2>
                <div class="author">
                    ${isBook ? `by ${item.author || 'Unknown Author'}` : `ID: ${item.id}`}
                </div>
                <div class="price-box">
                    <span class="price">NPR ${price}</span>
                    ${oldPrice}
                </div>
            </div>
        </article>
        `;
    }).join('');
}

function renderPagination(pg) {
    const container = document.getElementById('pagination-container');
    if (!container) return;
    
    if (!pg || pg.total_pages <= 1) {
        container.innerHTML = '';
        return;
    }

    let html = '<ul class="pagination justify-content-center">';

    // Prev
    html += `<li class="page-item ${pg.current_page === 1 ? 'disabled' : ''}">
                <a class="page-link rounded-pill px-3 me-2 border-0 shadow-sm" href="#" onclick="changePage(${pg.current_page - 1})"><i class="bi bi-arrow-left"></i></a>
             </li>`;

    // Pages
    for(let i=1; i<=pg.total_pages; i++) {
        if (i === 1 || i === pg.total_pages || (i >= pg.current_page - 1 && i <= pg.current_page + 1)) {
            html += `<li class="page-item"><a class="page-link rounded-circle mx-1 border-0 shadow-sm ${pg.current_page === i ? 'bg-primary text-white' : ''}" href="#" onclick="changePage(${i})">${i}</a></li>`;
        } else if (i === pg.current_page - 2 || i === pg.current_page + 2) {
            html += '<li class="page-item disabled"><span class="page-link border-0">...</span></li>';
        }
    }

    // Next
    html += `<li class="page-item ${pg.current_page === pg.total_pages ? 'disabled' : ''}">
                <a class="page-link rounded-pill px-3 ms-1 border-0 shadow-sm" href="#" onclick="changePage(${pg.current_page + 1})"><i class="bi bi-arrow-right"></i></a>
             </li>`;

    html += '</ul>';
    container.innerHTML = html;
}

window.changePage = (p) => {
    SEARCH_CONFIG.page = p;
    performUnifiedSearch();
    window.scrollTo({ top: 0, behavior: 'smooth' });
    return false;
};
