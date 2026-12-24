<?php
/**
 * Template Name: MFA Setup
 */
defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-profile-container">
    <div class="acore-profile-card" style="max-width: 600px; margin: 60px auto; text-align: center;">
        <h3>Two-Factor Authentication</h3>
        <p style="margin-bottom: 25px; opacity: 0.8;">Secure your account by linking it to an authenticator app (Google Authenticator, Aegis, etc.).</p>
        
        <div id="mfa-step-1">
            <button id="btn-gen-secret" class="acore-profile-btn" style="width: 100%;">Generate Setup Key</button>
        </div>

        <div id="mfa-step-2" style="display: none; margin-top: 20px;">
            <div style="background: white; padding: 15px; display: inline-block; border-radius: 10px; margin-bottom: 15px;">
                <img id="mfa-qr-code" src="" style="display: block; margin: 0 auto;">
            </div>
            <p style="font-family: monospace; background: rgba(0,0,0,0.3); padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                Secret Key: <span id="mfa-secret-text" style="font-weight: bold; color: #fff;"></span>
            </p>
            <div style="display: flex; flex-direction: column; gap: 10px; text-align: left;">
                <label style="opacity: 0.7; font-size: 14px;">Enter the 6-digit code from your app:</label>
                <input type="text" id="mfa-verify-code" placeholder="000000" maxlength="6" style="padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white; text-align: center; font-size: 20px; letter-spacing: 4px;">
                <button id="btn-verify-mfa" class="acore-profile-btn" style="width: 100%;">Enable 2FA</button>
            </div>
        </div>
        
        <div id="mfa-msg" style="margin-top: 20px; font-weight: 600;"></div>
        <div style="margin-top: 20px;">
            <a href="<?php echo home_url('/my-account/'); ?>" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">&larr; Back to Profile</a>
        </div>
    </div>
</div>

<script>
(function() {
    const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
    const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
    const msg = document.getElementById('mfa-msg');

    document.getElementById('btn-gen-secret').addEventListener('click', async () => {
        msg.innerText = 'Generating...';
        try {
            const response = await fetch(ajaxUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'acore_mfa_gen_secret', nonce: nonce })
            });
            const data = await response.json();
            if (data.success) {
                document.getElementById('mfa-secret-text').innerText = data.data.secret;
                document.getElementById('mfa-qr-code').src = data.data.qr_url;
                document.getElementById('mfa-step-1').style.display = 'none';
                document.getElementById('mfa-step-2').style.display = 'block';
                msg.innerText = '';
            } else {
                msg.style.color = '#ff4d4d';
                msg.innerText = data.data;
            }
        } catch (e) {
            msg.innerText = 'Connection failed.';
        }
    });

    document.getElementById('btn-verify-mfa').addEventListener('click', async () => {
        const code = document.getElementById('mfa-verify-code').value;
        if (!/^\d{6}$/.test(code)) {
            msg.style.color = '#ff4d4d';
            msg.innerText = 'Please enter a valid 6-digit code.';
            return;
        }
        msg.innerText = 'Verifying...';
        try {
            const response = await fetch(ajaxUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'acore_mfa_verify_enable', code: code, nonce: nonce })
            });
            const data = await response.json();
            msg.style.color = data.success ? '#4CAF50' : '#ff4d4d';
            msg.innerText = data.data;
            if (data.success) {
                setTimeout(() => { window.location.href = '<?php echo home_url('/my-account/'); ?>'; }, 2000);
            }
        } catch (e) {
            msg.innerText = 'Connection failed.';
        }
    });
})();
</script>
<?php get_footer(); ?>
