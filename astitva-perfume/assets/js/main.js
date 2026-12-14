/**
 * Astitva Perfumes - Main Client-Side Controller
 * Handles Navigation, Slide-out Cart Drawer, Toast Alerts, and Quick Bag Actions
 */

document.addEventListener('DOMContentLoaded', () => {
    initCartDrawer();
    initMobileNav();
});

// Toast Notification Manager
function showToast(message, type = 'success') {
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    const icon = type === 'success' ? '✦' : '⚠';
    toast.innerHTML = `<span style="color:var(--gold-primary); font-size:1.1rem;">${icon}</span> <span>${message}</span>`;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// Cart Drawer Operations
function initCartDrawer() {
    const triggers = document.querySelectorAll('.cart-drawer-trigger');
    const overlay = document.querySelector('.cart-drawer-overlay');
    const closeBtn = document.querySelector('.cart-drawer-close');

    triggers.forEach(t => {
        t.addEventListener('click', (e) => {
            e.preventDefault();
            openCartDrawer();
        });
    });

    if (overlay) {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                closeCartDrawer();
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeCartDrawer);
    }
}

function openCartDrawer() {
    const overlay = document.querySelector('.cart-drawer-overlay');
    if (overlay) {
        overlay.classList.add('active');
        refreshCartUI();
    }
}

function closeCartDrawer() {
    const overlay = document.querySelector('.cart-drawer-overlay');
    if (overlay) {
        overlay.classList.remove('active');
    }
}

// Add to Cart via API
async function addToBag(productId, size = '100ml Flacon', quantity = 1) {
    try {
        const res = await fetch('api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'add',
                product_id: productId,
                size: size,
                quantity: quantity
            })
        });

        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
            updateCartBadges(data.cart_count);
            openCartDrawer();
        } else {
            showToast(data.message || 'Could not add to bag', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('Connection error adding to bag', 'error');
    }
}

// Refresh Cart Drawer Content
async function refreshCartUI() {
    const container = document.querySelector('.cart-drawer-body-items');
    const subtotalEl = document.querySelector('.cart-drawer-subtotal');
    const grandTotalEl = document.querySelector('.cart-drawer-grandtotal');
    const shippingEl = document.querySelector('.cart-drawer-shipping');
    const shippingProgressEl = document.querySelector('.shipping-progress-fill');
    const shippingNoticeEl = document.querySelector('.free-shipping-bar-text');

    if (!container) return;

    container.innerHTML = '<div style="text-align:center; padding:30px; color:var(--text-muted);">Summoning your fragrance collection...</div>';

    try {
        const res = await fetch('api/cart.php');
        const data = await res.json();

        if (data.status === 'success') {
            updateCartBadges(data.totals.items_count);

            if (data.items.length === 0) {
                container.innerHTML = `
                    <div style="text-align:center; padding: 60px 20px; color:var(--text-muted);">
                        <div style="font-size: 2.5rem; margin-bottom: 12px; color:var(--gold-primary);">🪞</div>
                        <h4 style="font-family:var(--font-serif); font-size:1.3rem; color:#fff; margin-bottom:8px;">Your Bag is Empty</h4>
                        <p style="font-size:0.85rem; margin-bottom:20px;">Explore the artisanal flacons and discover your signature aura.</p>
                        <a href="shop.php" class="btn-outline-gold btn-sm">Explore Collection</a>
                    </div>
                `;
                if (subtotalEl) subtotalEl.textContent = '₹0.00';
                if (grandTotalEl) grandTotalEl.textContent = '₹0.00';
                if (shippingEl) shippingEl.textContent = '₹0.00';
                return;
            }

            let html = '';
            data.items.forEach(item => {
                html += `
                    <div class="cart-item">
                        <img src="${item.image}" alt="${item.name}" class="cart-item-img">
                        <div class="cart-item-details">
                            <h4 class="cart-item-title">${item.name}</h4>
                            <div class="cart-item-size">${item.size} • ${item.concentration}</div>
                            <div class="cart-item-price">${item.formatted_price}</div>
                            <div class="cart-item-qty">
                                <button class="qty-btn" onclick="updateBagItem('${item.item_key}', ${item.quantity - 1})">−</button>
                                <span class="qty-input">${item.quantity}</span>
                                <button class="qty-btn" onclick="updateBagItem('${item.item_key}', ${item.quantity + 1})">+</button>
                            </div>
                        </div>
                        <button class="cart-item-remove" onclick="removeBagItem('${item.item_key}')" title="Remove Flacon">✕</button>
                    </div>
                `;
            });

            container.innerHTML = html;

            if (subtotalEl) subtotalEl.textContent = '₹' + Number(data.totals.subtotal).toLocaleString('en-IN', {minimumFractionDigits: 2});
            if (grandTotalEl) grandTotalEl.textContent = '₹' + Number(data.totals.grand_total).toLocaleString('en-IN', {minimumFractionDigits: 2});
            if (shippingEl) {
                shippingEl.textContent = data.totals.shipping === 0 ? 'COMPLIMENTARY' : '₹' + Number(data.totals.shipping).toFixed(2);
            }

            // Free Shipping Progress
            if (shippingProgressEl && shippingNoticeEl) {
                const threshold = 3000;
                const current = data.totals.subtotal - data.totals.discount;
                const percent = Math.min(100, Math.round((current / threshold) * 100));
                shippingProgressEl.style.width = percent + '%';

                if (current >= threshold) {
                    shippingNoticeEl.innerHTML = '✦ You have unlocked <strong>Complimentary Express Delivery</strong>';
                } else {
                    const diff = threshold - current;
                    shippingNoticeEl.innerHTML = `Add <strong>₹${diff.toFixed(0)}</strong> more to receive <strong>Free Express Delivery</strong>`;
                }
            }
        }
    } catch (err) {
        console.error(err);
        container.innerHTML = '<p style="color:#ff6b6b; padding:20px;">Could not load shopping bag.</p>';
    }
}

async function updateBagItem(itemKey, qty) {
    try {
        const res = await fetch('api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'update', item_key: itemKey, quantity: qty })
        });
        const data = await res.json();
        if (data.status === 'success') {
            refreshCartUI();
        }
    } catch (err) {
        showToast('Update failed', 'error');
    }
}

async function removeBagItem(itemKey) {
    try {
        const res = await fetch('api/cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'remove', item_key: itemKey })
        });
        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
            refreshCartUI();
        }
    } catch (err) {
        showToast('Removal failed', 'error');
    }
}

function updateCartBadges(count) {
    const badges = document.querySelectorAll('.cart-badge-count');
    badges.forEach(b => {
        b.textContent = count;
        b.style.display = count > 0 ? 'flex' : 'none';
    });
}

function initMobileNav() {
    const toggle = document.querySelector('.mobile-nav-toggle');
    const menu = document.querySelector('.nav-menu');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            menu.classList.toggle('mobile-open');
        });
    }
}
