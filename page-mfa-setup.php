<?php
/**
 * Template Name: MFA Setup
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-profile-container">
    <div class="acore-profile-card" style="max-width: 600px; margin: 60px auto; text-align: center;">
        <h3>Multi-Factor Authentication</h3>
        <p style="margin-bottom: 25px; opacity: 0.8;">Enhance your account security by enabling MFA. A setup guide will be sent to your registered email.</p>
        
        <form id="acore-mfa-form" style="display: flex; flex-direction: column; gap: 15px;">
            <button type="submit" class="acore-profile-btn" style="width: 100%;">Initiate MFA Setup</button>
        </form>
        <div id="mfa-msg" style="margin-top: 20px; font-weight: 600;"></div>
        <div style="margin-top: 20px;">
            <a href="<?php echo home_url('/my-account/'); ?>" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">&larr; Back to Profile</a>
        </div>
    </div>
</div>

<script>
document.getElementById('acore-mfa-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = document.getElementById('mfa-msg');
    msg.innerText = 'Processing...';
    
    try {
        const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'acore_request_mfa_setup',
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
