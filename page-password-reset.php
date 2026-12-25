<?php
/**
 * Template Name: Password Reset
 */

defined('ABSPATH') || exit;
get_header();
?>

<div class="acore-center-wrapper">
    <div class="acore-profile-card pw-card">
        <h3 class="acore-page-title">Change Account Password</h3>
        <p class="acore-page-subtitle">Ensure your account remains secure by updating your password.</p>
        
        <form id="acore-reset-form" class="pw-form">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" id="old_pass" required>
            </div>
            
            <div class="form-group">
                <label>New Password</label>
                <input type="password" id="new_pass" required>
            </div>
            
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" id="confirm_pass" required>
            </div>
            
            <button type="submit" class="acore-profile-btn">Update Password</button>
        </form>
        <div id="reset-msg" class="acore-status-msg"></div>
        
        <div class="acore-page-footer">
            <a href="<?php echo home_url('/my-account/'); ?>" class="mfa-back-link">&larr; Back to Profile</a>
        </div>
    </div>
</div>

<style>
    .acore-center-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 60vh;
        padding: 10px;
        color: white;
        font-family: 'Segoe UI', Roboto, Arial, sans-serif;
    }
    .pw-card {
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(12px);
        padding: 20px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.1);
        max-width: 450px;
        width: 100%;
        text-align: center;
    }
    .acore-page-title {
        margin: 0 0 10px 0;
        font-size: 22px;
        font-weight: 700;
        color: white;
        border-bottom: 2px solid rgba(255,255,255,0.1);
        padding-bottom: 8px;
    }
    .acore-page-subtitle {
        margin-bottom: 20px;
        opacity: 0.8;
        font-size: 14px;
        line-height: 1.4;
    }
    .acore-profile-btn {
        background: #ffffff !important;
        color: #003366 !important;
        border: none !important;
        padding: 10px 20px !important;
        border-radius: 8px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        font-size: 14px;
    }
    .acore-profile-btn:hover {
        background: #f0f0f0 !important;
        transform: translateY(-2px);
    }
    .pw-form {
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-align: left;
        max-width: 350px;
        margin: 0 auto 15px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }
    .form-group label {
        opacity: 0.7;
        font-size: 12px;
        margin-left: 5px;
    }
    .form-group input {
        padding: 10px;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.1);
        color: white;
        font-size: 14px;
    }
    .acore-status-msg {
        margin-top: 10px;
        font-weight: 600;
        min-height: 20px;
        font-size: 13px;
    }
    .acore-page-footer {
        margin-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 12px;
    }
    .mfa-back-link {
        color: white;
        opacity: 0.6;
        text-decoration: none;
        font-size: 12px;
        transition: opacity 0.2s ease;
    }
    .mfa-back-link:hover {
        opacity: 1;
    }
</style>

<script>
document.getElementById('acore-reset-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = document.getElementById('reset-msg');
    const oldPass = document.getElementById('old_pass').value;
    const newPass = document.getElementById('new_pass').value;
    const confirmPass = document.getElementById('confirm_pass').value;
    
    if (newPass !== confirmPass) {
        msg.style.color = '#ff4d4d';
        msg.innerText = 'New passwords do not match.';
        return;
    }

    msg.style.color = 'white';
    msg.innerText = 'Updating...';
    try {
        const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'acore_change_password_custom',
                old_pass: oldPass,
                new_pass: newPass,
                nonce: '<?php echo wp_create_nonce('acore-tool-nonce'); ?>'
            })
        });
        const data = await response.json();
        msg.style.color = data.success ? '#4CAF50' : '#ff4d4d';
        msg.innerText = data.data;
        if (data.success) document.getElementById('acore-reset-form').reset();
    } catch (e) {
        msg.innerText = 'Connection failed. Please try again.';
    }
});
</script>
<?php get_footer(); ?>
