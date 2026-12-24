<?php
/**
 * Template Name: Password Reset
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-profile-container">
    <div class="acore-profile-card" style="max-width: 600px; margin: 60px auto; text-align: center;">
        <h3>Reset Your Password</h3>
        <p style="margin-bottom: 25px; opacity: 0.8;">Enter your account details to receive a password reset link via email.</p>
        
        <form id="acore-reset-form" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="text" id="reset-username" placeholder="Username or Email" style="padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;" required>
            <button type="submit" class="acore-profile-btn" style="width: 100%;">Request Reset Link</button>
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
    const user = document.getElementById('reset-username').value;
    msg.innerText = 'Processing...';
    
    try {
        const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'acore_request_password_reset',
                username: user,
                nonce: '<?php echo wp_create_nonce('acore-tool-nonce'); ?>'
            })
        });
        const data = await response.json();
        msg.style.color = data.success ? '#4CAF50' : '#ff4d4d';
        msg.innerText = data.data;
    } catch (e) {
        msg.innerText = 'Connection failed. Please try again.';
    }
});
</script>
<?php get_footer(); ?>
