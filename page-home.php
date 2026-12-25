<?php
/**
 * Template Name: Omecron Institutional Home
 */

get_header();
?>

<style>
    /* Global Home Wrapper - Unified Navy Gradient Background */
    .omecron-home { 
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
        color: white; 
        line-height: 1.6; 
        background: radial-gradient(circle at center, #004488 0%, #002244 100%) !important;
        min-height: 100vh;
        padding: 60px 20px;
    }

    /* The "Floating Box" Style (Glassmorphism) */
    .oh-box { 
        background: rgba(0, 0, 0, 0.4) !important; 
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important; 
        border-radius: 24px; 
        max-width: 1200px; 
        margin: 0 auto 60px; /* Bottom margin creates the space between boxes */
        padding: 60px 40px; 
        transition: all 0.3s ease;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }
    .oh-box:hover { 
        border-color: rgba(255, 255, 255, 0.2) !important; 
        transform: translateY(-5px);
    }

    /* Hero Box Contents */
    .oh-hero { 
        text-align: center; 
    }
    .oh-hero h1 { 
        font-size: clamp(36px, 6vw, 64px); 
        font-weight: 800; 
        margin-bottom: 20px; 
        text-transform: uppercase; 
        letter-spacing: -1px; 
        color: white;
    }
    .oh-hero p { 
        font-size: clamp(18px, 2vw, 24px); 
        margin-bottom: 40px; 
        max-width: 800px; 
        margin-left: auto; 
        margin-right: auto; 
        opacity: 0.9; 
    }
    .oh-cta { 
        display: inline-block; 
        background: #fff; 
        color: #003366; 
        padding: 18px 36px; 
        border-radius: 8px; 
        font-weight: 700; 
        text-decoration: none; 
        font-size: 20px; 
        transition: all 0.2s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .oh-cta:hover { 
        transform: translateY(-3px); 
        box-shadow: 0 6px 20px rgba(0,0,0,0.4); 
        background: #f0f0f0;
    }

    /* Features Box Contents */
    .oh-section-title { 
        text-align: center; 
        margin-bottom: 50px; 
    }
    .oh-section-title h2 { 
        font-size: 42px; 
        color: white; 
        margin-bottom: 15px; 
        position: relative; 
        display: inline-block; 
        font-weight: 800;
    }
    .oh-section-title h2::after { 
        content: ''; 
        position: absolute; 
        bottom: -10px; 
        left: 25%; 
        width: 50%; 
        height: 3px; 
        background: rgba(255, 255, 255, 0.5); 
    }

    .oh-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
        gap: 30px; 
    }
    .oh-card { 
        background: rgba(255, 255, 255, 0.05) !important; 
        padding: 40px; 
        border-radius: 15px; 
        border: 1px solid rgba(255, 255, 255, 0.1) !important; 
        text-align: center; 
        transition: all 0.3s ease;
        color: white !important;
    }
    .oh-card:hover { 
        background: rgba(255, 255, 255, 0.1) !important; 
        transform: translateY(-5px);
        border-color: rgba(255, 255, 255, 0.3) !important;
    }
    .oh-card .oh-icon { 
        font-size: 54px; 
        margin-bottom: 20px; 
        display: block; 
    }
    .oh-card h3 { 
        font-size: 26px !important; 
        color: white !important; 
        margin-bottom: 15px !important; 
        font-weight: 800 !important; 
    }
    .oh-card p { 
        color: rgba(255, 255, 255, 0.8) !important; 
        font-size: 16px !important; 
    }

    /* Banner Box Contents */
    .oh-banner { 
        text-align: center; 
    }
    .oh-banner h2 { 
        font-size: 36px; 
        margin-bottom: 20px; 
        font-weight: 800;
        color: white;
    }
    .oh-banner p {
        font-size: 20px;
        margin-bottom: 35px; 
        opacity: 0.9; 
        color: white;
    }
    .oh-banner .btn-secondary { 
        display: inline-block; 
        background: #ffffff !important; 
        color: #003366 !important; 
        padding: 16px 32px; 
        border-radius: 8px; 
        text-decoration: none; 
        font-weight: 700; 
        font-size: 18px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .oh-banner .btn-secondary:hover { 
        background: #f0f0f0 !important; 
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.4);
    }

    @media (max-width: 768px) {
        .oh-grid { grid-template-columns: 1fr; }
        .oh-box { padding: 40px 20px; }
    }
</style>

<div class="omecron-home">
    <!-- Box 1: Hero -->
    <div class="oh-box">
        <div class="oh-hero">
            <h1>AzerothCore WoW Realm</h1>
            <p>Experience World of Warcraft 3.3.5a in its purest form. A professional environment designed for stability, performance, and a fair community.</p>
            <a href="<?= esc_url(home_url('/register')) ?>" class="oh-cta">Start Your Journey</a>
        </div>
    </div>

    <!-- Box 2: Features -->
    <div class="oh-box">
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
    </div>

    <!-- Box 3: Final CTA -->
    <div class="oh-box">
        <div class="oh-banner">
            <h2>Ready to enter Azeroth?</h2>
            <p>Join hundreds of players in a community built on respect and excellence.</p>
            <a href="https://cloud-hdclient.trimitor.ru/s/4WE9mA65pwf6zG6" class="btn-secondary">Download Now</a>
        </div>
    </div>
</div>

<?php
get_footer();
?>
