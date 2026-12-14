<?php
/**
 * Astitva Perfumes - Flagship Boutique & Concierge Inquiries
 * Features embedded Google Map, store address, and appointment scheduler
 */
$pageTitle = 'Flagship Boutique & Concierge';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Header -->
<div style="background: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.1) 0%, #090a0c 100%); padding: 60px 0 40px; border-bottom: 1px solid var(--border-subtle); text-align: center;">
    <div class="container">
        <span class="section-subtitle">✦ Private Appointments & Inquiries ✦</span>
        <h1 class="section-title">The Boutique & Concierge</h1>
        <p class="section-desc" style="max-width: 600px; margin: 0 auto;">
            Visit our Mumbai flagship tasting room or speak directly with our master olfactory advisors.
        </p>
    </div>
</div>

<div class="section-padding">
    <div class="container">
        <!-- Contact Grid -->
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 48px; margin-bottom: 70px;">
            <!-- Left: Contact & Appointment Form -->
            <div style="background:var(--bg-card); border:1px solid var(--border-subtle); padding:36px; border-radius:var(--radius-md);">
                <h3 style="font-family:var(--font-serif); font-size:1.8rem; margin-bottom:8px; color:#fff;">
                    Bespoke Scent Consultation
                </h3>
                <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:28px;">
                    Schedule a private 45-minute fragrance exploration session at our Sinnar salon or request custom flacon engraving.
                </p>

                <form id="contact-form" onsubmit="handleContactSubmit(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Full Name *</label>
                            <input type="text" id="contact_name" class="form-control" required placeholder="Lord / Lady / Full Name">
                        </div>
                        <div class="form-group">
                            <label>Phone / WhatsApp *</label>
                            <input type="tel" id="contact_phone" class="form-control" required placeholder="+91 98200 12345">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" id="contact_email" class="form-control" required placeholder="client@example.com">
                    </div>

                    <div class="form-group">
                        <label>Inquiry Subject</label>
                        <select id="contact_subject" class="form-control">
                            <option value="Bespoke Boutique Tasting">Book Private Boutique Tasting</option>
                            <option value="Custom Flacon Engraving">Custom Flacon Engraving / Gifting</option>
                            <option value="Order Tracking & Authentication">Order Tracking & Authentication</option>
                            <option value="Press & Corporate Luxury">Press & Corporate Gifting</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Your Message / Date Preferences</label>
                        <textarea id="contact_message" rows="4" class="form-control" required placeholder="Please let us know your preferred date or specific fragrance inquiry..."></textarea>
                    </div>

                    <button type="submit" id="contact-submit-btn" class="btn-gold" style="width:100%; padding:14px;">
                        ✦ Send Concierge Request ✦
                    </button>
                </form>
            </div>

            <!-- Right: Boutique Contact Details -->
            <div>
                <div style="background:var(--bg-card); border:1px solid var(--border-gold); padding:36px; border-radius:var(--radius-md); height:100%; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <span style="color:var(--gold-primary); font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; font-weight:600;">Flagship Address</span>
                        <h3 style="font-family:var(--font-serif); font-size:1.8rem; margin:8px 0 16px; color:#fff;">
                            Astitva Perfume & Attar Collection
                        </h3>
                        <p style="font-size:0.95rem; color:var(--text-secondary); line-height:1.7; margin-bottom:24px;">
                            <?= STORE_ADDRESS ?>
                        </p>

                        <div style="border-top:1px solid var(--border-subtle); padding-top:20px; margin-bottom:20px;">
                            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--text-muted); margin-bottom:4px;">Direct Concierge Line</div>
                            <div style="font-size:1.1rem; color:var(--gold-light); font-weight:600;"><?= STORE_PHONE ?></div>
                        </div>

                        <div style="border-top:1px solid var(--border-subtle); padding-top:20px; margin-bottom:20px;">
                            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--text-muted); margin-bottom:4px;">Electronic Correspondence</div>
                            <div style="font-size:1rem; color:#fff;"><?= STORE_EMAIL ?></div>
                        </div>

                        <div style="border-top:1px solid var(--border-subtle); padding-top:20px; margin-bottom:24px;">
                            <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:0.1em; color:var(--text-muted); margin-bottom:4px;">Salon Hours</div>
                            <div style="font-size:0.9rem; color:var(--text-secondary);"><?= STORE_HOURS ?></div>
                        </div>
                    </div>

                    <a href="<?= htmlspecialchars(STORE_MAP_URL) ?>" target="_blank" rel="noopener noreferrer" class="btn-outline-gold" style="text-align:center;">
                        Open Directions in Google Maps ↗
                    </a>
                </div>
            </div>
        </div>

        <!-- Google Map Embedded Section (User Requirement) -->
        <div id="boutique" style="margin-top:20px;">
            <div class="section-header" style="text-align:left; margin-bottom:20px;">
                <span class="section-subtitle">✦ Navigation & Store Locator ✦</span>
                <h2 class="section-title" style="font-size:2rem;">Interactive Google Map Location</h2>
                <p class="section-desc">Find us in Sinnar, Maharashtra. Open Google Maps for directions to our collection.</p>
            </div>

            <div class="map-embed-container" style="height: 500px;">
                <iframe 
                    src="<?= STORE_MAP_EMBED_URL ?>" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Astitva Perfumes Google Map"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</div>

<script>
async function handleContactSubmit(e) {
    e.preventDefault();
    const btn = document.getElementById('contact-submit-btn');
    btn.disabled = true;
    btn.innerText = 'Transmitting to Concierge...';

    const payload = {
        name: document.getElementById('contact_name').value.trim(),
        phone: document.getElementById('contact_phone').value.trim(),
        email: document.getElementById('contact_email').value.trim(),
        subject: document.getElementById('contact_subject').value,
        message: document.getElementById('contact_message').value.trim()
    };

    try {
        const res = await fetch('api/contact.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
            document.getElementById('contact-form').reset();
        } else {
            showToast(data.message || 'Error sending inquiry', 'error');
        }
    } catch(err) {
        showToast('Error transmitting message', 'error');
    } finally {
        btn.disabled = false;
        btn.innerText = '✦ Send Concierge Request ✦';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
