<?php
/**
 * Template Name: Reset Password Token
 */
get_header();
?>
<div class="acore-center-wrapper">
    <div class="login-card">
        <h1 class="acore-page-title">Set New Password</h1>
        <p class="acore-page-subtitle">Please enter your new password below.</p>
        
        <form id="reset-password-token-form" class="login-form">
            <input type="hidden" name="token" value="<?php echo esc_attr($_GET['token'] ?? ''); ?>">
            <div class="form-group">
                <label>New Password <span style="font-size: 11px; opacity: 0.6; font-weight: normal;">(Min. 8 characters)</span></label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="acore-profile-btn">Update Password</button>
            <div id="reset-status-msg" class="acore-status-msg" style="margin: 15px auto 0 auto; font-weight: 600; min-height: 24px; font-size: 14px; text-align: center;"></div>
        </form>
        
    </div>
</div>

<script>
document.getElementById('reset-password-token-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const statusMsg = document.getElementById('reset-status-msg');
    const formData = new FormData(form);
    formData.append('action', 'acore_execute_password_reset');
    formData.append('nonce', '<?php echo wp_create_nonce('acore-tool-nonce'); ?>');

    statusMsg.textContent = 'Updating...';
    
    try {
        const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        if (result.success) {
            statusMsg.style.color = '#4CAF50';
            statusMsg.textContent = result.data;
            form.style.display = 'none';
        } else {
            statusMsg.style.color = '#f44336';
            statusMsg.textContent = result.data;
        }
    } catch (err) {
        statusMsg.style.color = '#f44336';
        statusMsg.textContent = 'A network error occurred.';
    }
});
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