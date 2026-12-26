<?php
/**
 * Template Name: Change Account Password
 */

defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card">
        
        <h3 class="acore-page-title">Change Account Password</h3>
        <p class="acore-page-subtitle">Ensure your account remains secure by updating your password.</p>
        
                <form id="acore-reset-form" class="login-form">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" id="old_pass" required placeholder="Current password">
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" id="new_pass" required placeholder="Enter new password">
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" id="confirm_pass" required placeholder="Confirm new password">
            </div>
            <button type="submit" class="acore-profile-btn">Update Password</button>
            <p class="acore-page-footer-text">
                <a href="<?php echo esc_url( home_url('/my-account/') ); ?>" class="mfa-back-link">&larr; Back to Profile</a>
            </p>
        </form>
        <script>
        document.getElementById('acore-reset-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const msg = document.getElementById('status-msg');
            const oldPass = document.getElementById('old_pass').value;
            const newPass = document.getElementById('new_pass').value;
            const confirmPass = document.getElementById('confirm_pass').value;
            if (newPass !== confirmPass) { msg.style.color = '#ff4d4d'; msg.innerText = 'New passwords do not match.'; return; }
            msg.style.color = 'white'; msg.innerText = 'Updating...';
            try {
                const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({ action: 'acore_change_password_custom', old_pass: oldPass, new_pass: newPass, nonce: '<?php echo wp_create_nonce('acore-tool-nonce'); ?>' })
                });
                const data = await response.json();
                msg.style.color = data.success ? '#4CAF50' : '#ff4d4d';
                msg.innerText = data.data;
                if (data.success) document.getElementById('acore-reset-form').reset();
            } catch (e) { msg.innerText = 'Connection failed.'; }
        });
        </script>
        
        <div id="status-msg" class="acore-status-msg" style="margin-top: 15px; font-weight: 600; min-height: 24px; font-size: 14px; text-align: center;"></div>
    </div>
</div>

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
