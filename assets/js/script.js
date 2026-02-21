/**
 * Hamro Pustak Pasal - Main JavaScript
 * Stationery Shop Website
 */

let deferredPrompt;

document.addEventListener("DOMContentLoaded", function () {
  // Register service worker for PWA
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/hm/sw.js')
      .then(registration => {
        console.log('Service Worker registered successfully:', registration);
      })
      .catch(error => {
        console.log('Service Worker registration failed:', error);
      });
  }

  // PWA install prompt
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    showInstallButton();
  });

  initCommon();
  initForms();
  initSearch();
  initMobileSearch();
  initAjaxSearch();
  initCart();
  initQuantityInputs();
  initImagePreview();
  initToasts();
  initToasts();
  initAnimations();
  showInstallButton();

  if (window.toastMessage) {
    showToast(window.toastMessage, window.toastType || "info");
  }
});

// ============================================
// COMMON FUNCTIONS
// ============================================
function initCommon() {
  const alerts = document.querySelectorAll(".alert:not(.alert-permanent)");
  alerts.forEach((alert) => {
    setTimeout(() => {
      if (alert.classList.contains("show")) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      }
    }, 5000);
  });

  const deleteButtons = document.querySelectorAll("[data-confirm-delete]");
  deleteButtons.forEach((btn) => {
    btn.addEventListener("click", function (e) {
      const message = this.dataset.message || "Are you sure?";
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });
}

// ============================================
// FORM VALIDATION
// ============================================
function initForms() {
  const forms = document.querySelectorAll(".needs-validation");
  forms.forEach((form) => {
    form.addEventListener(
      "submit",
      function (e) {
        if (!form.checkValidity()) {
          e.preventDefault();
          e.stopPropagation();
        }
        form.classList.add("was-validated");
      },
      false
    );
  });
}

// ============================================
// SEARCH FUNCTIONALITY
// ============================================
// ============================================
// SEARCH FUNCTIONALITY
// ============================================
function initSearch() {
  const inputs = document.querySelectorAll(".search-input");
  // We need to handle suggestions for header inputs (desktop/mobile) vs results page input
  // The header inputs use "fetchHeaderSearchSuggestions" (products + layout)
  // The results page input uses "fetchSearchSuggestions" (simple layout)

  inputs.forEach(input => {
      // Skip if it's the results page input (handled separately or check ID)
      if (input.id === "searchInput") return; 

      let searchTimeout;
      
      input.addEventListener("input", function () {
        clearTimeout(searchTimeout);
        const query = this.value.trim();

        if (query.length < 1) {
          hideSuggestions(this);
          return;
        }

        searchTimeout = setTimeout(() => {
          fetchHeaderSearchSuggestions(query, this);
        }, 300);
      });

      input.addEventListener("focus", function () {
        const query = this.value.trim();
        if (query.length >= 1) {
          fetchHeaderSearchSuggestions(query, this);
        }
      });
  });

  // Global click to close
  document.addEventListener("click", function (e) {
    // If click is not in any search wrapper, close all suggestions
    if (!e.target.closest(".search-wrapper")) {
        document.querySelectorAll(".search-suggestions-dropdown").forEach(el => el.style.display = 'none');
    }
  });

  // Search results page input specific logic
  initResultsPageSearch();
}

function initResultsPageSearch() {
  const searchInput = document.getElementById("searchInput");
  const searchSuggestions = document.getElementById("searchSuggestions");
  if (!searchInput) return;

  let searchTimeout;
  searchInput.addEventListener("input", function () {
      clearTimeout(searchTimeout);
      const query = this.value.trim();
      if (query.length < 1) {
        if (searchSuggestions) searchSuggestions.style.display = "none";
        return;
      }
      searchTimeout = setTimeout(() => {
        fetchSearchSuggestions(query, searchSuggestions);
      }, 300);
  });
}

function hideSuggestions(inputElement) {
    if (inputElement) {
        const wrapper = inputElement.closest('.search-wrapper');
        const dropdown = wrapper ? wrapper.querySelector(".search-suggestions-dropdown") : null;
        if (dropdown) dropdown.style.display = "none";
    } else {
        // Fallback global hide
        document.querySelectorAll(".search-suggestions-dropdown").forEach(el => el.style.display = 'none');
    }
}

async function fetchHeaderSearchSuggestions(query, inputElement) {
  try {
    const response = await fetch(
      "api/search.php?q=" + encodeURIComponent(query) + "&limit=5"
    );
    const data = await response.json();

    if (data.success && data.data.length > 0) {
      showHeaderSuggestions(data.data, inputElement);
    } else {
      hideSuggestions(inputElement);
    }
  } catch (error) {
    console.error("Search error:", error);
  }
}

function showHeaderSuggestions(items, inputElement) {
  const wrapper = inputElement.closest('.search-wrapper');
  if (!wrapper) return;

  let container = wrapper.querySelector(".search-suggestions-dropdown");
  if (!container) {
    container = document.createElement("div");
    container.className = "search-suggestions-dropdown";
    container.style.cssText =
      "position: absolute; top: 100%; left: 0; right: 0; background: white; border-radius: 0 0 4px 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000; max-height: 300px; overflow-y: auto;";
    // Ensure wrapper is relative
    const computedStyle = window.getComputedStyle(wrapper);
    if (computedStyle.position === 'static') {
        wrapper.style.position = "relative";
    }
    wrapper.appendChild(container);
  }

  container.innerHTML = items
    .map((item) => {
      const imageUrl = item.image_url.replace("../", "/");
      const price = parseFloat(item.final_price).toFixed(2);
      const detailUrl = `product-detail.php?id=${item.id}&type=${item.type}`;
      return (
        '<a href="' +
        detailUrl +
        '" class="search-suggestion-item" style="display: flex; align-items: center; padding: 10px 12px; text-decoration: none; color: inherit; border-bottom: 1px solid #f0f0f0;">' +
        '<img src="' +
        imageUrl +
        '" alt="' +
        item.name +
        '" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 12px;">' +
        '<div style="flex: 1;">' +
        '<div class="fw-bold" style="font-size: 14px; color: #0f1111;">' +
        item.name +
        "</div>" +
        '<div class="text-muted" style="font-size: 12px;">' +
        (item.category || "") +
        "</div></div>" +
        '<div class="text-primary fw-bold" style="font-size: 14px;">NPR ' +
        price +
        "</div></a>"
      );
    })
    .join("");

  container.style.display = "block";
}

async function fetchSearchSuggestions(query, container) {
  try {
    const response = await fetch(
      "api/search.php?q=" + encodeURIComponent(query) + "&limit=5"
    );
    const data = await response.json();

    if (data.data && data.data.length > 0 && container) {
      container.innerHTML = data.data
        .map(
          (item) =>
            `<a href="product-detail.php?id=${item.id}&type=${item.type}" class="search-suggestion-item">` +
            `<img src="${item.image_url}" alt="">` +
            '<div><div class="fw-bold">' +
            item.name +
            "</div></div></a>"
        )
        .join("");
      container.style.display = "block";
    } else if (container) {
      container.style.display = "none";
    }
  } catch (error) {
    console.error("Search error:", error);
  }
}

// ============================================
// MOBILE SEARCH TOGGLE
// ============================================
function initMobileSearch() {
  const toggleBtn = document.getElementById('mobileSearchToggle');
  const overlay = document.getElementById('mobileSearchOverlay');
  const closeBtn = document.getElementById('closeMobileSearch');
  const input = overlay ? overlay.querySelector('input') : null;

  if (toggleBtn && overlay) {
    toggleBtn.addEventListener('click', () => {
      overlay.classList.remove('d-none');
      if (input) setTimeout(() => input.focus(), 100);
    });
  }

  if (closeBtn && overlay) {
    closeBtn.addEventListener('click', () => {
      overlay.classList.add('d-none');
    });
  }

  // Close when clicking outside (not perfect but helpful)
  document.addEventListener('click', (e) => {
    if (overlay && !overlay.classList.contains('d-none')) {
        if (!overlay.contains(e.target) && !toggleBtn.contains(e.target)) {
            overlay.classList.add('d-none');
        }
    }
  });
}

// ============================================
// AJAX SEARCH FOR SEARCH RESULTS PAGE
// ============================================
function initAjaxSearch() {
  const searchForm = document.getElementById("search-filter-form");
  const searchInput = document.getElementById("searchInput");
  const categorySelect = document.getElementById("categorySelect");

  if (!searchForm) return;

  // Form submission - prevent default and use AJAX
  searchForm.addEventListener("submit", function (e) {
    e.preventDefault();
    performAjaxSearch(1);
  });

  // Enter key on search input
  if (searchInput) {
    searchInput.addEventListener("keypress", function (e) {
      if (e.key === "Enter") {
        e.preventDefault();
        performAjaxSearch(1);
      }
    });
  }

  // Pagination click handlers
  document.addEventListener("click", function (e) {
    if (e.target.closest("#search-pagination .page-link")) {
      e.preventDefault();
      const link = e.target.closest(".page-link");
      if (!link.parentElement.classList.contains("disabled")) {
        const page = parseInt(link.getAttribute("data-page"));
        performAjaxSearch(page);
      }
    }
  });
}

async function performAjaxSearch(page) {
  const searchInput = document.getElementById("searchInput");
  const categorySelect = document.getElementById("categorySelect");
  const searchValue = searchInput ? searchInput.value.trim() : "";
  const categoryValue = categorySelect ? categorySelect.value : "0";

  const loadingEl = document.getElementById("search-loading");
  const resultsEl = document.getElementById("search-results");

  if (resultsEl) resultsEl.style.opacity = "0.5";
  if (loadingEl) loadingEl.style.display = "block";

  try {
    const params = new URLSearchParams({
      q: searchValue,
      category: categoryValue,
      page: page,
      limit: 12,
      type: "all", // Unified search by default
      mode: "full",
    });

    const response = await fetch("api/search.php?" + params.toString());
    const data = await response.json();

    if (data.success) {
      updateSearchResults(data, searchValue, categoryValue, page);
    } else {
      showToast(
        "Search failed: " + (data.message || "Unknown error"),
        "danger"
      );
    }
  } catch (error) {
    console.error("Search error:", error);
    showToast("An error occurred while searching", "danger");
  } finally {
    if (loadingEl) loadingEl.style.display = "none";
    if (resultsEl) resultsEl.style.opacity = "1";
  }
}

function updateSearchResults(data, search, category, page) {
  const titleEl = document.getElementById("page-title");
  const subtitleEl = document.getElementById("page-subtitle");
  const countEl = document.getElementById("result-count");
  const resultsEl = document.getElementById("search-results");

  // Update title
  if (titleEl) {
    if (search) {
      titleEl.innerHTML =
        '<i class="bi bi-search"></i> Search Results for "' + search + '"';
    } else {
      titleEl.innerHTML = '<i class="bi bi-box-seam"></i> Our Products';
    }
  }

  // Update count
  if (countEl) countEl.textContent = data.total_count || 0;

  // Update subtitle
  if (subtitleEl) {
    const categoryText =
      category > 0
        ? "Category: <strong>" + getCategoryName(category) + "</strong>"
        : "Browse our complete collection";
    subtitleEl.innerHTML =
      categoryText +
      ' • <span id="result-count">' +
      (data.total_count || 0) +
      "</span> products found";
  }

  // Generate products HTML
  if (data.data && data.data.length > 0) {
    let productsHtml = '<div class="row g-4" id="products-grid">';

    data.data.forEach((item) => {
      const stockClass =
        item.stock == 0
          ? "bg-danger"
          : item.stock <= 10
          ? "bg-warning text-dark"
          : "bg-success";
      const stockText =
        item.stock == 0
          ? "Out of Stock"
          : item.stock <= 10
          ? "Low Stock"
          : "In Stock";
      const imageUrl = item.image_url.replace("../", "/");
      const price = parseFloat(item.final_price)
        .toFixed(2)
        .replace(/\d(?=(\d{3})+\.)/g, "$&,");
      const detailUrl = `product-detail.php?id=${item.id}&type=${item.type}`;
      const viewBtn =
        item.stock > 0
          ? '<a href="' +
            detailUrl +
            '" class="btn btn-outline-primary btn-sm w-100 mb-2"><i class="bi bi-eye"></i> View</a>' +
            '<a href="https://wa.me/9779855085088?text=' +
            encodeURIComponent('Hello,\n\nI want to order the following ' + (item.type === 'book' ? 'book' : 'product') + ':\n\n' + (item.type === 'book' ? '📘 Book Name: ' : '📦 Product Name: ') + item.name + '\n💰 Price: NPR ' + item.final_price + '\n📦 Quantity: 1\n🆔 Product ID: ' + item.id + '\n🖼️ Image: ' + window.location.origin + '/' + item.image_url.replace('../', '') + '\n\nPlease confirm availability.') +
            '" class="btn btn-whatsapp btn-sm w-100" target="_blank"><i class="bi bi-whatsapp"></i> Order on WhatsApp</a>'
          : '<button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>';

      productsHtml +=
        '<div class="col-lg-3 col-md-4 col-sm-6 product-item">' +
        '<div class="card product-card h-100">' +
        '<img src="' +
        imageUrl +
        '" class="card-img-top product-img" alt="' +
        item.name +
        '" loading="lazy">' +
        '<span class="stock-badge ' +
        stockClass +
        '">' +
        stockText +
        "</span>" +
        '<div class="card-body d-flex flex-column">' +
        '<h6 class="card-title text-truncate" title="' +
        item.name +
        '">' +
        item.name +
        "</h6>" +
        '<p class="text-muted small mb-1">' +
        (item.category || "General") +
        "</p>" +
        '<h5 class="text-primary fw-bold mb-3">NPR ' +
        price +
        "</h5>" +
        '<div class="mt-auto">' +
        viewBtn +
        "</div></div></div></div>";
    });

    productsHtml += "</div>";

    // Generate pagination
    const pagination = generatePagination(data.pagination, page);

    const infoText =
      '<div class="text-center mt-4" id="pagination-info">' +
      '<p class="text-muted">Showing ' +
      data.data.length +
      " of " +
      data.total_count +
      " products " +
      "(Page " +
      page +
      " of " +
      data.pagination.total_pages +
      ")</p></div>";

    resultsEl.innerHTML = productsHtml + pagination + infoText;
  } else {
    resultsEl.innerHTML =
      '<div class="alert alert-info text-center py-5">' +
      '<h4><i class="bi bi-search"></i> No products found</h4>' +
      "<p>Try adjusting your search or filters</p>" +
      '<a href="search.php" class="btn btn-primary">View All Products</a></div>';
  }

  // Scroll to top of results
  const container = document.getElementById("search-results-container");
  if (container) {
    container.scrollIntoView({ behavior: "smooth", block: "start" });
  }
}

function generatePagination(pagination, currentPage) {
  if (!pagination || pagination.total_pages <= 1) return "";

  let html =
    '<nav aria-label="Search results pagination" class="mt-4"><ul class="pagination justify-content-center" id="search-pagination">';

  // Previous button
  html += '<li class="page-item ' + (currentPage <= 1 ? "disabled" : "") + '">';
  html +=
    '<a class="page-link" href="#" data-page="' +
    (currentPage - 1) +
    '" tabindex="-1">';
  html += '<i class="bi bi-chevron-left"></i> Previous</a></li>';

  // Page numbers
  for (let i = 1; i <= pagination.total_pages; i++) {
    if (
      i === 1 ||
      i === pagination.total_pages ||
      (i >= currentPage - 2 && i <= currentPage + 2)
    ) {
      html +=
        '<li class="page-item ' + (i === currentPage ? "active" : "") + '">';
      html +=
        '<a class="page-link" href="#" data-page="' +
        i +
        '">' +
        i +
        "</a></li>";
    } else if (i === currentPage - 3 || i === currentPage + 3) {
      html +=
        '<li class="page-item disabled"><span class="page-link">...</span></li>';
    }
  }

  // Next button
  html +=
    '<li class="page-item ' +
    (currentPage >= pagination.total_pages ? "disabled" : "") +
    '">';
  html +=
    '<a class="page-link" href="#" data-page="' + (currentPage + 1) + '">';
  html += 'Next <i class="bi bi-chevron-right"></i></a></li>';

  html += "</ul></nav>";

  return html;
}

function getCategoryName(categoryId) {
  const select = document.getElementById("categorySelect");
  if (select) {
    const option = select.querySelector('option[value="' + categoryId + '"]');
    if (option) return option.textContent;
  }
  return "All Categories";
}

// ============================================
// CART FUNCTIONS
// ============================================
function initCart() {
  const addToCartBtns = document.querySelectorAll("[data-add-to-cart]");
  addToCartBtns.forEach((btn) => {
    btn.addEventListener("click", async function () {
      const itemId = this.dataset.itemId;
      await addToCart(itemId, 1, this);
    });
  });
}

async function addToCart(itemId, quantity, button) {
  try {
    if (button) {
      button.disabled = true;
      button.innerHTML =
        '<span class="spinner-border spinner-border-sm"></span>';
    }

    const formData = new FormData();
    formData.append("item_id", itemId);
    formData.append("quantity", quantity);

    const response = await fetch("api/cart.php?action=add", {
      method: "POST",
      body: formData,
    });

    const data = await response.json();

    if (data.success) {
      showToast("Added to cart!", "success");
      updateCartCount(data.cart_count);
    } else {
      showToast(data.message || "Failed to add", "danger");
    }
  } catch (error) {
    showToast("Error occurred", "danger");
  } finally {
    if (button) {
      button.disabled = false;
    }
  }
}

function updateCartCount(count) {
  const badge = document.querySelector(".cart-badge");
  if (badge) {
    badge.textContent = count;
    badge.style.display = count > 0 ? "inline" : "none";
  }
}

// ============================================
// QUANTITY INPUTS
// ============================================
function initQuantityInputs() {
  const quantityInputs = document.querySelectorAll(
    'input[type="number"][name*="quantity"]'
  );

  quantityInputs.forEach((input) => {
    input.addEventListener("change", function () {
      const min = parseInt(this.min) || 1;
      const max = parseInt(this.max) || 999;
      let value = parseInt(this.value) || min;

      if (value < min) value = min;
      if (value > max) value = max;

      this.value = value;
    });
  });
}

// ============================================
// IMAGE PREVIEW
// ============================================
function initImagePreview() {
  const imageInput =
    document.getElementById("image") || document.getElementById("imageInput");
  const imagePreview = document.getElementById("imagePreview");

  if (imageInput && imagePreview) {
    imageInput.addEventListener("change", function (e) {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          imagePreview.src = e.target.result;
          imagePreview.style.display = "block";
        };
        reader.readAsDataURL(file);
      }
    });
  }
}

// ============================================
// TOAST NOTIFICATIONS
// ============================================
function initToasts() {
  if (!document.querySelector(".toast-container")) {
    const container = document.createElement("div");
    container.className = "toast-container";
    document.body.appendChild(container);
  }
}

function showToast(message, type = "info", duration = 3000) {
  const toastContainer =
    document.querySelector(".toast-container") || createToastContainer();

  const typeMap = {
    success: "success",
    error: "danger",
    danger: "danger",
    warning: "warning",
    info: "primary",
  };

  const bgClass = typeMap[type] || "primary";

  const toastHTML =
    '<div class="toast align-items-center text-white bg-' +
    bgClass +
    ' border-0" role="alert">' +
    '<div class="d-flex">' +
    '<div class="toast-body">' +
    message +
    "</div>" +
    '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
    "</div></div>";

  toastContainer.insertAdjacentHTML("beforeend", toastHTML);
  const toastElement = toastContainer.lastElementChild;
  const toast = new bootstrap.Toast(toastElement, {
    autohide: true,
    delay: duration,
  });
  toast.show();

  toastElement.addEventListener("hidden.bs.toast", function () {
    toastElement.remove();
  });
}

function createToastContainer() {
  const container = document.createElement("div");
  container.className = "toast-container";
  document.body.appendChild(container);
  return container;
}

// ============================================
// ANIMATIONS
// ============================================
function initAnimations() {
  const cards = document.querySelectorAll(".product-card, .category-card");
  cards.forEach((card, index) => {
    card.style.opacity = "0";
    card.style.transform = "translateY(20px)";
    setTimeout(() => {
      card.style.transition = "opacity 0.3s ease, transform 0.3s ease";
      card.style.opacity = "1";
      card.style.transform = "translateY(0)";
    }, index * 50);
  });
}

// ============================================
// UTILITY FUNCTIONS
// ============================================
function formatCurrency(amount) {
  return (
    "NPR " +
    parseFloat(amount)
      .toFixed(2)
      .replace(/\d(?=(\d{3})+\.)/g, "$&,")
  );
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
}

function getUrlParam(name) {
  return new URLSearchParams(window.location.search).get(name);
}

function printPage() {
  window.print();
}

async function copyToClipboard(text) {
  try {
    await navigator.clipboard.writeText(text);
    showToast("Copied!", "success");
  } catch (error) {
    showToast("Failed to copy", "danger");
  }
}

// ============================================
// RATING & REVIEWS
// ============================================
async function submitReview(form) {
  const formData = new FormData(form);

  try {
    const response = await fetch("api/reviews.php?action=add", {
      method: "POST",
      body: formData,
    });

    const data = await response.json();

    if (data.success) {
      showToast("Review submitted!", "success");
      form.reset();
      location.reload();
    } else {
      showToast(data.message || "Failed", "danger");
    }
  } catch (error) {
    showToast("Error occurred", "danger");
  }
}

// ============================================
// WISHLIST
// ============================================
async function toggleWishlist(itemId, button) {
  try {
    const response = await fetch(
      "api/wishlist.php?action=toggle&item_id=" + itemId
    );
    const data = await response.json();

    if (data.success) {
      showToast(data.message, "success");
      const icon = button.querySelector("i");
      if (icon) {
        icon.classList.toggle("bi-heart");
        icon.classList.toggle("bi-heart-fill");
        icon.classList.toggle("text-danger");
      }
    } else {
      showToast(data.message || "Failed", "danger");
    }
  } catch (error) {
    showToast("Error occurred", "danger");
  }
}

// ============================================
// ORDER TRACKING
// ============================================
async function trackOrder(orderNumber) {
  try {
    const response = await fetch(
      "api/orders.php?action=track&order_number=" + orderNumber
    );
    const data = await response.json();
    return data.success ? data.order : null;
  } catch (error) {
    return null;
  }
}

// ============================================
// ADMIN FUNCTIONS
// ============================================
function sortTable(table, column, order) {
  const tbody = table.querySelector("tbody");
  const rows = Array.from(tbody.querySelectorAll("tr"));

  rows.sort((a, b) => {
    const aVal = a.cells[column].textContent.trim();
    const bVal = b.cells[column].textContent.trim();
    const aNum = parseFloat(aVal.replace(/[^0-9.-]/g, ""));
    const bNum = parseFloat(bVal.replace(/[^0-9.-]/g, ""));

    if (!isNaN(aNum) && !isNaN(bNum)) {
      return order === "asc" ? aNum - bNum : bNum - aNum;
    }
    return order === "asc"
      ? aVal.localeCompare(bVal)
      : bVal.localeCompare(aVal);
  });

  rows.forEach((row) => tbody.appendChild(row));
}

function exportTableToCSV(selector, filename) {
  const table = document.querySelector(selector);
  if (!table) return;

  let csv = [];
  const rows = table.querySelectorAll("tr");

  rows.forEach((row) => {
    const cols = row.querySelectorAll("td, th");
    const rowData = [];
    cols.forEach((col) => {
      rowData.push('"' + col.textContent.trim().replace(/"/g, '""') + '"');
    });
    csv.push(rowData.join(","));
  });

  const blob = new Blob([csv.join("\n")], { type: "text/csv" });
  const link = document.createElement("a");
  link.download = filename || "export.csv";
  link.href = URL.createObjectURL(blob);
  link.click();
}

// ============================================
// MODAL HELPERS
// ============================================
function showModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) new bootstrap.Modal(modal).show();
}

function hideModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    const instance = bootstrap.Modal.getInstance(modal);
    if (instance) instance.hide();
  }
}

// ============================================
// PWA INSTALL FUNCTIONALITY
// ============================================
function showInstallButton() {
  const installBtn = document.getElementById('pwaInstall');
  const installBtnMobile = document.getElementById('pwaInstallMobile');

  // Detect iOS
  const isIos = /iPhone|iPad|iPod/.test(navigator.userAgent) && !window.MSStream;
  
  // Initialize deferredPrompt from global scope if available
  // Ensure we don't show if already installed (simplistic check: display-mode standalone)
  const isStandalone = window.matchMedia('(display-mode: standalone)').matches;
  if (isStandalone) {
      console.log('App is running in standalone mode');
      if (installBtn) installBtn.classList.add('d-none');
      if (installBtnMobile) installBtnMobile.classList.add('d-none');
      return;
  }

  // Show button if we have a prompt (Android/Desktop) OR if it's iOS
  if (deferredPrompt || isIos) {
    if (installBtn) {
        installBtn.classList.remove('d-none');
        installBtn.onclick = () => openInstallModal(isIos);
    }
    if (installBtnMobile) {
        installBtnMobile.classList.remove('d-none');
        // Mobile button already has onclick="installPWA()", but we can override or let installPWA handle it.
        // installPWA calls openInstallModal(isIos) internally, so we just need to show it.
        // However, we should ensure installPWA logic matches.
    }
  }
}

function openInstallModal(isIos) {
  const modalEl = document.getElementById('installModal');
  const actionDiv = document.getElementById('pwa-install-action');
  const iosDiv = document.getElementById('pwa-ios-instructions');
  const confirmBtn = document.getElementById('confirmInstallBtn');

  if (!modalEl) return;

  const modal = new bootstrap.Modal(modalEl);

  if (isIos) {
    // iOS State: Hide generic install button, show instructions
    if (actionDiv) actionDiv.style.display = 'none';
    if (iosDiv) iosDiv.classList.remove('d-none');
  } else {
    // Android/Desktop State: Show generic install button, hide instructions
    if (actionDiv) actionDiv.style.display = 'block';
    if (iosDiv) iosDiv.classList.add('d-none');
    
    // Bind click to trigger actual prompt
    if (confirmBtn) {
       // Remove previous event listeners to avoid duplicates if opened multiple times
       const newBtn = confirmBtn.cloneNode(true);
       confirmBtn.parentNode.replaceChild(newBtn, confirmBtn);
       
       newBtn.onclick = async () => {
           modal.hide();
           if (deferredPrompt) {
               deferredPrompt.prompt();
               const { outcome } = await deferredPrompt.userChoice;
               console.log(`User response to the install prompt: ${outcome}`);
               deferredPrompt = null;
               
               if (outcome === 'accepted') {
                   const btn = document.getElementById('pwaInstall');
                   const btnMobile = document.getElementById('pwaInstallMobile');
                   if (btn) btn.classList.add('d-none');
                   if (btnMobile) btnMobile.classList.add('d-none');
               }
           } else {
               // Fallback if deferredPrompt is missing but button was shown
               console.warn('No deferred prompt available');
           }
       };
    }
  }

  modal.show();
}

async function installPWA() {
   // Kept for backward compatibility or direct calls
   // Check if it's iOS or Android/Desktop and route accordingly
   const isIos = /iPhone|iPad|iPod/.test(navigator.userAgent) && !window.MSStream;
   openInstallModal(isIos);
}

// ============================================
// EXPOSE FUNCTIONS GLOBALLY
// ============================================
window.HamroPustak = {
  formatCurrency,
  formatDate,
  getUrlParam,
  printPage,
  copyToClipboard,
  addToCart,
  toggleWishlist,
  trackOrder,
  showToast,
  showModal,
  hideModal,
  submitReview,
  exportTableToCSV,
  performAjaxSearch,
  updateSearchResults,
  installPWA,
};
