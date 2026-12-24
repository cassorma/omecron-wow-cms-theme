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
$user = wp_get_current_user();
?>

<div class="acore-profile-container">
    <div class="acore-profile-header">
        <div class="acore-profile-avatar">
            <?php echo get_avatar($user->ID, 128); ?>
        </div>
        <div class="acore-profile-info">
            <h1>Welcome, <?php echo esc_html($user->display_name); ?></h1>
            <p class="acore-profile-subtitle">Player Account: <strong><?php echo esc_html($user->user_login); ?></strong></p>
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

        <!-- Character Management Card -->
        <div class="acore-profile-card acore-profile-card-wide">
            <h3>My Characters</h3>
            <div class="acore-char-list-container">
                <table class="acore-char-table">
                    <thead>
                        <tr>
                            <th>Character</th>
                            <th>Level</th>
                            <th>Class</th>
                            <th>Tools</th>
                        </tr>
                    </thead>
                    <tbody id="acore-char-list">
                        <tr><td colspan="4" style="text-align:center">Loading characters...</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="acore-char-footer">
                <button id="btn-order-chars" class="acore-profile-btn-small">Save Display Order</button>
            </div>
        </div>

        <!-- Security Card -->
        <div class="acore-profile-card">
            <h3>Security & Logs</h3>
            <div class="acore-profile-actions">
                <button id="btn-reset-pass" class="acore-profile-btn">Reset Password</button>
                <button id="btn-setup-mfa" class="acore-profile-btn">Setup MFA</button>
            </div>
            <div class="acore-conn-logs">
                <h4>Recent Connections</h4>
                <ul id="acore-conn-list">
                    <li>Loading logs...</li>
                </ul>
            </div>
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
    .acore-profile-card.acore-profile-card-wide {
        grid-column: span 2;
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
    .acore-char-list-container {
        overflow-x: auto;
    }
    .acore-char-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .acore-char-table th, .acore-char-table td {
        text-align: left;
        padding: 12px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .acore-char-table th {
        font-size: 14px;
        text-transform: uppercase;
        opacity: 0.6;
    }
    .char-cell-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .char-icon {
        width: 24px;
        height: 24px;
        border-radius: 4px;
    }
    .char-actions {
        display: flex;
        gap: 8px;
    }
    .acore-tool-btn {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        color: white;
        cursor: pointer;
        padding: 5px;
        border-radius: 4px;
        transition: all 0.2s;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .acore-tool-btn:hover {
        background: rgba(255,255,255,0.2);
        transform: scale(1.1);
    }
    .acore-char-footer {
        display: flex;
        justify-content: flex-end;
    }
    .acore-profile-btn-small {
        background: rgba(255,255,255,0.2) !important;
        color: white !important;
        border: 1px solid rgba(255,255,255,0.3) !important;
        padding: 6px 12px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
    }
    .acore-profile-btn-small:hover {
        background: rgba(255,255,255,0.3) !important;
    }
    .acore-profile-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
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
        justify-content: center;
        gap: 10px;
    }
    .acore-profile-btn:hover {
        background: #f0f0f0 !important;
        transform: translateY(-1px);
    }
    .acore-conn-logs {
        margin-top: 20px;
        background: rgba(0,0,0,0.2);
        padding: 15px;
        border-radius: 10px;
    }
    .acore-conn-logs h4 {
        margin: 0 0 10px 0;
        font-size: 16px;
        opacity: 0.8;
    }
    #acore-conn-list {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
        font-size: 13px;
    }
    #acore-conn-list li {
        padding: 8px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        display: flex;
        justify-content: space-between;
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
(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        
        async function apiCall(action, extraParams = {}) {
            try {
                const params = new URLSearchParams({
                    action: action,
                    nonce: '<?php echo wp_create_nonce('acore-tool-nonce'); ?>',
                    ...extraParams
                });
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: params
                });
                return await response.json();
            } catch (e) {
                console.error('API Error:', e);
                return { success: false, data: 'Connection failed' };
            }
        }
        
        // 1. Load Characters
        async function loadCharacters() {
            const list = document.getElementById('acore-char-list');
            try {
                const data = await apiCall('acore_get_characters', { nonce: '<?php echo wp_create_nonce('acore-char-nonce'); ?>' });
                if (data.success && data.data.length > 0) {
                    list.innerHTML = data.data.map(char => `
                        <tr>
                            <td><div class="char-cell-info"><img src="${char.icon}" class="char-icon"> ${char.name}</div></td>
                            <td>${char.level}</td>
                            <td><div class="char-cell-info"><img src="${char.class_icon}" class="char-icon"> ${char.class}</div></td>
                            <td>
                                <div class="char-actions">
                                    <button class="acore-tool-btn" title="Unstuck" onclick="handleTool('unstick', ${char.id})">❄️</button>
                                    <button class="acore-tool-btn" title="Return Mail" onclick="handleTool('mail', ${char.id})">✉️</button>
                                    <button class="acore-tool-btn" title="Hearthstone" onclick="handleTool('hearth', ${char.id})">🏠</button>
                                </div>
                            </td>
                        </tr>`, ).join('');
                } else {
                    list.innerHTML = '<tr><td colspan="4" style="text-align:center">No characters found.</td></tr>';
                }
            } catch (e) {
                list.innerHTML = '<tr><td colspan="4" style="text-align:center">Error loading characters.</td></tr>';
            }
        }
        loadCharacters();
        
        // 2. Load Connections
        async function loadConnections() {
            const list = document.getElementById('acore-conn-list');
            try {
                const data = await apiCall('acore_get_connections', { nonce: '<?php echo wp_create_nonce('acore-conn-nonce'); ?>' });
                if (data.success && data.data.length > 0) {
                    list.innerHTML = data.data.map(conn => `<li><span>${conn.ip}</span><span>${conn.date}</span></li>`).join('');
                } else {
                    list.innerHTML = '<li>No recent connections found.</li>';
                }
            } catch (e) {
                list.innerHTML = '<li>Error loading logs.</li>';
            }
        }
        loadConnections();
        
        // 3. Security Buttons
        document.getElementById('btn-reset-pass').addEventListener('click', async () => {
            const res = await apiCall('acore_reset_password');
            alert(res.success ? res.data : 'Error: ' + res.data);
        });
        
        document.getElementById('btn-setup-mfa').addEventListener('click', async () => {
            const res = await apiCall('acore_setup_mfa');
            alert(res.success ? res.data : 'Error: ' + res.data);
        });
    });
})();

async function handleTool(tool, charId) {
    const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
    try {
        const response = await fetch(ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'acore_char_tool_' + tool,
                charId: charId,
                nonce: '<?php echo wp_create_nonce('acore-tool-nonce'); ?>',
            })
        });
        const data = await response.json();
        alert(data.success ? data.data : 'Error: ' + data.data);
    } catch (e) {
        alert('Connection failed.');
    }
}
</script>

<?php get_footer(); ?>