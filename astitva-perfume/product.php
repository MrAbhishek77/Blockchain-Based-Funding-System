<?php
/**
 * Astitva Perfumes - Detailed Fragrance Showcase
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$db = Database::getConnection();
$id = (int)($_GET['id'] ?? 1);

$stmt = $db->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = :id
");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: shop.php");
    exit;
}

$pageTitle = $product['name'] . ' — ' . $product['concentration'];
require_once __DIR__ . '/includes/header.php';

// Fetch Sizes
$sizeStmt = $db->prepare("SELECT * FROM product_sizes WHERE product_id = :pid ORDER BY price_modifier ASC");
$sizeStmt->execute([':pid' => $product['id']]);
$sizes = $sizeStmt->fetchAll();

// Fetch Reviews
$revStmt = $db->prepare("SELECT * FROM reviews WHERE product_id = :pid ORDER BY id DESC");
$revStmt->execute([':pid' => $product['id']]);
$reviews = $revStmt->fetchAll();
?>

<div class="section-padding">
    <div class="container">
        <!-- Breadcrumbs -->
        <div style="font-size:0.75rem; letter-spacing:0.1em; text-transform:uppercase; color:var(--text-muted); margin-bottom:28px;">
            <a href="index.php">Home</a> / <a href="shop.php">Collection</a> / <span style="color:var(--gold-primary);"><?= htmlspecialchars($product['name']) ?></span>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1.15fr; gap:56px; align-items:start;" class="product-detail-layout">
            <!-- Product Visual Gallery -->
            <div style="position:sticky; top:100px;">
                <div style="border-radius:var(--radius-lg); overflow:hidden; border:1px solid var(--border-gold); box-shadow:0 25px 50px rgba(0,0,0,0.8), var(--gold-glow);">
                    <img id="main-product-image" src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width:100%; height:auto; display:block;">
                </div>
            </div>

            <!-- Product Specs & Purchasing -->
            <div>
                <span style="color:var(--gold-primary); font-size:0.78rem; letter-spacing:0.25em; text-transform:uppercase; font-weight:600; display:block; margin-bottom:8px;">
                    <?= htmlspecialchars($product['category_name']) ?> • <?= htmlspecialchars($product['gender']) ?>
                </span>

                <h1 style="font-family:var(--font-serif); font-size:2.8rem; line-height:1.15; margin-bottom:8px; color:#fff;">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>

                <p style="color:var(--gold-light); font-size:1.05rem; font-style:italic; margin-bottom:16px;">
                    <?= htmlspecialchars($product['subtitle']) ?>
                </p>

                <!-- Reviews Rating Star Summary -->
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:24px; font-size:0.85rem; color:var(--gold-primary);">
                    <span>★ ★ ★ ★ ★</span>
                    <span style="color:#fff; font-weight:600;"><?= $product['rating'] ?></span>
                    <span style="color:var(--text-muted);">(<?= count($reviews) ?> Verified Connoisseur Reviews)</span>
                </div>

                <!-- Price Box -->
                <div style="display:flex; align-items:baseline; gap:16px; margin-bottom:24px; padding:16px 0; border-top:1px solid var(--border-subtle); border-bottom:1px solid var(--border-subtle);">
                    <span id="display-price" style="font-size:2.2rem; font-weight:700; color:var(--gold-light); font-family:var(--font-serif);">
                        <?= formatPrice((float)$product['price']) ?>
                    </span>
                    <?php if ($product['compare_price']): ?>
                        <span id="display-compare-price" style="font-size:1.2rem; color:var(--text-muted); text-decoration:line-through;">
                            <?= formatPrice((float)$product['compare_price']) ?>
                        </span>
                    <?php endif; ?>
                    <span style="background:rgba(212,175,55,0.1); border:1px solid var(--border-gold); color:var(--gold-light); font-size:0.7rem; padding:4px 10px; border-radius:var(--radius-sm); letter-spacing:0.1em; text-transform:uppercase;">
                        Taxes Included
                    </span>
                </div>

                <p style="font-size:0.95rem; color:var(--text-secondary); line-height:1.7; margin-bottom:28px;">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>

                <!-- Flacon Volume / Size Selection -->
                <div style="margin-bottom:28px;">
                    <label style="font-size:0.75rem; letter-spacing:0.18em; text-transform:uppercase; color:var(--text-muted); display:block; margin-bottom:10px;">
                        Select Flacon Volume & Presentation
                    </label>
                    <div class="size-selector">
                        <?php foreach ($sizes as $idx => $s): 
                            $adjPrice = (float)$product['price'] + (float)$s['price_modifier'];
                        ?>
                            <div class="size-pill <?= $idx === 1 ? 'active' : '' ?>" 
                                 onclick="selectProductSize(this, '<?= htmlspecialchars($s['size_label']) ?>', <?= $adjPrice ?>)">
                                <strong><?= htmlspecialchars($s['size_label']) ?></strong>
                                <span style="font-size:0.75rem; opacity:0.8; margin-left:4px;">(<?= formatPrice($adjPrice) ?>)</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Quantity & Purchase CTAs -->
                <div style="display:flex; gap:16px; align-items:center; margin-bottom:40px; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; border:1px solid var(--border-gold); border-radius:var(--radius-sm); background:#0c0d11; height:48px;">
                        <button type="button" class="qty-btn" onclick="adjustProductQty(-1)" style="font-size:1.2rem; padding:0 16px;">−</button>
                        <input type="text" id="product-qty-input" value="1" readonly style="width:36px; text-align:center; border:none; background:none; font-weight:600; font-size:0.95rem; color:#fff;">
                        <button type="button" class="qty-btn" onclick="adjustProductQty(1)" style="font-size:1.2rem; padding:0 16px;">+</button>
                    </div>

                    <button type="button" class="btn-gold" style="flex:1; min-width:200px; height:48px;" onclick="executeAddCurrentProductToBag()">
                        ✦ Add to Shopping Bag
                    </button>

                    <button type="button" class="btn-outline-gold" style="height:48px;" onclick="instantCheckout()">
                        Instant Checkout
                    </button>
                </div>

                <!-- Olfactory Pyramid Visualization -->
                <div style="border-top:1px solid var(--border-subtle); padding-top:32px;">
                    <h3 style="font-family:var(--font-serif); font-size:1.5rem; margin-bottom:6px;">Olfactory Architecture</h3>
                    <p style="font-size:0.8rem; color:var(--text-muted); margin-bottom:20px;">The unfolding evolution of top, middle, and foundational notes over time.</p>

                    <div class="notes-pyramid">
                        <div class="pyramid-tier">
                            <div class="pyramid-label">Head Notes (0 — 30 Minutes)</div>
                            <div class="pyramid-notes"><?= htmlspecialchars($product['top_notes']) ?></div>
                        </div>
                        <div class="pyramid-tier">
                            <div class="pyramid-label">Heart Notes (30 Min — 4 Hours)</div>
                            <div class="pyramid-notes"><?= htmlspecialchars($product['heart_notes']) ?></div>
                        </div>
                        <div class="pyramid-tier">
                            <div class="pyramid-label">Base Resonance (4 — 16+ Hours)</div>
                            <div class="pyramid-notes"><?= htmlspecialchars($product['base_notes']) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Performance Metrics -->
                <div class="perfume-metrics">
                    <div class="metric-card">
                        <div class="title">Concentration & Longevity</div>
                        <div class="value"><?= htmlspecialchars($product['longevity']) ?></div>
                    </div>
                    <div class="metric-card">
                        <div class="title">Sillage & Aura</div>
                        <div class="value"><?= htmlspecialchars($product['sillage']) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verified Reviews & Submission Section -->
        <div style="margin-top:80px; padding-top:40px; border-top:1px solid var(--border-subtle);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px; flex-wrap:wrap; gap:16px;">
                <div>
                    <h3 style="font-family:var(--font-serif); font-size:2rem;">Connoisseur Impressions</h3>
                    <p style="font-size:0.85rem; color:var(--text-muted);">Verified client experiences and fragrance logs.</p>
                </div>
                <button type="button" class="btn-outline-gold btn-sm" onclick="document.getElementById('review-form-box').scrollIntoView({behavior:'smooth'})">
                    + Write An Impression
                </button>
            </div>

            <!-- Reviews List -->
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:24px; margin-bottom:48px;">
                <?php foreach ($reviews as $rev): ?>
                    <div style="background:var(--bg-card); border:1px solid var(--border-subtle); padding:24px; border-radius:var(--radius-md);">
                        <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                            <span style="color:var(--gold-primary); font-size:0.85rem;">★ ★ ★ ★ ★</span>
                            <span style="font-size:0.75rem; color:var(--text-muted);"><?= date('M d, Y', strtotime($rev['created_at'])) ?></span>
                        </div>
                        <h4 style="font-family:var(--font-serif); font-size:1.15rem; color:#fff; margin-bottom:6px;"><?= htmlspecialchars($rev['title'] ?: 'Exceptional Fragrance') ?></h4>
                        <p style="font-size:0.88rem; color:var(--text-secondary); line-height:1.6; margin-bottom:14px;"><?= htmlspecialchars($rev['comment']) ?></p>
                        <div style="font-size:0.75rem; color:var(--gold-light); display:flex; align-items:center; gap:6px;">
                            <span>✦ <?= htmlspecialchars($rev['user_name']) ?></span>
                            <span style="color:var(--text-muted);">• Verified Buyer</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Submit Review Form -->
            <div id="review-form-box" style="background:#101116; border:1px solid var(--border-subtle); padding:32px; border-radius:var(--radius-md); max-width:680px; margin:0 auto;">
                <h4 style="font-family:var(--font-serif); font-size:1.4rem; margin-bottom:8px;">Share Your Olfactory Impression</h4>
                <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:24px;">Your review helps fellow fragrance aficionados discover their scent identity.</p>

                <form id="submit-review-form" onsubmit="handleReviewSubmission(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Name</label>
                            <input type="text" id="rev_name" class="form-control" required placeholder="Lord / Lady / Name">
                        </div>
                        <div class="form-group">
                            <label>Rating</label>
                            <select id="rev_rating" class="form-control">
                                <option value="5">★★★★★ — Absolute Masterpiece (5/5)</option>
                                <option value="4">★★★★☆ — Splendid Fragrance (4/5)</option>
                                <option value="3">★★★☆☆ — Pleasant (3/5)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Review Headline</label>
                        <input type="text" id="rev_title" class="form-control" required placeholder="e.g. Royal oud drydown is intoxicating">
                    </div>
                    <div class="form-group">
                        <label>Your Impressions (Scent profile, longevity, reaction)</label>
                        <textarea id="rev_comment" rows="4" class="form-control" required placeholder="Describe your experience with this flacon..."></textarea>
                    </div>
                    <button type="submit" class="btn-gold btn-sm">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let selectedSize = '100ml Flacon';
let basePrice = <?= (float)$product['price'] ?>;
let activePrice = basePrice;
let currentProductId = <?= (int)$product['id'] ?>;

function selectProductSize(el, size, price) {
    document.querySelectorAll('.size-pill').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    selectedSize = size;
    activePrice = price;

    document.getElementById('display-price').textContent = '₹' + Number(price).toLocaleString('en-IN', {minimumFractionDigits:2});
}

function adjustProductQty(delta) {
    const input = document.getElementById('product-qty-input');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > 10) val = 10;
    input.value = val;
}

function executeAddCurrentProductToBag() {
    const qty = parseInt(document.getElementById('product-qty-input').value) || 1;
    addToBag(currentProductId, selectedSize, qty);
}

function instantCheckout() {
    const qty = parseInt(document.getElementById('product-qty-input').value) || 1;
    addToBag(currentProductId, selectedSize, qty);
    setTimeout(() => {
        window.location.href = 'checkout.php';
    }, 400);
}

async function handleReviewSubmission(e) {
    e.preventDefault();
    const payload = {
        product_id: currentProductId,
        name: document.getElementById('rev_name').value.trim(),
        rating: document.getElementById('rev_rating').value,
        title: document.getElementById('rev_title').value.trim(),
        comment: document.getElementById('rev_comment').value.trim()
    };

    try {
        const res = await fetch('api/reviews.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
            setTimeout(() => location.reload(), 1200);
        } else {
            showToast(data.message || 'Error saving review', 'error');
        }
    } catch(err) {
        showToast('Review submission failed', 'error');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
