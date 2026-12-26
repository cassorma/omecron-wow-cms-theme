<?php
/**
 * Template Name: Custom Login
 * Redesigned login page for the Glacial Reach WoW Realm.
 */

defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card">
        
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
            <div id="login-msg" class="acore-status-msg" style="margin: 10px auto 0 auto; text-align: center; font-weight: 600; min-height: 24px; font-size: 14px;"></div>

            <div style="text-align: center; margin: 5px auto; padding: 0;">
                <a href="<?php echo home_url('/forgot-password/'); ?>" id="forgot-password-link" style="color: white; opacity: 0.7; font-size: 13px; text-decoration: none;">Forgot Password?</a>
            </div>

            <p class="acore-page-footer-text" style="margin-top: 10px; text-align: center;">
                Don't have an account? <a href="<?php echo home_url('/register'); ?>" class="mfa-back-link">Register here</a>
            </p>
        </form>
        
        
    </div>
</div>

<script>
(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
        const msg = document.getElementById('login-msg');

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

                const data = await response.json();
                if (data.success) {
                    msg.style.color = '#4CAF50';
                    msg.innerText = 'Login successful! Redirecting...';
                    setTimeout(() => { window.location.href = '<?php echo home_url('/my-account/'); ?>'; }, 1000);
                } else {
                    msg.style.color = '#ff4d4d';
                    msg.innerText = data.data || 'Login failed.';
                }
            } catch (e) {
                msg.style.color = '#ff4d4d';
                msg.innerText = 'Connection failed: ' + e.message;
            }
        });
    });
})();

async function openForgotPassword() {
    const email = prompt('Please enter your account email address:');
    if (!email) return;

    const statusMsg = document.getElementById('login-msg');
    if (statusMsg) {
        statusMsg.style.color = 'white';
        statusMsg.textContent = 'Requesting...';
    }

    const formData = new FormData();
    formData.append('action', 'acore_request_password_reset');
    formData.append('email', email);
    formData.append('nonce', '<?php echo wp_create_nonce('acore-tool-nonce'); ?>');

    try {
        const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        if (result.success) {
            alert(result.data);
        } else {
            alert('Error: ' + result.data);
        }
    } catch (err) {
        alert('A network error occurred.');
    }
}
</script>






<style id="nuclear-layout-fix">
    div.acore-center-wrapper { 
        padding: 0px !important; 
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
    }
    div.login-card, div.registration-card, div.acore-auth-card { 
        padding: 20px 20px 20px 20px !important; 
        margin: 0 auto !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .login-form {
        gap: 5px !important;
    }
    .acore-status-msg { 
        margin: 0px auto 0 auto !important; 
        text-align: center !important; 
    }
    .forgot-password-container, .acore-page-footer-text {
        text-align: center !important;
        margin: 0px auto 0 auto !important;
        padding: 0 !important;
        display: block !important;
    }
</style>

<?php get_footer(); ?>