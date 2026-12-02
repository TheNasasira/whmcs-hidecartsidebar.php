<?php
/**
 * Hide cart sidebar (Categories + Actions) and the "Shopping Cart" title
 * on desktop and mobile.
 */
if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

// 1. CSS (loads in <head>)
add_hook('ClientAreaHeadOutput', 1, function ($vars) {
    return <<<HTML
<style>
    /* Sidebar panels */
    #order-standard_cart .cart-sidebar,
    #order-standard_cart .sidebar,
    .sidebar,
    .sidebar-collapsed,
    .sidebar-primary,
    .sidebar-secondary,
    .card-sidebar,
    .panel-sidebar,
    [menuitemname="Categories"],
    [menuitemname="Actions"],
    [menuItemName="Categories"],
    [menuItemName="Actions"] {
        display: none !important;
    }

    /* Page title and breadcrumb */
    .master-breadcrumb,
    .breadcrumb,
    .page-header,
    .header-lined {
        display: none !important;
    }

    /* Full-width cart content */
    #order-standard_cart .cart-body,
    .primary-content {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
        float: none !important;
    }
</style>
HTML;
});

// 2. JavaScript fallback (loads before </body>)
add_hook('ClientAreaFooterOutput', 1, function ($vars) {
    return <<<HTML
<script>
(function () {
    function removeByHeadingText() {
        // Remove sidebar panels whose header says Categories or Actions
        var names = ['categories', 'actions'];
        document.querySelectorAll('.card, .panel, .list-group, [class*="sidebar"]').forEach(function (el) {
            var head = el.querySelector('.card-header, .panel-heading, .card-title, h3, h4, a');
            if (head && names.indexOf(head.textContent.trim().toLowerCase()) !== -1) {
                var target = el.closest('.card, .panel') || el;
                target.style.display = 'none';
            }
        });

        // Hide the "Shopping Cart" title banner
        document.querySelectorAll('h1, h2').forEach(function (h) {
            if (h.textContent.trim().toLowerCase() === 'shopping cart') {
                var wrap = h.closest('section, header, .page-title, .page-header, .header-lined')
                           || h.parentElement;
                wrap.style.display = 'none';
            }
        });

        // Make content full width
        document.querySelectorAll('#order-standard_cart .cart-body, .primary-content').forEach(function (el) {
            el.style.width = '100%';
            el.style.maxWidth = '100%';
            el.style.flex = '0 0 100%';
        });
    }

    document.addEventListener('DOMContentLoaded', removeByHeadingText);
    removeByHeadingText();
    // Catch anything rendered later (mobile collapse menus, AJAX steps)
    new MutationObserver(removeByHeadingText).observe(document.body, { childList: true, subtree: true });
})();
</script>
HTML;
});
