<?php
/**
 * Template Name: Omecron Institutional Home
 */

get_header();
?>

<style>
    .omecron-home { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #333; line-height: 1.6; }
    .oh-hero { 
        position: relative; 
        background: radial-gradient(circle at center, #004488 0%, #002244 100%); 
        background-size: cover; 
        background-position: center; 
        color: white; 
        padding: 120px 20px; 
        text-align: center; 
        border-bottom: 5px solid #002244;
    }
    .oh-hero h1 { font-size: clamp(32px, 5vw, 56px); font-weight: 800; margin-bottom: 20px; text-transform: uppercase; letter-spacing: -1px; }
    .oh-hero p { font-size: clamp(18px, 2vw, 24px); margin-bottom: 40px; max-width: 800px; margin-left: auto; margin-right: auto; opacity: 0.9; }
    .oh-cta { 
        display: inline-block; 
        background: #fff; 
        color: #003366; 
        padding: 16px 32px; 
        border-radius: 6px; 
        font-weight: 700; 
        text-decoration: none; 
        font-size: 20px; 
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .oh-cta:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.4); color: #002244; }

    .oh-section { padding: 80px 20px; max-width: 1200px; margin: 0 auto; }
    .oh-section-title { text-align: center; margin-bottom: 60px; }
    .oh-section-title h2 { font-size: 36px; color: #003366; margin-bottom: 15px; position: relative; display: inline-block; }
    .oh-section-title h2::after { content: ''; position: absolute; bottom: -10px; left: 25%; width: 50%; height: 3px; background: radial-gradient(circle at center, #004488 0%, #002244 100%); }

    .oh-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
    .oh-card { 
        background: #f9f9f9; 
        padding: 40px; 
        border-radius: 12px; 
        border: 1px solid #eee; 
        text-align: center; 
        transition: border-color 0.3s;
    }
    .oh-card:hover { border-color: #003366; background: #fff; }
    .oh-card .oh-icon { font-size: 48px; margin-bottom: 20px; display: block; }
    .omecron-home .oh-section .oh-grid .oh-card h3 { font-size: 24px !important; color: #000000 !important; margin-bottom: 15px !important; font-weight: 800 !important; }
    .oh-card p { color: #666; font-size: 16px; }

    .oh-banner { 
        background: radial-gradient(circle at center, #004488 0%, #002244 100%); 
        color: white; 
        padding: 60px 20px; 
        text-align: center; 
        margin-top: 40px;
    }
    .oh-banner h2 { font-size: 32px; margin-bottom: 20px; }
    .oh-banner .btn-secondary { 
        display: inline-block; 
        border: 2px solid white; 
        color: white; 
        padding: 12px 24px; 
        border-radius: 6px; 
        text-decoration: none; 
        font-weight: 600; 
        transition: background 0.2s, color 0.2s;
    }
    .oh-banner .btn-secondary:hover { background: white; color: #003366; }

    @media (max-width: 768px) {
        .oh-hero { padding: 80px 20px; }
        .oh-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="omecron-home">
    <section class="oh-hero">
        <h1>AzerothCore WoW Realm</h1>
        <p>Experience World of Warcraft 3.3.5a in its purest form. A professional environment designed for stability, performance, and a fair community.</p>
        <a href="<?= esc_url(home_url('/register')) ?>" class="oh-cta">Start Your Journey</a>
    </section>

    <section class="oh-section">
        <div class="oh-section-title">
            <h2>Why Play With Us?</h2>
        </div>
        <div class="oh-grid">
            <div class="oh-card">
                <span class="oh-icon">🛡️</span>
                <h3>Institutional Stability</h3>
                <p>Hosted on high-performance infrastructure with professional monitoring to ensure 99.9% uptime and lag-free gameplay.</p>
            </div>
            <div class="oh-card">
                <span class="oh-icon">⚖️</span>
                <h3>Fair Economy</h3>
                <p>Strict anti-cheat and anti-botting policies. We maintain a balanced economy where effort is rewarded and integrity is paramount.</p>
            </div>
            <div class="oh-card">
                <span class="oh-icon">⚔️</span>
                <h3>Authentic Experience</h3>
                <p>Pure WotLK 3.3.5a mechanics. No intrusive custom systems—just the game as it was meant to be played.</p>
            </div>
        </div>
    </section>

    <section class="oh-banner">
        <h2>Ready to enter Azeroth?</h2>
        <p style="margin-bottom: 30px; opacity: 0.9;">Join hundreds of players in a community built on respect and excellence.</p>
        <a href="https://cloud-hdclient.trimitor.ru/s/4WE9mA65pwf6zG6" class="btn-secondary">Download Now</a>
    </section>
</div>

<?php
get_footer();
?>
