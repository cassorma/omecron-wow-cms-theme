<?php
/**
 * Template Name: MFA Setup
 */

defined('ABSPATH') || exit;
get_header();
?>

<div class="acore-center-wrapper">
    <div class="acore-profile-card mfa-card">
        <h3 class="acore-page-title">Two-Factor Authentication</h3>
        <p class="acore-page-subtitle">
            Secure your account by linking it to an authenticator app <br>
            <span class="acore-sub-hint">(Google Authenticator, Aegis, Authy, etc.)</span>
        </p>
        
        <div id="mfa-step-1">
            <button id="btn-gen-secret" class="acore-profile-btn">Generate Setup Key</button>
        </div>

        <div id="mfa-step-2" style="display: none;">
            <div class="mfa-qr-wrapper">
                <img id="mfa-qr-code" src="" alt="QR Code">
            </div>
            
            <div class="mfa-secret-container">
                <span class="mfa-secret-label">Your Secret Key:</span>
                <span id="mfa-secret-text"></span>
            </div>

            <div class="mfa-verify-box">
                <label>Enter the 6-digit code from your app:</label>
                <input type="text" id="mfa-verify-code" placeholder="000000" maxlength="6">
                <button id="btn-verify-mfa" class="acore-profile-btn">Enable 2FA</button>
            </div>
        </div>
        
        <div id="mfa-msg" class="acore-status-msg"></div>
        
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
    .mfa-card {
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(12px);
        padding: 20px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.1);
        max-width: 500px;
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
    .acore-sub-hint {
        font-size: 12px;
        opacity: 0.6;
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
    .mfa-qr-wrapper {
        background: white;
        padding: 10px;
        display: inline-block;
        border-radius: 12px;
        margin-bottom: 15px;
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }
    .mfa-qr-wrapper img {
        display: block;
        margin: 0 auto;
        max-width: 140px;
    }
    .mfa-secret-container {
        background: rgba(0,0,0,0.3);
        padding: 10px;
        border-radius: 10px;
        margin-bottom: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .mfa-secret-label {
        font-size: 12px;
        opacity: 0.7;
    }
    #mfa-secret-text {
        font-family: 'Courier New', monospace;
        font-weight: bold;
        color: #fff;
    }
    .mfa-verify-box {
        display: flex;
        flex-direction: column;
        gap: 8px;
        text-align: left;
        max-width: 350px;
        margin: 0 auto 15px;
    }
    .mfa-verify-box label {
        opacity: 0.7;
        font-size: 12px;
        margin-left: 5px;
    }
    .mfa-verify-box input {
        padding: 10px;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.1);
        color: white;
        text-align: center;
        font-size: 18px;
        letter-spacing: 5px;
        font-weight: bold;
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
(function() {
    const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
    const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
    const msg = document.getElementById('mfa-msg');

    document.getElementById('btn-gen-secret').addEventListener('click', async () => {
        msg.style.color = 'white';
        msg.innerText = 'Generating key...';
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
            msg.style.color = '#ff4d4d';
            msg.innerText = 'Connection failed.';
        }
    });

    document.getElementById('btn-verify-mfa').addEventListener('click', async () => {
        const code = document.getElementById('mfa-verify-code').value;
        if (!/^\\d{6}$/.test(code)) {
            msg.style.color = '#ff4d4d';
            msg.innerText = 'Please enter a valid 6-digit code.';
            return;
        }
        msg.style.color = 'white';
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
            msg.style.color = '#ff4d4d';
            msg.innerText = 'Connection failed.';
        }
    });
})();
</script>
<?php get_footer(); ?>
