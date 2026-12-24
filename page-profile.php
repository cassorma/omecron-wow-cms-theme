<?php
/**
 * Template Name: Player Profile Dashboard
 * This is a custom redesigned profile page for the Omecron Technology WoW Realm.
 */

defined('ABSPATH') || exit;

if (!is_user_logged_in()) {
    wp_redirect(home_url('/register'));
    exit;
}

get_header();
 = wp_get_current_user();
?>

<div class="acore-profile-container">
    <div class="acore-profile-header">
        <div class="acore-profile-avatar">
            <?php echo get_avatar(->ID, 128); ?>
        </div>
        <div class="acore-profile-info">
            <h1>Welcome, <?php echo esc_html(->display_name); ?></h1>
            <p class="acore-profile-subtitle">Player Account: <strong><?php echo esc_html(->user_login); ?></strong></p>
        </div>
    </div>

    <div class="acore-profile-grid">
        <!-- Account Status Card -->
        <div class="acore-profile-card">
            <h3>Account Status</h3>
            <div class="acore-profile-stat">
                <span class="stat-label">Realm:</span>
                <span class="stat-value">Omecron WotLK</span>
            </div>
            <div class="acore-profile-stat">
                <span class="stat-label">Membership:</span>
                <span class="stat-value">Standard Player</span>
            </div>
            <?php if (function_exists('acore_theme_points_balance')) : ?>
            <div class="acore-profile-stat">
                <span class="stat-label">Account Balance:</span>
                <span class="stat-value">
                    <?php echo esc_html(acore_theme_points_format(acore_theme_points_balance())); ?>
                </span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Game Tools Card -->
        <div class="acore-profile-card">
            <h3>Character Tools</h3>
            <p class="acore-profile-tool-desc">Quick actions for your in-game characters.</p>
            <div class="acore-profile-actions">
                <button id="btn-unstick" class="acore-profile-btn">
                    <span class="btn-icon">❄️</span> Get Unstuck
                </button>
            </div>
            <div id="unstick-response" class="acore-profile-response"></div>
        </div>

        <!-- Quick Links Card -->
        <div class="acore-profile-card">
            <h3>Quick Links</h3>
            <ul class="acore-profile-links">
                <li><a href="<?php echo esc_url(home_url('/store')); ?>">Visit Store</a></li>
                <li><a href="<?php echo esc_url(home_url('/register')); ?>">Account Settings</a></li>
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Return Home</a></li>
            </ul>
        </div>
    </div>
</div>

<style>
    .acore-profile-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        color: white;
        font-family: 'Segoe UI', Roboto, Arial, sans-serif;
    }
    .acore-profile-header {
        display: flex;
        align-items: center;
        gap: 30px;
        margin-bottom: 40px;
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(12px);
        padding: 30px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .acore-profile-avatar img {
        border-radius: 50%;
        border: 4px solid #ffffff;
        box-shadow: 0 0 20px rgba(0,0,0,0.5);
    }
    .acore-profile-info h1 {
        margin: 0;
        font-size: 32px;
        font-weight: 800;
        color: white;
    }
    .acore-profile-subtitle {
        margin: 5px 0 0 0;
        font-size: 18px;
        opacity: 0.8;
    }
    .acore-profile-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
    }
    .acore-profile-card {
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(12px);
        padding: 25px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.1);
        transition: transform 0.2s ease;
    }
    .acore-profile-card:hover {
        transform: translateY(-5px);
        border-color: rgba(255,255,255,0.2);
    }
    .acore-profile-card h3 {
        margin: 0 0 20px 0;
        font-size: 22px;
        font-weight: 700;
        color: white;
        border-bottom: 2px solid rgba(255,255,255,0.1);
        padding-bottom: 10px;
    }
    .acore-profile-stat {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 16px;
    }
    .stat-label { opacity: 0.7; }
    .stat-value { font-weight: 600; }
    .acore-profile-tool-desc {
        font-size: 14px;
        opacity: 0.6;
        margin-bottom: 20px;
    }
    .acore-profile-btn {
        background: #ffffff !important;
        color: #003366 !important;
        border: none !important;
        padding: 12px 24px !important;
        border-radius: 8px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        justify-content: center;
    }
    .acore-profile-btn:hover {
        background: #f0f0f0 !important;
        transform: scale(1.02);
    }
    .acore-profile-response {
        margin-top: 15px;
        font-size: 14px;
        text-align: center;
        min-height: 20px;
    }
    .acore-profile-links {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .acore-profile-links li {
        margin-bottom: 10px !important;
    }
    .acore-profile-links a {
        color: rgba(255,255,255,0.8) !important;
        text-decoration: none !important;
        font-weight: 600 !important;
        display: block !important;
        padding: 10px;
        background: rgba(255,255,255,0.05);
        border-radius: 8px;
        transition: all 0.2s ease !important;
    }
    .acore-profile-links a:hover {
        background: rgba(255,255,255,0.15) !important;
        padding-left: 15px !important;
        color: white !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btn-unstick');
    const resp = document.getElementById('unstick-response');
    
    if (!btn) return;

    btn.addEventListener('click', async function() {
        if (!confirm('Are you sure you want to unstick your character? This will move your character to a safe location.')) {
            return;
        }
        
        btn.disabled = true;
        btn.innerText = 'Processing...';
        resp.innerText = 'Contacting WorldServer...';
        resp.style.color = 'white';

        try {
            const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'acore_unstick_character',
                    nonce: '<?php echo wp_create_nonce(\'acore-unstick-nonce\'); ?>'
                })
            });
            const data = await response.json();
            
            if (data.success) {
                resp.innerText = data.data;
                resp.style.color = '#4caf50';
            } else {
                resp.innerText = data.data || 'An error occurred.';
                resp.style.color = '#ff5252';
            }
        } catch (e) {
            resp.innerText = 'Server connection failed.';
            resp.style.color = '#ff5252';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span class="btn-icon">❄️</span> Get Unstuck';
        }
    });
});
</script>

<?php get_footer(); ?>
