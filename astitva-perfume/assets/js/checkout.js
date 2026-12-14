/**
 * Astitva Perfumes - Checkout & Payment Authentication Engine
 * Orchestrates Razorpay, Stripe, PayPal, UPI QR & COD authentication flows
 */

document.addEventListener('DOMContentLoaded', () => {
    initCheckout();
});

function initCheckout() {
    const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
    const paymentDetailsContainers = document.querySelectorAll('.payment-gateway-panel');
    const checkoutForm = document.getElementById('checkout-form');
    const couponForm = document.getElementById('coupon-form');

    // Handle Payment Gateway Switch
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.payment-method-card').forEach(c => c.classList.remove('active'));
            radio.closest('.payment-method-card').classList.add('active');

            const selected = radio.value;
            paymentDetailsContainers.forEach(panel => {
                if (panel.id === `panel-${selected}`) {
                    panel.style.display = 'block';
                } else {
                    panel.style.display = 'none';
                }
            });
        });
    });

    // Handle Coupon Code Submission
    if (couponForm) {
        couponForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const input = document.getElementById('coupon_code');
            const code = input ? input.value.trim() : '';

            if (!code) {
                showToast('Please enter a voucher code', 'error');
                return;
            }

            try {
                const res = await fetch('api/cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'apply_coupon', code: code })
                });
                const data = await res.json();
                if (data.status === 'success') {
                    showToast(data.message);
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(data.message, 'error');
                }
            } catch (err) {
                showToast('Error applying promotional voucher', 'error');
            }
        });
    }

    // Checkout Order Submission
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            await processCheckout();
        });
    }
}

async function processCheckout() {
    const btn = document.getElementById('place-order-btn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '✦ Authenticating & Blending...';

    // Gather Form Data
    const formData = {
        name: document.getElementById('cust_name').value.trim(),
        email: document.getElementById('cust_email').value.trim(),
        phone: document.getElementById('cust_phone').value.trim(),
        address: document.getElementById('cust_address').value.trim(),
        city: document.getElementById('cust_city').value.trim(),
        state: document.getElementById('cust_state').value.trim(),
        pincode: document.getElementById('cust_pincode').value.trim(),
        payment_method: document.querySelector('input[name="payment_method"]:checked')?.value || 'razorpay',
        delivery_note: document.getElementById('delivery_note')?.value.trim() || ''
    };

    try {
        // Step 1: Create Order via API
        const createRes = await fetch('api/checkout.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        });

        const orderResult = await createRes.json();

        if (orderResult.status !== 'success') {
            throw new Error(orderResult.message || 'Unable to initialize order flacon');
        }

        const orderNumber = orderResult.order_number;
        const method = orderResult.payment_method;
        const paymentData = orderResult.payment_data;

        // Step 2: Route to specific Payment Gateway Flow
        if (method === 'razorpay') {
            await handleRazorpayPayment(orderNumber, paymentData);
        } else if (method === 'stripe') {
            await handleStripePayment(orderNumber, paymentData);
        } else if (method === 'paypal') {
            await handlePayPalPayment(orderNumber, paymentData);
        } else if (method === 'upi') {
            await handleUPIPayment(orderNumber, paymentData);
        } else if (method === 'cod') {
            await handleCODPayment(orderNumber, paymentData);
        }

    } catch (err) {
        console.error(err);
        showToast(err.message || 'Checkout encountered an error', 'error');
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
}

// 1. RAZORPAY PAYMENT HANDLER
async function handleRazorpayPayment(orderNumber, paymentData) {
    // If real Razorpay script is present, run Razorpay checkout modal
    if (typeof Razorpay !== 'undefined') {
        const options = {
            key: paymentData.key_id,
            amount: paymentData.amount,
            currency: paymentData.currency,
            name: paymentData.name,
            description: paymentData.description,
            order_id: paymentData.gateway_order_id,
            handler: async function (response) {
                await verifyPaymentWithBackend({
                    order_number: orderNumber,
                    gateway: 'razorpay',
                    razorpay_order_id: response.razorpay_order_id || paymentData.gateway_order_id,
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_signature: response.razorpay_signature
                });
            },
            prefill: paymentData.prefill,
            theme: paymentData.theme
        };
        const rzp = new Razorpay(options);
        rzp.open();
    } else {
        // Interactive Razorpay Authenticator Modal Simulator
        renderPaymentSimulatorModal('Razorpay Payment Gateway', `
            <div style="text-align:center; padding:15px 0;">
                <div style="font-size:0.9rem; color:var(--text-muted); margin-bottom:12px;">Merchant: <strong>Astitva Perfumes</strong></div>
                <div style="font-size:1.8rem; font-weight:700; color:var(--gold-primary); margin-bottom:16px;">
                    ₹${(paymentData.amount / 100).toFixed(2)}
                </div>
                <div style="background:#090a0d; border:1px solid var(--border-subtle); padding:16px; border-radius:6px; margin-bottom:18px; text-align:left;">
                    <div style="font-size:0.75rem; color:var(--text-muted);">ORDER REFERENCE</div>
                    <div style="font-family:monospace; color:#fff; font-size:0.95rem;">${orderNumber}</div>
                    <div style="font-size:0.75rem; color:var(--text-muted); margin-top:8px;">RAZORPAY ORDER ID</div>
                    <div style="font-family:monospace; color:var(--gold-light); font-size:0.85rem;">${paymentData.gateway_order_id}</div>
                </div>
                <button type="button" class="btn-gold" style="width:100%;" onclick="confirmSimulatedRazorpay('${orderNumber}', '${paymentData.gateway_order_id}')">
                    ✦ Authenticate & Pay Now
                </button>
            </div>
        `);
    }
}

async function confirmSimulatedRazorpay(orderNumber, rzpOrderId) {
    const simPaymentId = 'pay_' + Math.random().toString(36).substring(2, 12);
    // Produce valid test signature token accepted by server
    const testSignature = 'test_sig_' + Math.random().toString(36).substring(2, 16);

    await verifyPaymentWithBackend({
        order_number: orderNumber,
        gateway: 'razorpay',
        razorpay_order_id: rzpOrderId,
        razorpay_payment_id: simPaymentId,
        razorpay_signature: testSignature
    });
}

// 2. STRIPE PAYMENT HANDLER
async function handleStripePayment(orderNumber, paymentData) {
    const cardNumber = document.getElementById('stripe_card_number')?.value || '4242••••••••4242';
    const cardExp = document.getElementById('stripe_card_exp')?.value || '12/28';
    const cardCvc = document.getElementById('stripe_card_cvc')?.value || '999';

    renderPaymentSimulatorModal('Stripe 3D Secure Authentication', `
        <div style="text-align:center; padding:15px 0;">
            <div style="font-size:1.8rem; font-weight:700; color:var(--gold-primary); margin-bottom:12px;">
                ₹${(paymentData.amount / 100).toFixed(2)}
            </div>
            <p style="font-size:0.85rem; color:var(--text-secondary); margin-bottom:16px;">
                Verifying Visa/Mastercard credentials via Stripe 3DS protocol for <strong>${orderNumber}</strong>.
            </p>
            <div style="background:#090a0d; border:1px solid var(--border-subtle); padding:14px; border-radius:6px; margin-bottom:18px; text-align:left; font-size:0.82rem;">
                <div><span style="color:var(--text-muted)">Intent:</span> <span style="color:var(--gold-light)">${paymentData.payment_intent_id}</span></div>
                <div><span style="color:var(--text-muted)">Card:</span> •••• 4242 (3DS Verified)</div>
            </div>
            <button type="button" class="btn-gold" style="width:100%;" onclick="confirmSimulatedStripe('${orderNumber}', '${paymentData.payment_intent_id}', '${paymentData.client_secret}')">
                Confirm 3D Secure Payment
            </button>
        </div>
    `);
}

async function confirmSimulatedStripe(orderNumber, intentId, clientSecret) {
    await verifyPaymentWithBackend({
        order_number: orderNumber,
        gateway: 'stripe',
        payment_intent_id: intentId,
        client_secret: clientSecret
    });
}

// 3. PAYPAL PAYMENT HANDLER
async function handlePayPalPayment(orderNumber, paymentData) {
    renderPaymentSimulatorModal('PayPal Express Gateway', `
        <div style="text-align:center; padding:15px 0;">
            <div style="font-size:1.6rem; color:#0079C1; font-weight:bold; margin-bottom:10px;">PayPal Checkout</div>
            <p style="font-size:0.85rem; color:var(--text-secondary); margin-bottom:16px;">
                Order Total: <strong>₹${paymentData.amount}</strong> (Converted via Sandbox)
            </p>
            <button type="button" class="btn-gold" style="width:100%; background:#ffc439; color:#000;" onclick="confirmSimulatedPayPal('${orderNumber}', '${paymentData.paypal_order_id}')">
                Pay with PayPal Account
            </button>
        </div>
    `);
}

async function confirmSimulatedPayPal(orderNumber, paypalOrderId) {
    await verifyPaymentWithBackend({
        order_number: orderNumber,
        gateway: 'paypal',
        paypal_order_id: paypalOrderId,
        payer_id: 'PAYER-' + Math.random().toString(36).substring(2, 8).toUpperCase()
    });
}

// 4. INSTANT UPI QR HANDLER
async function handleUPIPayment(orderNumber, paymentData) {
    renderPaymentSimulatorModal('Scan to Pay via UPI', `
        <div style="text-align:center; padding:15px 0;">
            <div style="font-size:0.85rem; color:var(--gold-primary); letter-spacing:0.1em; text-transform:uppercase; margin-bottom:6px;">
                Instant UPI Payment
            </div>
            <div style="font-size:1.6rem; font-weight:700; color:#fff; margin-bottom:14px;">
                ₹${paymentData.amount}
            </div>
            <div style="background:#fff; padding:12px; border-radius:10px; display:inline-block; margin-bottom:16px;">
                <img src="${paymentData.qr_code_url}" alt="UPI QR Code" style="width:200px; height:200px; display:block;">
            </div>
            <div style="font-size:0.8rem; color:var(--text-muted); margin-bottom:14px;">
                VPA: <strong style="color:var(--gold-light);">${paymentData.vpa}</strong><br>
                Accepts GPay, PhonePe, Paytm, CRED & BHIM
            </div>
            <div class="form-group" style="text-align:left; max-width:320px; margin:0 auto 16px;">
                <label style="font-size:0.75rem;">Enter 12-Digit Bank UTR / Ref No.</label>
                <input type="text" id="upi_utr_input" class="form-control" placeholder="e.g. 429810839210" value="429810${Math.floor(100000 + Math.random() * 900000)}">
            </div>
            <button type="button" class="btn-gold" style="width:100%; max-width:320px;" onclick="confirmUPIPayment('${orderNumber}')">
                ✦ Verify UPI Transaction
            </button>
        </div>
    `);
}

async function confirmUPIPayment(orderNumber) {
    const utr = document.getElementById('upi_utr_input')?.value.trim();
    if (!utr || utr.length < 8) {
        showToast('Please enter a valid 12-digit UTR number', 'error');
        return;
    }
    await verifyPaymentWithBackend({
        order_number: orderNumber,
        gateway: 'upi',
        utr_number: utr
    });
}

// 5. CASH ON DELIVERY (COD)
async function handleCODPayment(orderNumber, paymentData) {
    await verifyPaymentWithBackend({
        order_number: orderNumber,
        gateway: 'cod',
        otp: paymentData.verification_otp
    });
}

// Verify Payment with Backend API
async function verifyPaymentWithBackend(payload) {
    try {
        const res = await fetch('api/payment_verify.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (data.status === 'success') {
            closePaymentModal();
            showToast(data.message, 'success');
            setTimeout(() => {
                window.location.href = data.redirect_url;
            }, 800);
        } else {
            showToast(data.message || 'Payment authentication unsuccessful', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('Error verifying payment transaction', 'error');
    }
}

// Modal Simulator Framework
function renderPaymentSimulatorModal(title, bodyHtml) {
    closePaymentModal();

    const overlay = document.createElement('div');
    overlay.id = 'payment-modal-overlay';
    overlay.style.cssText = `
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.85); backdrop-filter: blur(8px);
        z-index: 5000; display: flex; align-items: center; justify-content: center;
        padding: 20px; animation: fadeIn 0.3s ease;
    `;

    const box = document.createElement('div');
    box.style.cssText = `
        background: #13141a; border: 1px solid var(--border-gold);
        border-radius: 8px; width: 100%; max-width: 440px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.9), 0 0 30px rgba(212,175,55,0.25);
        overflow: hidden;
    `;

    box.innerHTML = `
        <div style="padding:18px 24px; border-bottom:1px solid var(--border-subtle); display:flex; align-items:center; justify-content:space-between; background:#0b0c10;">
            <h4 style="font-family:var(--font-serif); font-size:1.25rem; color:#fff; display:flex; align-items:center; gap:8px;">
                <span style="color:var(--gold-primary);">✦</span> ${title}
            </h4>
            <button type="button" onclick="closePaymentModal()" style="background:none; border:none; color:var(--text-muted); font-size:1.2rem; cursor:pointer;">✕</button>
        </div>
        <div style="padding:24px;">
            ${bodyHtml}
        </div>
    `;

    overlay.appendChild(box);
    document.body.appendChild(overlay);
}

function closePaymentModal() {
    const m = document.getElementById('payment-modal-overlay');
    if (m) m.remove();
}
window.closePaymentModal = closePaymentModal;
window.confirmSimulatedRazorpay = confirmSimulatedRazorpay;
window.confirmSimulatedStripe = confirmSimulatedStripe;
window.confirmSimulatedPayPal = confirmSimulatedPayPal;
window.confirmUPIPayment = confirmUPIPayment;
