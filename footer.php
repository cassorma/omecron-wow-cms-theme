<?php
/**
 * Page footer.
 */

defined('ABSPATH') || exit;
?>
</main>

<footer class="acore-footer" style="background: radial-gradient(circle at center, #004488 0%, #002244 100%); color: white; padding: 40px 20px; text-align: center; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; border-top: 5px solid #002244;">
    <div class="acore-container" style="max-width: 1200px; margin: 0 auto;">
        <div style="margin-bottom: 20px; font-size: 20px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">
            <?php bloginfo('name'); ?>
        </div>
        <div style="opacity: 0.7; font-size: 14px; margin-bottom: 20px;">
            &copy; <?php echo esc_html(wp_date('Y')); ?> All Rights Reserved.
        </div>
        <div style="display: flex; justify-content: center; gap: 20px; font-size: 13px; font-weight: 600;">
            <a href="https://discord.gg/bJgZRE85Ys" target="_blank" rel="noopener noreferrer" style="color: white; text-decoration: none; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">Discord</a>
            <a href="<?= esc_url(home_url('/register')) ?>" style="color: white; text-decoration: none; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">Register</a>
            <a href="<?php echo home_url('/terms-of-service/'); ?>" style="color: white; text-decoration: none; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">Terms of Service</a>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>