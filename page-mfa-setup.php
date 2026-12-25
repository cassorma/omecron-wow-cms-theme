<?php
/**
 * Template Name: Two-Factor Authentication
 */

defined('ABSPATH') || exit;
get_header();
?>
<style>
.acore-center-wrapper { display: flex !important; justify-content: center !important; align-items: center !important; min-height: 70vh !important; width: 100% !important; padding: 40px 0 !important; }
.login-card { background: radial-gradient(circle at center, #004488 0%, #002244 100%) !important; border-radius: 24px !important; padding: 40px !important; max-width: 420px !important; width: 100% !important; margin: 0 auto !important; color: white !important; box-shadow: 0 25px 60px rgba(0,0,0,0.7) !important; text-align: center !important; }
.login-logo { max-width: 200px !important; height: auto !important; display: block !important; margin: 0 auto !important; }
.acore-page-title { color: white !important; font-size: 26px !important; border-bottom: 2px solid rgba(255,255,255,0.1) !important; padding-bottom: 12px !important; }
</style>

<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card">
        <div class="login-logo-area">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/azerothcore-logo.png" alt="Omecron Technology" class="login-logo">
        </div>
        <h3 class="acore-page-title">Two-Factor Authentication</h3>
        <p class="acore-page-subtitle">Secure your account by linking it to an authenticator app.</p>
        
                <div id="mfa-step-1" class="mfa-step-container">
            <button id="btn-gen-secret" class="acore-profile-btn">Generate Setup Key</button>
        </div>
        <div id="mfa-step-2" style="display: none;" class="mfa-step-container">
            <div class="mfa-qr-wrapper" style="background: white; padding: 10px; display: inline-block; border-radius: 12px; margin-bottom: 15px; box-shadow: 0 0 20px rgba(0,0,0,0.3); text-align: center;">
                <img id="mfa-qr-code" src="" alt="QR Code" style="display: block; margin: 0 auto; max-width: 140px;">
            </div>
            <div class="mfa-secret-container" style="background: rgba(0,0,0,0.3); padding: 10px; border-radius: 10px; margin-bottom: 15px; display: flex; justify-content: center; align-items: center; gap: 10px; border: 1px solid rgba(255,255,255,0.1);">
                <span class="mfa-secret-label" style="font-size: 12px; opacity: 0.7;">Your Secret Key:</span>
                <span id="mfa-secret-text" style="font-family: 'Courier New', monospace; font-weight: bold; color: #fff;"></span>
            </div>
            <div class="form-group">
                <label>Enter the 6-digit code from your app:</label>
                <input type="text" id="mfa-verify-code" placeholder="000000" maxlength="6" style="text-align: center; font-size: 18px; letter-spacing: 5px; font-weight: bold;">
                <button id="btn-verify-mfa" class="acore-profile-btn" style="margin-top: 15px;">Enable 2FA</button>
            </div>
        </div>
        <p class="acore-page-footer-text">
            <a href="<?php echo esc_url( home_url('/my-account/') ); ?>" class="mfa-back-link">&larr; Back to Profile</a>
        </p>
        <div id="status-msg" class="acore-status-msg" style="margin-top: 15px; font-weight: 600; min-height: 24px; font-size: 14px; text-align: center;"></div>
<script>
        (function() {
            const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
            const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
            const msg = document.getElementById('status-msg');
            document.getElementById('btn-gen-secret').addEventListener('click', async () => {
                msg.style.color = 'white'; msg.innerText = 'Generating key...';
                try {
                    const response = await fetch(ajaxUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: new URLSearchParams({ action: 'acore_mfa_gen_secret', nonce: nonce }) });
                    const data = await response.json();
                    if (data.success) {
                        document.getElementById('mfa-secret-text').innerText = data.data.secret;
                        document.getElementById('mfa-qr-code').src = data.data.qr_url;
                        document.getElementById('mfa-step-1').style.display = 'none';
                        document.getElementById('mfa-step-2').style.display = 'block';
                        msg.innerText = '';
                    } else { msg.style.color = '#ff4d4d'; msg.innerText = data.data; }
                } catch (e) { msg.style.color = '#ff4d4d'; msg.innerText = 'Connection failed.'; }
            });
            document.getElementById('btn-verify-mfa').addEventListener('click', async () => {
                const code = document.getElementById('mfa-verify-code').value;
                if (!/^\d{{6}}$/.test(code)) { msg.style.color = '#ff4d4d'; msg.innerText = 'Please enter a valid 6-digit code.'; return; }
                msg.style.color = 'white'; msg.innerText = 'Verifying...';
                try {
                    const response = await fetch(ajaxUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: new URLSearchParams({ action: 'acore_mfa_verify_enable', code: code, nonce: nonce }) });
                    const data = await response.json();
                    msg.style.color = data.success ? '#4CAF50' : '#ff4d4d';
                    msg.innerText = data.data;
                    if (data.success) { setTimeout(() => { window.location.href = '<?php echo home_url('/my-account/'); ?>'; }, 2000); }
                } catch (e) { msg.style.color = '#ff4d4d'; msg.innerText = 'Connection failed.'; }
            });
        })();
        </script>
        
        
    </div>
</div>

<?php
get_footer();
?>