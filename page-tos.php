<?php
/**
 * Template Name: Terms of Service
 * Custom page for the server Terms of Service and Community Guidelines.
 */

defined('ABSPATH') || exit;
get_header();
?>
<div class="acore-center-wrapper">
    <div class="acore-profile-card login-card" style="max-width: 800px !important;">
        
        <h3 class="acore-page-title">Terms of Service</h3>
        <p class="acore-page-subtitle">Please read our community guidelines and terms of use carefully.</p>
        
        <div class="acore-tos-content" style="text-align: left; color: white; line-height: 1.6; font-size: 14px; opacity: 0.9;">
            <div style="margin-bottom: 20px;">
                <h4 style="color: white; font-size: 18px; margin-bottom: 10px;">1. Binding Agreement</h4>
                <p>By creating an account or using the game services provided by Glacial Reach, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service. Use of the server constitutes a legally binding agreement between the user and the server administration.</p>
            </div>

            <div style="margin-bottom: 20px;">
                <h4 style="color: white; font-size: 18px; margin-bottom: 10px;">2. Community Conduct</h4>
                <p>We strive to maintain a professional and welcoming environment for all players. The following are strictly prohibited:</p>
                <ul style="margin-left: 20px; margin-top: 10px;">
                    <li>Bullying, harassment, or stalking of any other player.</li>
                    <li>Hate speech, racism, sexism, or discriminatory language.</li>
                    <li>Intentional toxicity or disruptive behavior that degrades the experience for others.</li>
                </ul>
                <p style="margin-top: 10px;">Reports of misconduct will be investigated. We reserve the right to issue warnings, mutes, or permanent bans based on the severity of the offense.</p>
            </div>

            <div style="margin-bottom: 20px;">
                <h4 style="color: white; font-size: 18px; margin-bottom: 10px;">3. Account Responsibility</h4>
                <p>You are solely responsible for the security of your account credentials. Any activity occurring under your account is your responsibility. Glacial Reach is not liable for losses resulting from account compromise due to user negligence.</p>
            </div>

            <div style="margin-bottom: 20px;">
                <h4 style="color: white; font-size: 18px; margin-bottom: 10px;">4. Game Integrity</h4>
                <p>To ensure a fair playing field, the use of third-party software that provides an unfair advantage (bots, automation tools, or unauthorized modifications) is strictly prohibited and will result in an immediate ban.</p>
            </div>

            <div style="margin-bottom: 20px;">
                <h4 style="color: white; font-size: 18px; margin-bottom: 10px;">5. Service Availability</h4>
                <p>The server is provided "as is". While we strive for 99% uptime, we do not guarantee uninterrupted service and are not liable for data loss or downtime during scheduled maintenance.</p>
            </div>

            <div style="margin-bottom: 10px;">
                <h4 style="color: white; font-size: 18px; margin-bottom: 10px;">6. Amendments</h4>
                <p>These terms may be updated periodically. Continued use of the service after such changes constitutes acceptance of the new terms.</p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="<?php echo home_url('/login'); ?>" class="acore-profile-btn" style="display: inline-block; width: auto; padding: 10px 30px; font-size: 13px; text-decoration: none;">I Accept & Return to Login</a>
        </div>
    </div>
</div>

<style id="force-padding-fix-tos">
    div.acore-center-wrapper { 
        padding-top: 20px !important; 
        padding-bottom: 0px !important; 
    }
    div.login-card, div.registration-card, div.acore-auth-card { 
        padding-top: 20px !important; 
        padding-bottom: 20px !important; 
        padding-left: 30px !important; 
        padding-right: 30px !important; 
    }
</style>
<?php get_footer(); ?>
