            </main>
        </div>
    </div>
    
    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <?php
    // Cache busting for JavaScript files
    $js_version = filemtime(__DIR__ . '/../assets/js/admin.js');
    ?>
    
    <!-- Admin Core JS -->
    <script src="/hm/admin/assets/js/admin.js?v=<?= $js_version ?>"></script>
    <script src="/hm/admin/assets/js/admin-mobile.js?v=<?= $js_version ?>"></script>
    <script src="/hm/admin/assets/js/admin-fixes.js?v=<?= $js_version ?>"></script>
    
    <!-- Enhancement Scripts -->
    <script src="/hm/admin/assets/js/ux-utilities.js?v=<?= $js_version ?>"></script>
    <script src="/hm/admin/assets/js/command-palette.js?v=<?= $js_version ?>"></script>
    <script src="/hm/admin/assets/js/enhanced-tables.js?v=<?= $js_version ?>"></script>
    
    <script>
        // Global CSRF token for AJAX requests
        window.CSRF_TOKEN = '<?php echo generate_csrf_token(); ?>';
    </script>
    
    <?php if (isset($extra_js)): ?>
        <?php foreach ($extra_js as $js_file): ?>
            <script src="<?= htmlspecialchars($js_file) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
