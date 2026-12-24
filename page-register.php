<?php
/**
 * Template Name: ACore Professional Registration
 */

get_header();
?>

<div class="acore-registration-container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh; padding: 40px 20px;">
    <div class="acore-registration-card" style="background: #fff; border: 1px solid #ddd; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px; padding: 40px; font-family: sans-serif;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #333; font-size: 28px; margin-bottom: 10px;">Create Your Account</h1>
            <p style="color: #666; font-size: 16px;">Join the Omecron Technology community and start your adventure.</p>
        </div>

        <?php if ( ! is_user_logged_in() ) : ?>
            <form action="<?= esc_url( wp_registration_url() ) ?>" method="post" style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="font-weight: 600; color: #333;">Username</label>
                    <input type="text" name="user_login" required style="padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;" placeholder="Choose a username">
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="font-weight: 600; color: #333;">Email Address</label>
                    <input type="email" name="user_email" required style="padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;" placeholder="email@example.com">
                </div>

                <button type="submit" style="background: #003366; color: white; padding: 14px; border: none; border-radius: 6px; font-size: 18px; font-weight: 600; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#002244'" onmouseout="this.style.background='#003366'">
                    Create Account
                </button>

                <p style="text-align: center; font-size: 14px; color: #666; margin-top: 15px;">
                    Already have an account? <a href="<?= esc_url( wp_login_url() ) ?>" style="color: #003366; text-decoration: none; font-weight: 600;">Log in here</a>
                </p>
            </form>
        <?php else : ?>
            <div style="text-align: center; padding: 20px;">
                <p style="color: #333; font-size: 18px;">You are already logged in!</p>
                <a href="<?= esc_url( home_url('/') ) ?>" style="display: inline-block; margin-top: 20px; background: #003366; color: white; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: 600;">Go to Home</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
?>

