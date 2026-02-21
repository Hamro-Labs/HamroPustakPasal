<?php
/**
 * Hamro Pustak - Wishlist
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

$user_id = get_current_user_id();
$wishlist_items = get_wishlist_items($conn, $user_id);

require_once 'includes/header.php';
?>

<div class="wishlist-page py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-primary py-4 text-center">
                        <div class="profile-avatar-wrapper mx-auto mb-3 text-white">
                            <i class="bi bi-heart display-1 opacity-75"></i>
                        </div>
                        <h4 class="text-white fw-bold mb-0">My Wishlist</h4>
                        <p class="text-white-50 small mb-0">Save items you love for later</p>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="profile.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-person fs-5"></i> My Profile
                            </a>
                            <a href="https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>" target="_blank" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-whatsapp fs-5 text-success"></i> Chat Support
                            </a>
                            <a href="wishlist.php" class="list-group-item list-group-item-action active py-3 px-4 d-flex align-items-center gap-3">
                                <i class="bi bi-heart fs-5"></i> Wishlist
                            </a>
                            <a href="logout.php" class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3 text-danger">
                                <i class="bi bi-box-arrow-right fs-5"></i> Sign Out
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-8">
                <h2 class="fw-bold mb-4">Saved Treasures</h2>

                <?php if (empty($wishlist_items)): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                        <div class="mb-4">
                            <i class="bi bi-heart display-1 text-muted opacity-25"></i>
                        </div>
                        <h4 class="fw-bold">Your wishlist is empty</h4>
                        <p class="text-muted">Save items you're interested in while browsing.</p>
                        <a href="products.php" class="btn btn-primary rounded-pill mt-3 px-5">Start Browsing</a>
                    </div>
                <?php else: ?>
                    <div class="wishlist-grid row g-3">
                        <?php foreach ($wishlist_items as $item): 
                            $detail_url = "product-detail.php?id={$item['item_id']}&type={$item['item_type']}";
                            $img_src = $item['item_type'] === 'book' ? 'assets/images/books/' . ($item['image_url'] ?: 'default.jpg') : 'assets/images/products/' . ($item['image_url'] ?: 'default.jpg');
                        ?>
                            <div class="col-sm-6">
                                <div class="card border-0 shadow-sm rounded-4 h-100 product-card overflow-hidden">
                                    <div class="p-3 text-center bg-white" style="height: 180px;">
                                        <a href="<?php echo $detail_url; ?>" class="stretched-link">
                                            <img src="<?php echo $img_src; ?>" class="img-fluid" style="max-height: 100%; object-fit: contain;" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                                        </a>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="small text-primary mb-1 fw-bold"><?php echo htmlspecialchars($item['category_name'] ?? 'General'); ?></div>
                                        <h6 class="fw-bold text-dark mb-2 text-truncate"><?php echo htmlspecialchars($item['item_name']); ?></h6>
                                        <div class="fw-bold text-danger mb-3">NPR <?php echo number_format($item['price'], 2); ?></div>
                                        
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-success btn-sm rounded-pill px-3 flex-grow-1 fw-bold position-relative z-2" onclick="buyOnWhatsApp(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                                <i class="bi bi-whatsapp me-2"></i> अर्डर गर्नुहोस्
                                            </button>
                                            <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger position-relative z-2" onclick="removeFromWishlist(<?php echo $item['item_id']; ?>, '<?php echo $item['item_type']; ?>', this)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function buyOnWhatsApp(item) {
    const fullImageUrl = `${window.location.origin}/${item.item_type === "book" ? "assets/images/books/" : "assets/images/products/"}${item.image_url || 'default.jpg'}`;
    const msg = `नमस्ते! म यो किताब / वस्तु  किन्न चाहन्छु (मेरो विशलिस्टबाट):\n\n` +
                `📦 सामान: ${item.item_name}\n` +
                `🆔 आईडी: ${item.item_id}\n` +
                `💰 मूल्य: NPR ${parseFloat(item.final_price).toLocaleString()}\n` +
                `🖼️ फोटो: ${fullImageUrl}\n` +
                `🔗 लिङ्क: ${window.location.origin}/product-detail.php?id=${item.item_id}&type=${item.item_type}\n\n` +
                `कृपया मलाई थप जानकारी दिनुहोला।`;
    
    window.open(`https://wa.me/<?php echo SHOP_WHATSAPP_NUMBER; ?>?text=${encodeURIComponent(msg)}`, '_blank');
}

async function removeFromWishlist(id, type, btn) {
    if (btn && !confirm('Remove from wishlist?')) return;
    
    try {
        const response = await fetch(`api/wishlist.php?action=remove&id=${id}&type=${type}`);
        const result = await response.json();
        
        if (result.success) {
            if (btn) {
                const card = btn.closest('.col-sm-6');
                card.style.opacity = '0';
                card.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    card.remove();
                    if (document.querySelectorAll('.wishlist-grid .col-sm-6').length === 0) {
                        location.reload();
                    }
                }, 4000);
            }
        }
    } catch (error) {
        console.error('Wishlist error:', error);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
