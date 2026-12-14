<?php
/**
 * Astitva Perfumes - Brand Heritage & Craftsmanship
 */
$pageTitle = 'The Heritage of Astitva — Haute Parfumerie';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Story Hero -->
<div style="background: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.12) 0%, #090a0c 100%); padding: 80px 0 50px; border-bottom: 1px solid var(--border-subtle); text-align: center;">
    <div class="container" style="max-width: 800px;">
        <span class="section-subtitle">✦ The Philosophy of Scent ✦</span>
        <h1 class="section-title">Astitva: The Essence of Existence</h1>
        <p class="section-desc" style="font-size:1.1rem; line-height:1.8;">
            "Astitva" is a Sanskrit and Hindi word signifying identity, presence, and undeniable being. Before someone hears your words or sees your attire, they perceive your scent. That is your true Astitva.
        </p>
    </div>
</div>

<div class="section-padding">
    <div class="container" style="max-width: 1000px;">
        <!-- Two Column Story Grid -->
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:60px; align-items:center; margin-bottom:80px;">
            <div>
                <span style="color:var(--gold-primary); font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; font-weight:600;">Regal Roots</span>
                <h2 style="font-family:var(--font-serif); font-size:2.4rem; margin:8px 0 20px; line-height:1.2;">
                    Born Between Grasse & The Ancient Royal Courts
                </h2>
                <p style="color:var(--text-secondary); font-size:0.95rem; line-height:1.8; margin-bottom:18px;">
                    Founded with a singular uncompromising obsession: to reject the mass-produced synthetic diluted fragrances of the modern industry and resurrect the sacred, opulent extractions of antiquity.
                </p>
                <p style="color:var(--text-secondary); font-size:0.95rem; line-height:1.8;">
                    Our perfumers journey across the globe—from the secluded agarwood forests of Cambodia to the high-altitude Damask rose valleys of Kannauj and the citrus groves of Calabria—securing only the top 1% harvest of essential botanical extractions.
                </p>
            </div>
            <div>
                <div style="border-radius:var(--radius-lg); overflow:hidden; border:1px solid var(--border-gold); box-shadow:var(--gold-glow);">
                    <img src="assets/images/perfume_oud.jpg" alt="Artisanal Oud Extractions">
                </div>
            </div>
        </div>

        <!-- 3 Pillars Grid -->
        <div style="text-align:center; margin-bottom:50px;">
            <span class="section-subtitle">✦ Uncompromising Quality ✦</span>
            <h2 class="section-title">The Four Tenets of Our Flacons</h2>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:24px; margin-bottom:80px;">
            <div style="background:var(--bg-card); border:1px solid var(--border-subtle); padding:28px 24px; border-radius:var(--radius-md);">
                <div style="font-size:2rem; color:var(--gold-primary); margin-bottom:12px;">35%</div>
                <h4 style="font-family:var(--font-serif); font-size:1.2rem; margin-bottom:8px;">Pure Extrait Concentration</h4>
                <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.6;">Where standard designer perfumes contain 8-12% oil, Astitva formulations start at 25% and reach up to 35% pure parfum.</p>
            </div>

            <div style="background:var(--bg-card); border:1px solid var(--border-subtle); padding:28px 24px; border-radius:var(--radius-md);">
                <div style="font-size:2rem; color:var(--gold-primary); margin-bottom:12px;">120</div>
                <h4 style="font-family:var(--font-serif); font-size:1.2rem; margin-bottom:8px;">Days of Cold Maceration</h4>
                <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.6;">Every batch rests in temperature-controlled dark chambers for 120 days to allow the precious molecules to fuse into a harmonious symphony.</p>
            </div>

            <div style="background:var(--bg-card); border:1px solid var(--border-subtle); padding:28px 24px; border-radius:var(--radius-md);">
                <div style="font-size:2rem; color:var(--gold-primary); margin-bottom:12px;">500g</div>
                <h4 style="font-family:var(--font-serif); font-size:1.2rem; margin-bottom:8px;">Handcrafted Glass Flacons</h4>
                <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.6;">Weighted bespoke crystal glass flacons topped with solid polished gold caps engraved with the regal Astitva royal crest.</p>
            </div>

            <div style="background:var(--bg-card); border:1px solid var(--border-subtle); padding:28px 24px; border-radius:var(--radius-md);">
                <div style="font-size:2rem; color:var(--gold-primary); margin-bottom:12px;">100%</div>
                <h4 style="font-family:var(--font-serif); font-size:1.2rem; margin-bottom:8px;">Numbered Certificates</h4>
                <p style="font-size:0.8rem; color:var(--text-muted); line-height:1.6;">Every flacon includes a handwritten batch card signed by our master nose, guaranteeing authentic single-distillation lineage.</p>
            </div>
        </div>

        <div style="text-align:center;">
            <a href="shop.php" class="btn-gold" style="padding:16px 36px;">Experience The Archive →</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
