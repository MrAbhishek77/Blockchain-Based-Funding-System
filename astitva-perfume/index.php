<?php
/**
 * Astitva Perfumes - Home Page
 */
$pageTitle = 'Haute Parfumerie & Artisanal Attars';
require_once __DIR__ . '/includes/header.php';

$db = Database::getConnection();

// Fetch featured perfumes
$stmt = $db->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.is_featured = 1 
    ORDER BY p.is_bestseller DESC, p.id ASC 
    LIMIT 4
");
$featuredProducts = $stmt->fetchAll();
?>

<!-- Hero Banner Section -->
<section class="hero-section">
    <div class="hero-container">
        <div class="hero-content">
            <span class="hero-subtitle">✦ Haute Parfumerie & Pure Botanical Elixirs ✦</span>
            <h1 class="hero-title">
                Discover Your <span>Essence</span>. Define Your <span>Presence</span>.
            </h1>
            <p class="hero-desc">
                Rooted in the timeless philosophy of <em>Astitva</em> (Existence), we craft ultra-rare flacons featuring up to 35% oil concentration, wild Cambodian agarwood, and hand-distilled Damask roses.
            </p>
            <div class="hero-cta">
                <a href="shop.php" class="btn-gold">Explore The Collection</a>
                <a href="quiz.php" class="btn-outline-gold">Find Your Signature Scent</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-image-wrap">
                <img src="assets/images/hero_perfume.jpg" alt="Astitva L'Or Signature Flacon">
                <div class="hero-badge-tag">
                    <div class="tag-sub">Masterpiece Release</div>
                    <div class="tag-title">Astitva L’Or Flacon</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brand Pillars Strip -->
<div class="features-strip">
    <div class="features-grid">
        <div class="feature-item">
            <div class="feature-icon">✦</div>
            <div class="feature-info">
                <h4>35% Extrait De Parfum</h4>
                <p>Ultra-dense oil concentration for beastmode 14+ hour longevity.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🏺</div>
            <div class="feature-info">
                <h4>Artisanal Extractions</h4>
                <p>Aged wild Cambodian oud, French iris, & Kashmiri saffron.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">📦</div>
            <div class="feature-info">
                <h4>Wax-Sealed Delivery</h4>
                <p>Complimentary express shipping with 2 bespoke samples.</p>
            </div>
        </div>
        <div class="feature-item">
            <div class="feature-icon">🛡</div>
            <div class="feature-info">
                <h4>Authenticity Certificate</h4>
                <p>Every flacon individually numbered and hand-inspected.</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Fragrances Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">✦ Curated Masterpieces ✦</span>
            <h2 class="section-title">The Signature Collection</h2>
            <p class="section-desc">Each flacon represents hundreds of hours of precision maceration and olfactory storytelling.</p>
        </div>

        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <div class="product-thumb-wrap">
                        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-thumb">
                        <?php if ($product['is_bestseller']): ?>
                            <span class="card-badge bestseller">Bestseller</span>
                        <?php else: ?>
                            <span class="card-badge"><?= htmlspecialchars($product['concentration']) ?></span>
                        <?php endif; ?>

                        <div class="card-quick-actions">
                            <button type="button" class="btn-gold btn-sm" style="flex:1;" onclick="addToBag(<?= $product['id'] ?>, '100ml Flacon', 1)">
                                + Quick Bag
                            </button>
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn-outline-gold btn-sm" style="background:#000;">
                                Details
                            </a>
                        </div>
                    </div>

                    <div class="product-card-body">
                        <span class="product-category-tag"><?= htmlspecialchars($product['category_name']) ?></span>
                        <h3 class="product-card-title">
                            <a href="product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a>
                        </h3>
                        <p class="product-notes-preview">
                            <strong>Notes:</strong> <?= htmlspecialchars($product['top_notes']) ?>
                        </p>

                        <div class="product-rating">
                            <span>★ ★ ★ ★ ★</span>
                            <span class="count">(<?= $product['rating'] ?> / 5)</span>
                        </div>

                        <div class="product-card-footer">
                            <div class="product-price-box">
                                <span class="product-current-price"><?= formatPrice((float)$product['price']) ?></span>
                                <?php if ($product['compare_price']): ?>
                                    <span class="product-old-price"><?= formatPrice((float)$product['compare_price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <span style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($product['gender']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center; margin-top:48px;">
            <a href="shop.php" class="btn-outline-gold">View Complete Flacon Catalog (<?= count($featuredProducts) ?>+)</a>
        </div>
    </div>
</section>

<!-- Olfactory Quiz Interactive Callout -->
<section style="background: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.15) 0%, #0d0e12 100%); border-top: 1px solid var(--border-gold); border-bottom: 1px solid var(--border-gold); padding: 80px 0;">
    <div class="container" style="text-align:center; max-width:800px;">
        <span class="section-subtitle">✦ Olfactory Profiler ✦</span>
        <h2 class="section-title">Unsure of Your Scent Identity?</h2>
        <p class="section-desc" style="margin-bottom:32px;">
            Fragrance is intimate chemistry. Take our 60-second bespoke consultation to match your mood, season, and desired projection with the ideal Astitva flacon.
        </p>
        <a href="quiz.php" class="btn-gold" style="font-size:0.9rem; padding:16px 36px;">
            ✦ Begin Scent Matcher Quiz ✦
        </a>
    </div>
</section>

<!-- Flagship Boutique & Google Map Section (User explicit requirement) -->
<section id="boutique-map" class="section-padding boutique-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">✦ Private Tasting Salon ✦</span>
            <h2 class="section-title">Visit Our Flagship Boutique</h2>
            <p class="section-desc">Experience our full olfactory collection in person with private concierge appointments and personalized perfume bottle engraving.</p>
        </div>

        <div class="boutique-grid">
            <!-- Boutique Address & Details -->
            <div class="boutique-info">
                <div class="boutique-meta-item">
                    <div class="boutique-meta-icon">📍</div>
                    <div class="boutique-meta-text">
                        <h5>Flagship Boutique Address</h5>
                        <p><?= STORE_ADDRESS ?></p>
                    </div>
                </div>

                <div class="boutique-meta-item">
                    <div class="boutique-meta-icon">🕐</div>
                    <div class="boutique-meta-text">
                        <h5>Boutique Hours</h5>
                        <p><?= STORE_HOURS ?></p>
                    </div>
                </div>

                <div class="boutique-meta-item">
                    <div class="boutique-meta-icon">📞</div>
                    <div class="boutique-meta-text">
                        <h5>Private Concierge & Bookings</h5>
                        <p><?= STORE_PHONE ?> • <?= STORE_EMAIL ?></p>
                    </div>
                </div>

                <div class="boutique-meta-item">
                    <div class="boutique-meta-icon">🚗</div>
                    <div class="boutique-meta-text">
                        <h5>Valet & Directions</h5>
                        <p>Visit us in Sinnar, Maharashtra. Open Google Maps for turn-by-turn directions.</p>
                    </div>
                </div>

                <div style="display:flex; gap:16px; margin-top:28px;">
                    <a href="<?= htmlspecialchars(STORE_MAP_URL) ?>" target="_blank" rel="noopener noreferrer" class="btn-gold">
                        Get Google Maps Directions ↗
                    </a>
                    <a href="contact.php" class="btn-outline-gold">
                        Book Scent Tasting
                    </a>
                </div>
            </div>

            <!-- Embedded Responsive Google Map -->
            <div class="map-embed-container">
                <iframe 
                    src="<?= STORE_MAP_EMBED_URL ?>" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Astitva Perfumes Flagship Boutique Google Map"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>