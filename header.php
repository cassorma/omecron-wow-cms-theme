<?php
/**
 * Page header: site name / logo, the menu, log in / account links (inc/navigation.php) and the cart link.
 */

defined('ABSPATH') || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?> class="acore-dark">
<head>
    <meta charset="<?php echo esc_attr(get_bloginfo('charset')); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAzMiAzMiI+CiAgICA8cmVjdCB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHJ4PSI2IiBmaWxsPSIjMDAyMjQ0Ii8+CiAgICA8dGV4dCB4PSI1MCUiIHk9IjUwJSIgZG9taW5hbnQtYmFzZWxpbmU9ImNlbnRyYWwiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZpbGw9IndoaXRlIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjAiIGZvbnQtd2VpZ2h0PSJib2xkIj4mT21lZ2E7PC90ZXh0Pgo8L3N2Zz4=">
    <link rel="shortcut icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAzMiAzMiI+CiAgICA8cmVjdCB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHJ4PSI2IiBmaWxsPSIjMDAyMjQ0Ii8+CiAgICA8dGV4dCB4PSI1MCUiIHk9IjUwJSIgZG9taW5hbnQtYmFzZWxpbmU9ImNlbnRyYWwiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGZpbGw9IndoaXRlIiBmb250LWZhbWlseT0iQXJpYWwsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iMjAiIGZvbnQtd2VpZ2h0PSJib2xkIj4mT21lZ2E7PC90ZXh0Pgo8L3N2Zz4=">

    <?php wp_head(); ?>
        <style>
        /* Institutional Header Redesign */
        .acore-header {
            background: radial-gradient(circle at center, #004488 0%, #002244 100%);
            color: white;
            padding: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .acore-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            height: 80px;
        }
        .acore-branding .acore-site-title {
            color: white !important;
            font-size: 24px;
            font-weight: 800;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .acore-nav {
            display: flex;
            align-items: center;
        }
        .acore-nav-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 25px;
        }
        .acore-nav-list li a {
            color: rgba(255,255,255,0.85) !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: color 0.2s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .acore-nav-list li a:hover, .acore-nav-list li a.current {
            color: white !important;
        }
        .acore-account {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .acore-account-name {
            color: white !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            opacity: 0.9;
        }
        .acore-account-btn {
            background: #ffffff !important;
            color: #003366 !important;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            transition: all 0.2s;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .acore-account-btn:hover {
            background: #f0f0f0 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        .acore-cart-link {
            color: white !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            background: #002244;
            padding: 8px 12px;
            border-radius: 4px;
        }
        .acore-cart-count {
            background: #ffcc00;
            color: #003366;
            font-weight: 800;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 4px;
        }
        
        @media (max-width: 768px) {
            .acore-header-inner {
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
                height: 70px !important;
                padding: 0 15px !important;
            }
            .acore-branding .acore-site-title {
                font-size: 16px !important;
                text-align: left !important;
            }
            .acore-account {
                justify-content: flex-end !important;
                gap: 5px !important;
                width: auto !important;
                display: flex !important;
            }
            .acore-account-btn {
                padding: 5px 8px !important;
                font-size: 10px !important;
                flex: none !important;
                text-align: center !important;
                width: auto !important;
            }
            .acore-nav {
                display: none !important;
            }
        }
    </style>

    <script>
(function() {
    function forceTitle() {
        if (document.title !== 'Glacial Reach') {
            document.title = 'Glacial Reach';
        }
    }
    forceTitle();
    const observer = new MutationObserver(forceTitle);
    observer.observe(document.querySelector('head'), { subtree: true, characterData: true, childList: true });
})();
</script>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text acore-skip-link" href="#content"><?php esc_html_e('Skip to content', 'acore-development'); ?></a>

<header class="acore-header">
    <div class="acore-container acore-header-inner">
                <div class="acore-branding">
            <a class="acore-site-title" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
        </div>

        <?php acore_theme_primary_navigation(); ?>

        <?php acore_theme_account_links(); ?>

        <?php if (function_exists('WC') && WC()->cart) :
            $count = WC()->cart->get_cart_contents_count();
        ?>
            <a class="acore-cart-link" href="<?php echo esc_url(wc_get_cart_url()); ?>">
                <?php esc_html_e('Cart', 'acore-development'); ?>
                <span class="acore-cart-count"><?php echo esc_html(number_format_i18n($count)); ?></span>
            </a>
        <?php endif; ?>
    </div>
</header>

<main id="content" class="acore-container acore-main">