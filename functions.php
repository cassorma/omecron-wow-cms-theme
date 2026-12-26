<?php
/**
 * ACore Development - a standalone theme for testing AzerothCore CMS
 */

defined('ABSPATH') || exit;

add_filter('pre_get_document_title', function() {
    return 'Glacial Reach WotLK';
}, 9999);
add_filter('document_title_parts', function($title) {
    return ['Glacial Reach WotLK'];
}, 9999);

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
    $mtime = @filemtime(ACORE_THEME_DIR . '/' . ltrim($path, '/'));
    return $mtime ? (string) $mtime : ACORE_THEME_VERSION;
}

add_filter('woocommerce_placeholder_img_src', function () {
    return ACORE_THEME_URI . '/assets/images/azerothcore-logo.png';
});

add_filter('woocommerce_placeholder_img', function ($html, $size = 'woocommerce_thumbnail', $dimensions = []) {
    $width  = !empty($dimensions['width']) ? (int) $dimensions['width'] : '';
    $height = !empty($dimensions['height']) ? (int) $dimensions['height'] : '';
    return sprintf(
        '<img src="%s" alt="%s" class="woocommerce-placeholder wp-post-image acore-placeholder-logo"%s%s loading="lazy" decoding="async" />',
        esc_url(ACORE_THEME_URI . '/assets/images/azerothcore-logo.png'),
        esc_attr__('AzerothCore', 'acore-development'),
        $width ? ' width="' . $width . '"' : '',
        $height ? ' height="' . $height . '"' : '',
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
    wp_enqueue_style('acore-login-css', ACORE_THEME_URI . '/assets/css/login.css', [], '9999');
});

add_action('wp_enqueue_scripts', function() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $auth_pages = ['/login', '/register', '/password-reset', '/mfa-setup'];
    foreach ($auth_pages as $page) {
        if (strpos($uri, $page) !== false) {
            wp_enqueue_style('acore-login-css', ACORE_THEME_URI . '/assets/css/login.css', [], '9999');
            break;
        }
    }
});

add_action('wp_login', function($user_login, $user) {
    try {
        $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
        $stmt = $pdo->prepare("SELECT id FROM account WHERE username = ?");
        $stmt->execute([$user_login]);
        $account = $stmt->fetch();
        if ($account) {
            $stmt = $pdo->prepare("INSERT INTO login_history (account_id, login_time, ip, source) VALUES (?, NOW(), ?, 'web')");
            $stmt->execute([$account['id'], $_SERVER['REMOTE_ADDR']]);
        }
    } catch (Throwable $e) {
        error_log("ACORE_WEB_LOGIN_LOG_ERROR: " . $e->getMessage());
    }
}, 10, 2);

add_action('admin_init', function() {
    if (defined('DOING_AJAX') && DOING_AJAX) return;
    if (is_user_logged_in() && !current_user_can('manage_options')) {
        wp_redirect(home_url('/my-account/'));
        exit;
    }
});

$custom_login_handler = function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($password)) {
        wp_send_json_error('Both username and password are required.');
    }
    $creds = array('user_login' => $username, 'user_password' => $password, 'remember' => true);
    $user = wp_signon($creds, false);
    if (is_wp_error($user)) {
        wp_send_json_error($user->get_error_message());
    } else {
        wp_send_json_success('Login successful!');
    }
};
add_action('wp_ajax_acore_custom_login', $custom_login_handler);
add_action('wp_ajax_nopriv_acore_custom_login', $custom_login_handler);


function acore_validate_password_complexity($username, $password, $accountId = null) {
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }
    if (strtolower($password) === strtolower($username)) {
        return 'Password cannot be the same as your username.';
    }
    if (stripos($password, $username) !== false) {
        return 'Password cannot contain your username.';
    }
    
    if ($accountId) {
        try {
            $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
            $stmt = $pdo->prepare("SELECT hash FROM account_password_history WHERE account_id = ? ORDER BY changed_at DESC LIMIT 5");
            $stmt->execute([$accountId]);
            $history = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            foreach ($history as $old_hash) {
                if (password_verify($password, $old_hash)) {
                    return 'Password cannot be one of your last 5 passwords.';
                }
            }
        } catch (Throwable $e) {
            error_log("ACORE_PWD_HIST_ERROR: " . $e->getMessage());
        }
    }
    return true;
}

function acore_record_password_history($accountId, $password) {
    try {
        $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
        $stmt = $pdo->prepare("INSERT INTO account_password_history (account_id, hash) VALUES (?, ?)");
        $stmt->execute([$accountId, password_hash($password, PASSWORD_DEFAULT)]);
    } catch (Throwable $e) {
        error_log("ACORE_PWD_HIST_INSERT_ERROR: " . $e->getMessage());
    }
}

$custom_register_handler = function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    $username = sanitize_user($_POST['username'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($username) || empty($email) || empty($password)) {
        wp_send_json_error('Username, email, and password are required.');
    }
    
    // Complexity Requirements
    if (strlen($password) < 8) {
        wp_send_json_error('Password must be at least 8 characters long.');
    }
    if (strpos(strtolower($password), strtolower($username)) !== false) {
        wp_send_json_error('Password cannot contain your username.');
    }

    if (username_exists($username)) {
        wp_send_json_error('Username is already taken.');
    }
    if (email_exists($email)) { } $val = acore_validate_password_complexity($username, $password); if ($val !== true) { wp_send_json_error($val); }
        wp_send_json_error('Email is already registered.');
    }
    $user_id = wp_create_user($username, $password, $email);
    if (is_wp_error($user_id)) {
        wp_send_json_error($user->get_error_message());
    } else {
        try {
            $services = \ACore\Manager\ACoreServices::I();
            $soap = $services->getServerSoap();
            $result = $soap->executeCommand("account create $username $password $email");
            if (strpos(strtolower($result), 'error') !== false || strpos(strtolower($result), 'failed') !== false) {
                throw new Exception("SOAP Error: " . $result);
            }
            
            // Record first password in history
            $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
            $stmt = $pdo->prepare("SELECT id FROM account WHERE username = ?");
            $stmt->execute([$username]);
            $acc = $stmt->fetch();
            if ($acc) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $hist = $pdo->prepare("INSERT INTO password_history (account_id, password_hash) VALUES (?, ?)");
                $hist->execute([$acc['id'], $hash]);
            }

            try { $services = \ACore\Manager\ACoreServices::I(); $accountId = $services->getAcoreAccountIdByName($username); acore_record_password_history($accountId, $password); } catch(Throwable $e){} wp_send_json_success('Account created successfully! Please log in.');
        } catch (Throwable $e) {
            error_log("ACORE_REG_SOAP_ERROR: " . $e->getMessage());
            wp_send_json_error('Account created on website, but failed to sync with game server.');
        }
    }
};
add_action('wp_ajax_acore_custom_register', $custom_register_handler);
add_action('wp_ajax_nopriv_acore_custom_register', $custom_register_handler);

add_action('init', function() {
    global $pagenow;
    if ($pagenow === 'wp-login.php') {
        if (isset($_GET['action'])) return;
        if (isset($_POST['log'])) return;
        if (current_user_can('manage_options')) return;
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        if (strpos($uri, '/login') !== false) return;
        wp_redirect(home_url('/login'));
        exit;
    }
});

add_action('wp_ajax_acore_get_account_details', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    try {
        $host = '10.20.209.7'; $db = 'acore_auth'; $user_db = 'acore'; $pass_db = 'acore'; $charset = 'utf8mb4';
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $pdo = new PDO($dsn, $user_db, $pass_db, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        $realm = $pdo->query("SELECT name FROM realmlist LIMIT 1")->fetch();
        $stmt = $pdo->prepare("SELECT email, totp_secret, gmlevel FROM account WHERE username = ?");
        $stmt->execute([$user->user_login]);
        $account = $stmt->fetch();
        if (!$account) throw new Exception('Account not found');
        wp_send_json_success(['realm' => $realm['name'] ?? 'AzerothCore', 'email' => $account['email'] ?? 'N/A', 'mfa_enabled' => (!empty($account['totp_secret'])), 'gmlevel' => (int)$account['gmlevel']]);
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_update_email', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user(); $newEmail = $_POST['email'] ?? '';
    if (empty($newEmail) || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) wp_send_json_error('Invalid email.');
    try {
        $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
        $stmt = $pdo->prepare("UPDATE account SET email = ? WHERE username = ?");
        $stmt->execute([$newEmail, $user->user_login]);
        wp_send_json_success('Updated successfully!');
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_get_characters', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $accountId = $services->getAcoreAccountIdByName($user->user_login);
        if (!$accountId) wp_send_json_error('No account found');
        $conn = $services->getCharacterEm()->getConnection();
        $results = $conn->executeQuery("SELECT guid, name, level, class, race, gender FROM `characters` WHERE `account` = ? AND `deleteDate` IS NULL ORDER BY `order` ASC, level DESC", [$accountId])->fetchAll();
        $classes = [0=>'Warrior', 1=>'Paladin', 2=>'Paladin', 3=>'Rogue', 4=>'Priest', 5=>'Death Knight', 6=>'Shaman', 7=>'Shaman', 8=>'Warlock', 11=>'Druid', 12=>'Custom'];
        $raceNames = [0=>'Human', 1=>'Orc', 2=>'Undead', 3=>'Night Elf', 4=>'Night Elf', 5=>'Gnome', 6=>'Troll', 7=>'Blood Elf', 8=>'Draenei', 10=>'Blood Elf', 11=>'Draenei'];

        $chars = [];
        foreach ($results as $row) {
            $classId = (int)$row['class'];
            $raceId = (int)$row['race'];
            $gender = ($row['gender'] == 1) ? 'f' : 'm';
            
            // Ensure class icon exists or fallback
            $classIcon = ACORE_THEME_URI . '/assets/images/classes/' . $classId . '.webp';
            
            // Ensure race icon exists or fallback
            
            $raceIcon = ACORE_THEME_URI . '/assets/images/races/' . $raceId . $gender . '.webp';
            
            $chars[] = [
                'id' => $row['guid'],
                'name' => $row['name'],
                'level' => $row['level'],
                'class' => $classes[$classId] ?? 'Unknown',
                'class_icon' => $classIcon,
                'race' => $raceNames[$raceId] ?? 'Unknown',
                'race_icon' => $raceIcon,
                'icon' => ACORE_THEME_URI . '/assets/images/chars/default.png'
            ];
        }
        wp_send_json_success($chars);
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});;;;;;;;;

add_action('wp_ajax_acore_save_char_order', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $order = $_POST['order'] ?? '';
    try {
        $user = wp_get_current_user();
        $services = \ACore\Manager\ACoreServices::I();
        $accountId = $services->getAcoreAccountIdByName($user->user_login);
        $conn = $services->getCharacterEm()->getConnection();
        $guids = explode(',', $order);
        foreach ($guids as $index => $guid) {
            $conn->executeStatement("UPDATE `characters` SET `order` = ? WHERE guid = ?", [$index, (int)$guid]);
        }
        wp_send_json_success('Saved successfully!');
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_get_connections', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    try {
        $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
        $stmt = $pdo->prepare("SELECT id FROM account WHERE username = ?");
        $stmt->execute([$user->user_login]);
        $account = $stmt->fetch();
        if (!$account) wp_send_json_error('Account not found');
        
        $accountId = $account['id'];
        $stmt = $pdo->prepare("SELECT login_time, ip, source FROM login_history WHERE account_id = ? ORDER BY login_time DESC LIMIT 10");
        $stmt->execute([$accountId]);
        $history = $stmt->fetchAll();
        
        $formatted = [];
        foreach ($history as $row) {
            $source = ($row['source'] === 'web') ? '🌐 Web' : '🎮 Game';
            $formatted[] = [
                'ip' => $row['ip'],
                'date' => date('Y-m-d H:i', strtotime($row['login_time'])) . " ($source)"
            ];
        }
        wp_send_json_success($formatted);
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_char_tool_unstick', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $charId = $_POST['charId'] ?? '';
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $conn = $services->getCharacterEm()->getConnection();
        $conn->executeStatement("UPDATE `characters` SET position_x = 0, position_y = 0, position_z = 0, map = 0 WHERE guid = ?", [$charId]);
        wp_send_json_success('Unstuck!');
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_char_tool_mail', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $charId = $_POST['charId'] ?? '';
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $conn = $services->getCharacterEm()->getConnection();
        $conn->executeStatement("UPDATE `mail` SET checked = 1 WHERE receiver = ?", [$charId]);
        wp_send_json_success('Returned!');
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_char_tool_hearth', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $charId = $_POST['charId'] ?? '';
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $conn = $services->getCharacterEm()->getConnection();
        $conn->executeStatement("UPDATE `characters` SET position_x = 0, position_y = 0, position_z = 0, map = 0 WHERE guid = ?", [$charId]);
        wp_send_json_success('Teleported!');
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_change_password_custom', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    $oldPass = $_POST['old_pass'] ?? ''; $newPass = $_POST['new_pass'] ?? '';
    if (!wp_check_password($oldPass, $user->user_pass, $user->ID)) wp_send_json_error('Wrong old password.'); $services = \ACore\Manager\ACoreServices::I(); $accId = $services->getAcoreAccountIdByName($user->user_login); $val = acore_validate_password_complexity($user->user_login, $newPass, $accId); if ($val !== true) { wp_send_json_error($val); }
    try {
        wp_set_password($newPass, $user->ID);
        $services = \ACore\Manager\ACoreServices::I();
        $services->getServerSoap()->executeCommand('account set password ' . $user->user_login . ' ' . $newPass . ' ' . $newPass);
        acore_record_password_history($accId, $newPass); wp_send_json_success('Updated!');
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_mfa_gen_secret', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    $secret = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'), 0, 16);
    update_user_meta($user->ID, 'acore_mfa_pending_secret', $secret);
    $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode("otpauth://totp/Glacial ReachTechnology:" . $user->user_login . "?secret=" . $secret . "&issuer=Glacial ReachTechnology");
    wp_send_json_success(['secret' => $secret, 'qr_url' => $qr_url]);
});

add_action('wp_ajax_acore_mfa_verify_enable', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) wp_send_json_error('Invalid security token.');
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    $user = wp_get_current_user();
    $code = $_POST['code'] ?? '';
    $secret = get_user_meta($user->ID, 'acore_mfa_pending_secret', true);
    if (!acore_totp_validate($secret, $code)) wp_send_json_error('Invalid code.');
    try {
        $services = \ACore\Manager\ACoreServices::I();
        $accountId = $services->getAcoreAccountIdByName($user->user_login);
        $conn = $services->getAccountEm()->getConnection();
        $conn->executeStatement('UPDATE account SET totp_secret = ? WHERE id = ?', [$secret, $accountId]);
        delete_user_meta($user->ID, 'acore_mfa_pending_secret');
        wp_send_json_success('MFA Enabled!');
    } catch (Throwable $e) { wp_send_json_error($e->getMessage()); }
});

add_action('wp_ajax_acore_upload_profile_pic', function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    if (!is_user_logged_in()) wp_send_json_error('Unauthorized');
    if (empty($_FILES['profile_pic'])) wp_send_json_error('No file uploaded.');

    require_once(ABSPATH . 'wp-admin/includes/file.php');
    $uploaded_file = wp_handle_upload($_FILES['profile_pic'], ['test_form' => false]);

    if (is_wp_error($uploaded_file)) {
        wp_send_json_error($uploaded_file->get_error_message());
    }

    update_user_meta(get_current_user_id(), 'acore_profile_pic', $uploaded_file['url']);
    wp_send_json_success(['url' => $uploaded_file['url']]);
});

add_action('admin_head', function() {
    echo '<style>body.wp-admin { background: #002244 !important; color: white !important; } #wpadminbar { background: #001122 !important; } #adminmenu { background-color: #002244 !important; }</style>';
});

add_filter('show_admin_bar', '__return_false');

add_filter('template_include', function($template) {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($uri, '/my-account/') !== false || (function_exists('is_account_page') && is_account_page())) return ACORE_THEME_DIR . '/page-profile.php';
    if (strpos($uri, '/password-reset/') !== false) return ACORE_THEME_DIR . '/page-password-reset.php';
    if (strpos($uri, '/mfa-setup/') !== false) return ACORE_THEME_DIR . '/page-mfa-setup.php';
    if (strpos($uri, '/login') !== false) return ACORE_THEME_DIR . '/page-login.php';
    if (strpos($uri, '/register') !== false) return ACORE_THEME_DIR . '/page-register.php';
    if (strpos($uri, '/reset-password-token/') !== false) return ACORE_THEME_DIR . '/page-reset-password-token.php';
    
    return $template;
}, 999);

$request_reset_handler = function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    $email = sanitize_email($_POST['email'] ?? '');
    if (empty($email)) {
        wp_send_json_error('Email is required.');
    }
    try {
        $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
        $stmt = $pdo->prepare("SELECT id FROM account WHERE email = ?");
        $stmt->execute([$email]);
        $account = $stmt->fetch();
        if (!$account) {
            // For security, we don't reveal if the account doesn't exist.
            wp_send_json_success('If an account is associated with this email, you will receive a reset link.');
        }
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $update = $pdo->prepare("UPDATE account SET reset_token = ?, token_expiry = ? WHERE id = ?");
        $update->execute([$token, $expiry, $account['id']]);
        
        $reset_url = home_url('/reset-password-token/?token=' . $token);
        $message = "You requested a password reset for your Glacial Reach account. Please click the link below to set a new password (valid for 1 hour):\n\n" . $reset_url;
        $headers = array('Content-Type: text/plain; charset=UTF-8');
        
        if (wp_mail($email, 'Password Reset Request', $message, $headers)) {
            wp_send_json_success('Reset link has been sent to your email.');
        } else {
            throw new Exception('Email delivery failed.');
        }
    } catch (Throwable $e) {
        error_log("ACORE_RESET_REQ_ERROR: " . $e->getMessage());
        wp_send_json_error('An error occurred while processing your request.');
    }
};
add_action('wp_ajax_acore_request_password_reset', $request_reset_handler);
add_action('wp_ajax_nopriv_acore_request_password_reset', $request_reset_handler);


$execute_reset_handler = function() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acore-tool-nonce')) {
        wp_send_json_error('Invalid security token.');
    }
    $token = sanitize_text_field($_POST['token'] ?? '');
    $new_pass = $_POST['password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';
    if (empty($token) || empty($new_pass) || $new_pass !== $confirm_pass) {
        wp_send_json_error('Passwords do not match or missing information.');
    }
    try {
        $pdo = new PDO("mysql:host=10.20.209.7;dbname=acore_auth", 'acore', 'acore');
        $stmt = $pdo->prepare("SELECT id, username FROM account WHERE reset_token = ? AND token_expiry > NOW()");
        $stmt->execute([$token]);
        $account = $stmt->fetch();
        if (!$account) { } $val = acore_validate_password_complexity($account['username'], $new_pass, $account['id']); if ($val !== true) { wp_send_json_error($val); }
            wp_send_json_error('The reset link is invalid or has expired.');
        }

        // Complexity Requirements
        if (strlen($new_pass) < 8) {
            wp_send_json_error('Password must be at least 8 characters long.');
        }
        if (strpos(strtolower($new_pass), strtolower($account['username'])) !== false) {
            wp_send_json_error('Password cannot contain your username.');
        }

        // Check last 5 passwords
        $stmt_hist = $pdo->prepare("SELECT password_hash FROM password_history WHERE account_id = ? ORDER BY created_at DESC LIMIT 5");
        $stmt_hist->execute([$account['id']]);
        $history = $stmt_hist->fetchAll();
        foreach ($history as $row) {
            if (password_verify($new_pass, $row['password_hash'])) {
                wp_send_json_error('You cannot reuse any of your last 5 passwords.');
            }
        }
        
        // 1. Update WordPress Password
        $wp_user = get_user_by('login', $account['username']);
        if ($wp_user) {
            wp_set_password($new_pass, $wp_user->ID);
        }

        // 2. Use SOAP to set password
        $services = \ACore\Manager\ACoreServices::I();
        $soap = $services->getServerSoap();
        $result = $soap->executeCommand("account set password " . $account['username'] . " " . $new_pass . " " . $new_pass);
        
        if (strpos(strtolower($result), 'error') !== false || strpos(strtolower($result), 'failed') !== false) {
            throw new Exception("SOAP Error: " . $result);
        }

        // 3. Record new password in history
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $insert_hist = $pdo->prepare("INSERT INTO password_history (account_id, password_hash) VALUES (?, ?)");
        $insert_hist->execute([$account['id'], $new_hash]);

        // 4. Clear the token
        $update = $pdo->prepare("UPDATE account SET reset_token = NULL, token_expiry = NULL WHERE id = ?");
        $update->execute([$account['id']]);
        
        acore_record_password_history($account['id'], $new_pass); wp_send_json_success('Password has been successfully updated. You can now log in.');
    } catch (Throwable $e) {
        error_log("ACORE_RESET_EXEC_ERROR: " . $e->getMessage());
        wp_send_json_error('An error occurred while updating your password.');
    }
};
add_action('wp_ajax_acore_execute_password_reset', $execute_reset_handler);
add_action('wp_ajax_nopriv_acore_execute_password_reset', $execute_reset_handler);

/**
 * Custom SMTP Handler for ProtonMail
 * Overrides default wp_mail to use specific SMTP credentials.
 */
add_action('phpmailer_init', function($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host       = 'smtp.protonmail.ch';
    $phpmailer->SMTPAuth   = true;
    $phpmailer->Username    = 'wow@omecron.dev';
    $phpmailer->Password    = 'R3ZHYFRGFJZ1VVCD';
    $phpmailer->SMTPSecure = 'tls';
    $phpmailer->Port       = 587;
    $phpmailer->From       = 'wow@omecron.dev';
    $phpmailer->FromName   = 'Glacial Reach Support';
});