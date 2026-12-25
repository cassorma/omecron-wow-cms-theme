<?php
/**
 * Template Name: Custom Login
 * Redesigned login page for the Omecron Technology WoW Realm.
 */

defined('ABSPATH') || exit;
get_header();
?>

<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card">
        <div class="login-logo-area">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/azerothcore-logo.png" alt="Omecron Technology" class="login-logo">
        </div>
        <h3 class="acore-page-title">Account Login</h3>
        <p class="acore-page-subtitle">Enter your credentials to access your player dashboard.</p>
        
        <form id="acore-login-form" class="login-form">
            <div class="form-group">
                <label>Username or Email</label>
                <input type="text" id="login_username" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="login_password" required>
            </div>
            
            <button type="submit" class="acore-profile-btn">Log In</button>
        </form>
        
        <div id="login-msg" class="acore-status-msg"></div>
        
        <div class="acore-page-footer">
            <a href="<?php echo home_url('/register'); ?>" class="mfa-back-link">Don't have an account? Register here</a>
        </div>
    </div>
</div>

<style>
    .acore-center-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 75vh;
        padding: 20px;
        color: white;
        font-family: 'Segoe UI', Roboto, Arial, sans-serif;
    }
    .login-card {
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(12px);
        padding: 40px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.1);
        max-width: 450px;
        width: 100%;
        text-align: center;
    }
    .login-logo-area {
        margin-bottom: 20px;
    }
    .login-logo {
        max-width: 150px;
        height: auto;
    }
    .acore-page-title {
        margin: 0 0 10px 0;
        font-size: 24px;
        font-weight: 700;
        color: white;
        border-bottom: 2px solid rgba(255,255,255,0.1);
        padding-bottom: 10px;
    }
    .acore-page-subtitle {
        margin-bottom: 30px;
        opacity: 0.8;
        font-size: 15px;
        line-height: 1.4;
    }
    .login-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
        text-align: left;
        max-width: 380px;
        margin: 0 auto 20px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .form-group label {
        opacity: 0.7;
        font-size: 14px;
        margin-left: 5px;
    }
    .form-group input {
        padding: 14px;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.1);
        color: white;
        font-size: 16px;
    }
    .acore-profile-btn {
        background: #ffffff !important;
        color: #003366 !important;
        border: none !important;
        padding: 14px 24px !important;
        border-radius: 8px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        font-size: 16px;
    }
    .acore-profile-btn:hover {
        background: #f0f0f0 !important;
        transform: translateY(-2px);
    }
    .acore-status-msg {
        margin-top: 15px;
        font-weight: 600;
        min-height: 24px;
        font-size: 14px;
    }
    .acore-page-footer {
        margin-top: 30px;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 20px;
    }
    .mfa-back-link {
        color: white;
        opacity: 0.6;
        text-decoration: none;
        font-size: 14px;
        transition: opacity 0.2s ease;
    }
    .mfa-back-link:hover {
        opacity: 1;
    }
</style>

<script>
(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
        const msg = document.getElementById('login-msg');

        console.log('Omecron Login Debug:', { ajaxUrl, nonce });

        document.getElementById('acore-login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('login_username').value;
            const password = document.getElementById('login_password').value;
            
            msg.style.color = 'white';
            msg.innerText = 'Authenticating...';
            
            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'acore_custom_login',
                        username: username,
                        password: password,
                        nonce: nonce,
                    })
                });

                const text = await response.text();
                console.log('Raw Server Response:', text);

                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        msg.style.color = '#4CAF50';
                        msg.innerText = 'Login successful! Redirecting...';
                        setTimeout(() => { window.location.href = '<?php echo home_url('/my-account/'); ?>'; }, 1000);
                    } else {
                        msg.style.color = '#ff4d4d';
                        msg.innerText = data.data || 'Login failed.';
                    }
                } catch (jsonErr) {
                    console.error('JSON Parse Error:', jsonErr);
                    msg.style.color = '#ff4d4d';
                    msg.innerText = 'Server returned an invalid response format.';
                }
            } catch (e) {
                console.error('Fetch Error:', e);
                msg.style.color = '#ff4d4d';
                msg.innerText = 'Connection failed: ' + e.message;
            }
        });
    });
})();
</script>
<?php get_footer(); ?>
