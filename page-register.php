<?php
/**
 * Template Name: ACore Professional Registration
 */

defined('ABSPATH') || exit;
get_header();
?>

<div class="acore-center-wrapper">
    <div class="acore-profile-card registration-card">
        <div class="login-logo-area">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/azerothcore-logo.png" alt="Omecron Technology" class="login-logo">
        </div>
        <h3 class="acore-page-title">Create Your Account</h3>
        <p class="acore-page-subtitle">Join the Omecron Technology community and start your adventure.</p>
        
        <form id="acore-register-form" class="login-form">
            <div class="form-group">
                <label>Username</label>
                <input type="text" id="reg_username" required placeholder="Choose a username">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="reg_email" required placeholder="email@example.com">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="reg_password" required placeholder="Enter a secure password">
            </div>

            <button type="submit" class="acore-profile-btn">Create Account</button>

            <p class="acore-page-footer-text">
                Already have an account? <a href="<?php echo esc_url( home_url('/login') ); ?>" class="mfa-back-link">Log in here</a>
            </p>
        </form>
        
        <div id="reg-msg" class="acore-status-msg" style="margin-top: 15px; font-weight: 600; min-height: 24px; font-size: 14px; text-align: center;"></div>
    </div>
</div>

<style>
    .acore-center-wrapper { display: flex; justify-content: center; align-items: center; min-height: 75vh; padding: 20px; color: white; font-family: 'Segoe UI', Roboto, Arial, sans-serif; }
    .registration-card { background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(12px); padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); max-width: 450px; width: 100%; text-align: center; }
    .login-logo-area { margin-bottom: 20px; }
    .login-logo { max-width: 150px; height: auto; }
    .acore-page-title { margin: 0 0 10px 0; font-size: 24px; font-weight: 700; color: white; border-bottom: 2px solid rgba(255,255,255,0.1); padding-bottom: 10px; }
    .acore-page-subtitle { margin-bottom: 30px; opacity: 0.8; font-size: 15px; line-height: 1.4; }
    .login-form { display: flex; flex-direction: column; gap: 20px; text-align: left; max-width: 380px; margin: 0 auto 20px; }
    .form-group { display: flex; flex-direction: column; gap: 8px; }
    .form-group label { opacity: 0.7; font-size: 14px; margin-left: 5px; }
    .form-group input { padding: 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white; font-size: 16px; }
    .acore-profile-btn { background: #ffffff !important; color: #003366 !important; border: none !important; padding: 14px 24px !important; border-radius: 8px !important; font-weight: 700 !important; text-transform: uppercase !important; cursor: pointer !important; transition: all 0.2s ease !important; display: flex; align-items: center; justify-content: center; width: 100%; font-size: 16px; }
    .acore-profile-btn:hover { background: #f0f0f0 !important; transform: translateY(-2px); }
    .acore-page-footer-text { margin-top: 30px; text-align: center; font-size: 14px; opacity: 0.6; }
    .mfa-back-link { color: white; opacity: 1; text-decoration: none; font-size: 14px; font-weight: 600; transition: opacity 0.2s ease; }
    .mfa-back-link:hover { opacity: 0.7; }
</style>

<script>
(function() {
    document,addEventListener('DOMContentLoaded', function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
        const msg = document.getElementById('reg-msg');

        document.getElementById('acore-register-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('reg_username').value;
            const email = document.getElementById('reg_email').value;
            const password = document.getElementById('reg_password').value;
            
            msg.style.color = 'white';
            msg.innerText = 'Creating account...';
            
            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'acore_custom_register',
                        username: username,
                        email: email,
                        password: password,
                        nonce: nonce,
                    })
                });
                const data = await response.json();
                if (data.success) {
                    msg.style.color = '#4CAF50';
                    msg.innerText = 'Account created successfully! Please log in.';
                } else {
                    msg.style.color = '#ff4d4d';
                    msg.innerText = data.data || 'Registration failed.';
                }
            } catch (e) {
                msg.style.color = '#ff4d4d';
                msg.innerText = 'Connection failed.';
            }
        });
    });
})();
</script>
<?php
get_footer();
?>
