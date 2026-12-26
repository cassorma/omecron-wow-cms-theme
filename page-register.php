<?php
/**
 * Template Name: ACore Professional Registration
 */

defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card">
        
        <h3 class="acore-page-title">Create Your Account</h3>
        <p class="acore-page-subtitle">Join the Glacial Reach community and start your adventure.</p>
        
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
                <label>Password <span style="font-size: 11px; opacity: 0.6; font-weight: normal;">(Min. 8 characters)</span></label>
                <input type="password" id="reg_password" required placeholder="Enter a secure password">
            </div>

            <button type="submit" class="acore-profile-btn">Create Account</button>
            <div id="reg-msg" class="acore-status-msg" style="margin: 15px auto 0 auto; font-weight: 600; min-height: 24px; font-size: 14px; text-align: center;"></div>

            <p class="acore-page-footer-text">
                Already have an account? <a href="<?php echo esc_url( home_url('/login') ); ?>" class="mfa-back-link">Log in here</a>
            </p>
        </form>
        
        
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
<style id="force-padding-fix-v1">
    div.acore-center-wrapper { 
        padding-top: 20px !important; 
        padding-bottom: 0px !important; 
    }
    div.login-card, div.registration-card, div.acore-auth-card { 
        padding-top: 20px !important; 
        padding-bottom: 0px !important; 
        padding-left: 20px !important; 
        padding-right: 20px !important; 
    }
</style>