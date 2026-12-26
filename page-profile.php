<?php
/**
 * Template Name: Player Profile Dashboard
 * This is a custom redesigned profile page for the Glacial Reach WoW Realm.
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
            <?php 
$custom_avatar = get_user_meta($user->ID, 'acore_profile_pic', true);
$avatar_url = $custom_avatar ? $custom_avatar : get_avatar_url($user->ID);
?>
<div class="acore-avatar-container">
    <img src="<?php echo esc_url($avatar_url); ?>" id="profile-avatar-img" alt="Avatar">
    <label for="profile-pic-upload" class="avatar-upload-trigger" title="Change Photo">
        📷
    </label>
    <input type="file" id="profile-pic-upload" style="display:none" accept="image/*">
</div>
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
                <span id="stat-realm" class="stat-value">Loading...</span>
            </div>
            <div class="acore-profile-stat">
                <span class="stat-label">Permission Level:</span>
                <span id="stat-gmlevel" class="stat-value">Loading...</span>
            </div>
            <div class="acore-profile-stat">
                <span class="stat-label">MFA Security:</span>
                <span id="stat-mfa" class="stat-value">Loading...</span>
            </div>
            <div class="acore-profile-stat" style="flex-direction: column; align-items: flex-start; gap: 10px; margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                <span class="stat-label">Account Email:</span>
                <div style="display: flex; gap: 10px; width: 100%; align-items: center;">
                    <span id="stat-email" class="stat-value" style="flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Loading...</span>
                    <button id="btn-edit-email" class="acore-profile-btn-small" style="padding: 2px 8px; font-size: 11px;">Change</button>
                </div>
                <div id="email-edit-box" style="display: none; width: 100%; gap: 10px; align-items: center;">
                    <input type="email" id="input-new-email" style="flex: 1; padding: 5px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;" placeholder="Enter new email">
                    <button id="btn-save-email" class="acore-profile-btn-small" style="padding: 2px 8px; font-size: 11px;">Save</button>
                </div>
            </div>
        </div>

        <!-- Security Card -->
        <div class="acore-profile-card">
            <h3>Security & Logs</h3>
            <div class="acore-profile-actions">
                <a href="<?php echo esc_url(home_url('/password-reset/')); ?>" class="acore-profile-btn">Reset Password</a>
                <a href="<?php echo esc_url(home_url('/mfa-setup/')); ?>" class="acore-profile-btn">Setup MFA</a>
            </div>
            <p style="margin-top: 20px; font-size: 12px; opacity: 0.6; text-align: center; font-style: italic;">
                For your security, we recommend changing your password every 90 days.
            </p>
        </div>

        <!-- Character Management Card - Full Width -->
                <div class="acore-profile-card">
            <h3>Recent Connections</h3>
            <div class="acore-conn-logs">
                <ul id="acore-conn-list">
                    <li>Loading logs...</li>
                </ul>
            </div>
        </div>

<div class="acore-profile-card acore-profile-card-full">
            <h3>My Characters</h3>
            <div class="acore-char-list-container">
                <table class="acore-char-table">
                    <thead>
                        <tr>
                            <th>Character</th>
                            <th>Race</th>
                            <th>Level</th>
                            <th>Class</th>
                            <th>Tools</th>
                        </tr>
                    </thead>
                    <tbody id="acore-char-list">
                        <tr><td colspan="5" style="text-align:center">Loading characters...</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="acore-char-footer">
                <button id="btn-order-chars" class="acore-profile-btn-small">Save Display Order</button>
            </div>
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
        background: radial-gradient(circle at center, #004488 0%, #002244 100%) !important;
        backdrop-filter: none !important;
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
    .acore-profile-card { display: flex; flex-direction: column; 
        background: radial-gradient(circle at center, #004488 0%, #002244 100%) !important;
        backdrop-filter: none !important;
        padding: 30px;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.1);
        transition: transform 0.2s ease;
    }
    .acore-profile-card.acore-profile-card-full { width: 100% !important; max-width: none !important; 
        grid-column: 1 / -1;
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
        transition: all 0.2s ease;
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
        text-decoration: none !important;
        text-align: center !important;
    }
    .acore-profile-btn:hover {
        background: #f0f0f0 !important;
        transform: translateY(-1px);
    }
    .acore-conn-logs { max-height: 400px; overflow-y: auto; 
        margin-top: 20px;
        background: rgba(0, 0, 0, 0.3) !important;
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

    .acore-avatar-container {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }
    .acore-avatar-container img {
        border-radius: 50%;
        border: 4px solid #ffffff;
        box-shadow: 0 0 20px rgba(0,0,0,0.5);
        width: 128px;
        height: 128px;
        object-fit: cover;
    }
    .avatar-upload-trigger {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: white;
        color: #003366;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        border: 2px solid #004488;
        cursor: pointer;
        transition: transform 0.2s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }
    .avatar-upload-trigger:hover {
        transform: scale(1.1);
        background: #f0f0f0;
    }

</style>

<script>
(function() {
    document.addEventListener('DOMContentLoaded', function() {
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';
        const nonce = '<?php echo wp_create_nonce('acore-tool-nonce'); ?>';
        
        async function apiCall(action, extraParams = {}) {
            try {
                const params = new URLSearchParams({
                    action: action,
                    nonce: nonce,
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
        
        async function loadAccountStatus() {
            try {
                const data = await apiCall('acore_get_account_details');
                if (data.success) {
                    document.getElementById('stat-realm').innerText = data.data.realm;
                    document.getElementById('stat-mfa').innerText = data.data.mfa_enabled ? '✅ Enabled' : '❌ Disabled';
                    document.getElementById('stat-email').innerText = data.data.email;
                    document.getElementById('stat-gmlevel').innerText = 'Level ' + data.data.gmlevel;
                }
            } catch (e) {
                console.error('Error loading account status');
            }
        }
        loadAccountStatus();
        
        async function loadCharacters() {
            const list = document.getElementById('acore-char-list');
            try {
                const data = await apiCall('acore_get_characters');
                if (data.success && data.data.length > 0) {
                    list.innerHTML = data.data.map(char => `
                        <tr data-guid="${char.id}">
                            <td><div class="char-cell-info"><img src="${char.race_icon}" class="char-icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/1033/1033915.png'"> ${char.name}</div></td>
                            <td>${char.race}</td>
                            <td>${char.level}</td>
                            <td><div class="char-cell-info"><img src="${char.class_icon}" class="char-icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/1033/1033915.png'"> ${char.class}</div></td>
                            <td>
                                <div class="char-actions">
                                    <button class="acore-tool-btn" title="Move Up" onclick="moveRow(this, -1)">↑</button>
                                    <button class="acore-tool-btn" title="Move Down" onclick="moveRow(this, 1)">↓</button>
                                    <button class="acore-tool-btn" title="Unstuck" onclick="handleTool('unstick', ${char.id})">❄️</button>
                                    <button class="acore-tool-btn" title="Return Mail" onclick="handleTool('mail', ${char.id})">✉️</button>
                                    <button class="acore-tool-btn" title="Hearthstone" onclick="handleTool('hearth', ${char.id})">🏠</button>
                                </div>
                            </td>
                        </tr>`, ).join('');
                } else {
                    list.innerHTML = '<tr><td colspan="5" style="text-align:center">No characters found.</td></tr>';
                }
            } catch (e) {
                list.innerHTML = '<tr><td colspan="5" style="text-align:center">Error loading characters.</td></tr>';
            }
        }
        loadCharacters();
        
        async function loadConnections() {
            const list = document.getElementById('acore-conn-list');
            try {
                const data = await apiCall('acore_get_connections');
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

        document.getElementById('btn-order-chars').addEventListener('click', async () => {
            const rows = document.querySelectorAll('#acore-char-list tr');
            const order = Array.from(rows).map(row => row.getAttribute('data-guid')).join(',');
            if (!order) return;
            try {
                const data = await apiCall('acore_save_char_order', { order: order });
                alert(data.success ? data.data : 'Error: ' + data.data);
            } catch (e) {
                alert('Connection failed.');
            }
        });

        document.getElementById('btn-edit-email').addEventListener('click', () => {
            document.getElementById('stat-email').style.display = 'none';
            document.getElementById('btn-edit-email').style.display = 'none';
            document.getElementById('email-edit-box').style.display = 'flex';
        });

        document.getElementById('btn-save-email').addEventListener('click', async () => {
            const newEmail = document.getElementById('input-new-email').value;
            try {
                const data = await apiCall('acore_update_email', { email: newEmail });
                if (data.success) {
                    document.getElementById('stat-email').innerText = newEmail;
                    document.getElementById('stat-email').style.display = 'block';
                    document.getElementById('btn-edit-email').style.display = 'block';
                    document.getElementById('email-edit-box').style.display = 'none';
                    alert(data.data);
                } else {
                    alert('Error: ' + data.data);
                }
            } catch (e) {
                alert('Connection failed.');
            }
        });
    
        document.getElementById('profile-pic-upload').addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('action', 'acore_upload_profile_pic');
            formData.append('nonce', nonce);
            formData.append('profile_pic', file);

            const img = document.getElementById('profile-avatar-img');
            img.style.opacity = '0.5';
            
            try {
                const response = await fetch(ajaxUrl, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    img.src = data.data.url;
                    alert('Profile picture updated!');
                } else {
                    alert('Error: ' + data.data);
                }
            } catch (err) {
                alert('Upload failed.');
            } finally {
                img.style.opacity = '1';
            }
        });

});
})();

function moveRow(btn, direction) {
    const row = btn.closest('tr');
    const list = row.parentNode;
    if (direction === -1 && row.previousElementSibling) {
        list.insertBefore(row, row.previousElementSibling);
    } else if (direction === 1 && row.nextElementSibling) {
        list.insertBefore(row, row.nextElementSibling.nextElementSibling);
    }
}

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