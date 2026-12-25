<?php
/**
 * Template Name: ACore Professional Registration
 */

defined('ABSPATH') || exit;
get_header();
?>
<style>
.acore-center-wrapper { display: flex !important; justify-content: center !important; align-items: center !important; min-height: 70vh !important; width: 100% !important; padding: 40px 0 !important; }
.login-card { background: radial-gradient(circle at center, #004488 0%, #002244 100%) !important; border-radius: 24px !important; padding: 40px !important; max-width: 420px !important; width: 100% !important; margin: 0 auto !important; color: white !important; box-shadow: 0 25px 60px rgba(0,0,0,0.7) !important; text-align: center !important; }
.login-logo { max-width: 200px !important; height: auto !important; display: block !important; margin: 0 auto !important; }
.acore-page-title { color: white !important; font-size: 26px !important; border-bottom: 2px solid rgba(255,255,255,0.1) !important; padding-bottom: 12px !important; }
</style>
?>

<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card">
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

<script>
(function() {
    document.addEventListener('DOMContentLoaded', function() {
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