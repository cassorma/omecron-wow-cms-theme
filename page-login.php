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
            </div><div style="text-align: right; margin-bottom: 20px;"><a href="#" id="forgot-password-link" style="color: white; opacity: 0.7; font-size: 13px; text-decoration: none;" onclick="openForgotPassword();">Forgot Password?</a></div>
            
            <button type="submit" class="acore-profile-btn">Log In</button>

            <p class="acore-page-footer-text">
                Don't have an account? <a href="<?php echo home_url('/register'); ?>" class="mfa-back-link">Register here</a>
            </p>
        </form>
        
        <div id="login-msg" class="acore-status-msg" style="margin-top: 15px; font-weight: 600; min-height: 24px; font-size: 14px; text-align: center;"></div>
    </div>
</div>



<script>
(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
        const msg = document.getElementById('login-msg');

        console.log('Glacial Reach Login Debug:', { ajaxUrl, nonce });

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

<script>
async function openForgotPassword() {
    const email = prompt('Please enter your account email address:');
    if (!email) return;

    const statusMsg = document.getElementById('reset-status-msg');
    if (statusMsg) statusMsg.textContent = 'Requesting...';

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
</script>
<?php get_footer(); ?>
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