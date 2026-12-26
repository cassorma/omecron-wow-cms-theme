<?php
/**
 * Template Name: Reset Password Token
 */
get_header();
?>
<div class="acore-center-wrapper">
    <div class="login-card">
        <div class="login-logo-area">
            <img src="<?php echo ACORE_THEME_URI; ?>/assets/images/azerothcore-logo.png" class="login-logo" alt="Logo">
        </div>
        <h1 class="acore-page-title">Set New Password</h1>
        <p class="acore-page-subtitle">Please enter your new password below.</p>
        
        <form id="reset-password-token-form" class="login-form">
            <input type="hidden" name="token" value="<?php echo esc_attr($_GET['token'] ?? ''); ?>">
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="acore-profile-btn">Update Password</button>
        </form>
        <div id="reset-status-msg" class="acore-status-msg"></div>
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
<?php get_footer(); ?>
