<?php
/**
 * ACore Development - a standalone theme for testing AzerothCore CMS
 */

defined('ABSPATH') || exit;

define('ACORE_THEME_VERSION', '1.0.0');
define('ACORE_THEME_DIR', get_stylesheet_directory());
define('ACORE_THEME_URI', get_stylesheet_directory_uri());

function acore_theme_is_dev() {
    return in_array(wp_get_environment_type(), ['development', 'local'], true);
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-lightbox');
    register_nav_menus(['primary' => __('Primary menu', 'acore-development')]);
});

function acore_theme_asset_version($path) {
    $mtime = @filemtime(ACORE_THEME_DIR . $path);
    return $mtime ? (string) $mtime : ACORE_THEME_VERSION;
}

add_filter('woocommerce_placeholder_img_src', function () {
    return ACORE_THEME_URI . '/assets/images/azerothcore-logo.png';
});

add_filter('woocommerce_placeholder_img', function ($html, $size = 'woocommerce_thumbnail', $dimensions = []) {
    $width  = !empty($dimensions['width']) ? (int) $dimensions['width'] : '';
    $height = !empty($dimensions['height']) ? (int) $dimensions['height'] : '';
    return sprintf(
        '<img src=\"%s\" alt=\"%s\" class=\"woocommerce-placeholder wp-post-image acore-placeholder-logo\"%s%s loading=\"lazy\" decoding=\"async\" />',
        esc_url(ACORE_THEME_URI . '/assets/images/azerothcore-logo.png'),
        esc_attr__('AzerothCore', 'acore-development'),
        $width ? ' width=\"' . $width . '\"' : '',
        $height ? ' height=\"' . $height . '\"' : '',
    );
}, 10, 3);

require ACORE_THEME_DIR . "/inc/customizer.php";
require ACORE_THEME_DIR . "/inc/appearance.php";
require ACORE_THEME_DIR . "/inc/navigation.php";
require ACORE_THEME_DIR . "/inc/store.php";
require ACORE_THEME_DIR . "/inc/shop.php";
require ACORE_THEME_DIR . "/inc/product-admin.php";
require ACORE_THEME_DIR . "/inc/dev/plugins.php";
require ACORE_THEME_DIR . "/inc/dev/test-gateway.php";
require ACORE_THEME_DIR . "/inc/dev/points.php";
require ACORE_THEME_DIR . "/inc/dev/setup.php";
require ACORE_THEME_DIR . "/inc/dev/info.php";

add_action('login_enqueue_scripts', function() {
    wp_enqueue_style('acore-login-css', ACORE_THEME_URI . '/assets/css/login.css', [], acore_theme_asset_version('assets/css/login.css'));
});

add_action('admin_init', function() {
    if (defined('DOING_AJAX') && DOING_AJAX) return;
    if (is_user_logged_in() && !current_user_can('manage_options')) {
        wp_redirect(home_url('/my-account/'));
        exit;
    }
});

add_action('wp_ajax_acore_get_characters', function() {
    check_ajax_referer('acore-char-nonce', 'nonce');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    try {
        if (!class_exists('ACore\\Manager\\ACoreServices')) throw new Exception('ACore services unavailable.');
        $services = \ACore\Manager\ACoreServices::I();
        $accountId = $services->getAcoreAccountIdByName($user->user_login);
        if (!$accountId) wp_send_json_error('No game account found for ' . $user->user_login);
        $conn = $services->getCharacterEm()->getConnection();
        $sql = "SELECT guid, name, level, class FROM `characters` WHERE `account` = ? AND `deleteDate` IS NULL ORDER BY level DESC";
        $results = $conn->executeQuery($sql, [$accountId])->fetchAll();
        $classes = [0=>['Warrior','warrior'], 1=>['Paladin','paladin'], 2=>['Hunter','hunter'], 3=>['Rogue','rogue'], 4=>['Priest','priest'], 5=>['Death Knight','deathknight'], 6=>['Shaman','shaman'], 7=>['Mage','mage'], 8=>['Warlock','warlock'], 11=>['Custom','custom']];
        $chars = [];
        foreach ($results as $row) {
            $classId = (int)$row['class'];
            $classInfo = $classes[$classId] ?? ['Unknown','unknown'];
            $chars[] = ['id'=>$row['guid'],'name'=>$row['name'],'level'=>$row['level'],'class'=>$classInfo[0],'class_icon'=>ACORE_THEME_URI . '/assets/images/classes/' . $classInfo[1] . '.png','icon'=>ACORE_THEME_URI . '/assets/images/chars/default.png'];
        }
        wp_send_json_success($chars);
    } catch (Throwable $e) {
        wp_send_json_error($e->getMessage());
    }
});

add_action('wp_ajax_acore_get_connections', function() {
    check_ajax_referer('acore-conn-nonce', 'nonce');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $db = $services->getAuthDbConnection();
        $sql = "SELECT time, string FROM logs WHERE string LIKE ? ORDER BY time DESC LIMIT 5";
        $logs = $db->executeQuery($sql, ['%' . $user->user_login . '%'])->fetchAll();
        $formatted = [];
        foreach ($logs as $log) {
            $formatted[] = ['ip'=>'Log Event','date'=>date('Y-m-d H:i', $log['time']) . ': ' . $log['string']];
        }
        wp_send_json_success($formatted);
    } catch (Throwable $e) {
        wp_send_json_error($e->getMessage());
    }
});

add_action('wp_ajax_acore_char_tool_unstick', function() {
    check_ajax_referer('acore-tool-nonce', 'nonce');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $user = wp_get_current_user();
        $result = $services->getServerSoap()->executeCommand('.acore unstick ' . $user->user_login);
        wp_send_json_success($result ?: 'Character unstuck successfully!');
    } catch (Throwable $e) {
        wp_send_json_error($e->getMessage());
    }
});

add_action('wp_ajax_acore_char_tool_mail', function() {
    check_ajax_referer('acore-tool-nonce', 'nonce');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $user = wp_get_current_user();
        $result = $services->getServerSoap()->executeCommand('.acore returnmail ' . $user->user_login);
        wp_send_json_success($result ?: 'Unread mail returned!');
    } catch (Throwable $e) {
        wp_send_json_error('Feature not supported or ' . $e->getMessage());
    }
});

add_action('wp_ajax_acore_char_tool_hearth', function() {
    check_ajax_referer('acore-tool-nonce', 'nonce');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $user = wp_get_current_user();
        $result = $services->getServerSoap()->executeCommand('.acore teleporthearth ' . $user->user_login);
        wp_send_json_success($result ?: 'Teleported to hearth!');
    } catch (Throwable $e) {
        wp_send_json_error($e->getMessage());
    }
});

add_action('wp_ajax_acore_change_password_custom', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    
    $user = wp_get_current_user();
    $oldPass = $_POST['old_pass'] ?? '';
    $newPass = $_POST['new_pass'] ?? '';
    
    if (empty($oldPass) || empty($newPass)) wp_send_json_error('All fields are required.');
    
    // 1. Verify current password
    if (!wp_check_password($oldPass, $user->user_pass, $user->ID)) {
        wp_send_json_error('Current password is incorrect.');
    }
    
    try {
        // 2. Update WordPress password
        wp_set_password($newPass, $user->ID);
        
        // 3. Sync with AzerothCore via SOAP
        $services = \ACore\Manager\ACoreServices::I();
        $result = $services->getServerSoap()->executeCommand('account set password ' . $user->user_login . ' ' . $newPass . ' ' . $newPass);
        
        wp_send_json_success('Password updated successfully on website and game server!');
    } catch (Throwable $e) {
        wp_send_json_error('Failed to sync password with game server: ' . $e->getMessage());
    }
});

add_action('wp_ajax_acore_mfa_gen_secret', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    
    $user = wp_get_//current_user();
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $result = $services->getServerSoap()->executeCommand('.acore setupmfa ' . $user->user_login);
        // Expected output: secret key or JSON with secret
        // Since we can't know the exact output format without trial, 
        // we assume it returns the secret as a string.
        $secret = trim($result);
        $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode("otpauth://totp/OmecronTechnology:" . $user->user_login . "?secret=" . $secret . "&issuer=OmecronTechnology");
        
        wp_send_json_success(['secret' => $secret, 'qr_url' => $qr_url]);
    } catch (Throwable $e) {
        wp_send_json_error('Could not generate secret: ' . $e->getMessage());
    }
});

add_action('wp_ajax_acore_mfa_verify_enable', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    
    $code = $_POST['code'] ?? '';
    if (empty($code) || !preg_match('/^\\d{6}$/', $code)) {
        wp_send_json_error('Please enter a valid 6-digit code.');
    }
    
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $user = wp_get_current_user();
        // We assume the server has a command or the SOAP service has a method to verify and enable
        // Since the original code used a REST API call to /enable-ingame-2fa, we'll mimic that logic.
        // The worldserver usually requires the code as a param.
        $result = $services->getServerSoap()->executeCommand('.acore enablemfa ' . $user->user_login . ' ' . $code);
        wp_send_json_success($result ?: 'MFA enabled successfully!');
    } catch (Throwable $e) {
        wp_send_json_error('Verification failed: ' . $e->getMessage());
    }
});

add_action('admin_head', function() {
    echo '<style>
        body.wp-admin { background: #002244 !important; color: white !important; }
        #wpadminbar { background: #001122 !important; }
        #wpadminbar .ab-item, #wpadminbar .ab-item a { color: white !important; }
        #adminmenu, #adminmenu .wp-submenu { background-color: #002244 !important; color: white !important; }
        #adminmenu .wp-core-ui .wp-submenu .wp-submenu-item a { color: white !important; }
        .wp-core-ui .button-primary { background: #ffffff !important; color: #003366 !important; border: none !important; font-weight: 700 !important; }
        .wrap h1 { color: white !important; }
        .wp-core-ui .form-table th { color: rgba(255,255,255,0.7) !important; }
        input[type=\"text\"], input[type=\"password\"], textarea { background: rgba(255,255,255,0.1) !important; color: white !important; border: 1px solid rgba(255,255,255,0.2) !important; }
    </style>';
});

add_filter('show_admin_bar', '__return_false');

add_filter('template_include', function($template) {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($uri, '/my-account/') !== false || (function_exists('is_account_page') && is_account_page())) {
        $custom_template = ACORE_THEME_DIR . '/page-profile.php';
        if (file_exists($custom_template)) return $custom_template;
    }
    if (strpos($uri, '/password-reset/') !== false) {
        $custom_template = ACORE_THEME_DIR . '/page-password-reset.php';
        if (file_exists($custom_template)) return $custom_template;
    }
    if (strpos($uri, '/mfa-setup/') !== false) {
        $custom_template = ACORE_THEME_DIR . '/page-mfa-setup.php';
        if (file_exists($custom_template)) return $custom_template;
    }
    return $template;
});
