<?php
/**
 * Template Name: Forgot Password
 * Custom page for requesting a password reset link.
 */

defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card">
        
        <h3 class="acore-page-title">Reset Password</h3>
        <p class="acore-page-subtitle">Enter your email address to receive a password reset link.</p>
        
        <form id="forgot-password-form" class="login-form">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="forgot_email" required placeholder="email@example.com">
            </div>
            
            <button type="submit" class="acore-profile-btn">Send Reset Link</button>
            <div id="forgot-msg" class="acore-status-msg" style="margin: 15px auto 0 auto; font-weight: 600; min-height: 24px; font-size: 14px; text-align: center;"></div>
        </form>
        
        <div style="text-align: center; margin: 15px auto 0 auto;">
            <a href="<?php echo home_url('/login'); ?>" style="color: white; opacity: 0.7; font-size: 13px; text-decoration: none;">Back to Login</a>
        </div>
    </div>
</div>

<script>
(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
        const msg = document.getElementById('forgot-msg');

        document.getElementById('forgot-password-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('forgot_email').value;
            
            msg.style.color = 'white';
            msg.innerText = 'Processing...';
            
            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'acore_request_password_reset',
                        email: email,
                        nonce: nonce,
                    })
                });

                const data = await response.json();
                if (data.success) {
                    msg.style.color = '#4CAF50';
                    msg.innerText = data.data;
                } else {
                    msg.style.color = '#ff4d4d';
                    msg.innerText = data.data || 'An error occurred.';
                }
            } catch (e) {
                msg.style.color = '#ff4d4d';
                msg.innerText = 'Connection failed: ' + e.message;
            }
        });
    });
})();
</script>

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
<?php get_footer(); ?>