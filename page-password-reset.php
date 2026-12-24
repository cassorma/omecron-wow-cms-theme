<?php
/**
 * Template Name: Password Reset
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-profile-container">
    <div class="acore-profile-card" style="max-width: 600px; margin: 60px auto; text-align: center;">
        <h3>Change Account Password</h3>
        <p style="margin-bottom: 25px; opacity: 0.8;">Ensure your account remains secure by updating your password.</p>
        
        <form id="acore-reset-form" style="display: flex; flex-direction: column; gap: 15px; text-align: left;">
            <label style="opacity: 0.7; font-size: 14px;">Current Password</label>
            <input type="password" id="old_pass" style="padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;" required>
            
            <label style="opacity: 0.7; font-size: 14px;">New Password</label>
            <input type="password" id="new_pass" style="padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;" required>
            
            <label style="opacity: 0.7; font-size: 14px;">Confirm New Password</label>
            <input type="password" id="confirm_pass" style="padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;" required>
            
            <button type="submit" class="acore-profile-btn" style="width: 100%; margin-top: 10px;">Update Password</button>
        </form>
        <div id="reset-msg" style="margin-top: 20px; font-weight: 600;"></div>
        <div style="margin-top: 20px;">
            <a href="<?php echo home_url('/my-account/'); ?>" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">&larr; Back to Profile</a>
        </div>
    </div>
</div>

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
