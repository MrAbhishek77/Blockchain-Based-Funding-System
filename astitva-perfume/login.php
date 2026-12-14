<?php
/**
 * Astitva Perfumes - Login & Privilege Registration Portal
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Privilege Member Sign In & Registration';
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-padding">
    <div class="container" style="max-width: 520px;">
        <div style="background:var(--bg-card); border:1px solid var(--border-gold); border-radius:var(--radius-md); padding:40px; box-shadow:var(--shadow-luxury);">
            <!-- Tabs -->
            <div style="display:flex; border-bottom:1px solid var(--border-subtle); margin-bottom:32px;">
                <button type="button" id="tab-login-btn" class="auth-tab-btn active" onclick="switchAuthTab('login')">
                    Privilege Sign In
                </button>
                <button type="button" id="tab-register-btn" class="auth-tab-btn" onclick="switchAuthTab('register')">
                    Create Membership
                </button>
            </div>

            <!-- Login Form -->
            <form id="login-form" onsubmit="handleAuthLogin(event)">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="login_email" class="form-control" required placeholder="client@example.com" value="customer@example.com">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="login_password" class="form-control" required placeholder="••••••••" value="Customer@123">
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; font-size:0.75rem; color:var(--text-muted);">
                    <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                        <input type="checkbox" checked accent-color="var(--gold-primary)"> Remember my session
                    </label>
                    <a href="#" onclick="showToast('Password recovery link dispatched to your email'); return false;" style="color:var(--gold-light);">Forgot Password?</a>
                </div>

                <button type="submit" id="login-btn" class="btn-gold" style="width:100%; padding:14px;">
                    ✦ Sign In to Astitva ✦
                </button>

                <div style="margin-top:20px; text-align:center; font-size:0.8rem; color:var(--text-muted);">
                    <small>Default test account: <code>customer@example.com</code> / <code>Customer@123</code></small>
                </div>
            </form>

            <!-- Registration Form -->
            <form id="register-form" style="display:none;" onsubmit="handleAuthRegister(event)">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="reg_name" class="form-control" required placeholder="e.g. Princess Tara">
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="reg_email" class="form-control" required placeholder="client@example.com">
                </div>

                <div class="form-group">
                    <label>Phone / WhatsApp Number</label>
                    <input type="tel" id="reg_phone" class="form-control" placeholder="+91 98200 12345">
                </div>

                <div class="form-group">
                    <label>Password (Min. 6 characters)</label>
                    <input type="password" id="reg_password" class="form-control" required placeholder="••••••••">
                </div>

                <button type="submit" id="reg-btn" class="btn-gold" style="width:100%; padding:14px; margin-top:10px;">
                    ✦ Complete Privilege Membership ✦
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.auth-tab-btn {
    flex: 1;
    background: none;
    border: none;
    padding: 12px;
    font-size: 0.85rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    cursor: pointer;
    font-weight: 600;
    position: relative;
    transition: var(--transition);
}
.auth-tab-btn.active {
    color: var(--gold-light);
}
.auth-tab-btn.active::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--gold-primary);
}
</style>

<script>
function switchAuthTab(tab) {
    const loginForm = document.getElementById('login-form');
    const regForm = document.getElementById('register-form');
    const loginTab = document.getElementById('tab-login-btn');
    const regTab = document.getElementById('tab-register-btn');

    if (tab === 'login') {
        loginForm.style.display = 'block';
        regForm.style.display = 'none';
        loginTab.classList.add('active');
        regTab.classList.remove('active');
    } else {
        loginForm.style.display = 'none';
        regForm.style.display = 'block';
        loginTab.classList.remove('active');
        regTab.classList.add('active');
    }
}

async function handleAuthLogin(e) {
    e.preventDefault();
    const btn = document.getElementById('login-btn');
    btn.disabled = true;
    btn.innerText = 'Authenticating Credentials...';

    const payload = {
        action: 'login',
        email: document.getElementById('login_email').value.trim(),
        password: document.getElementById('login_password').value
    };

    try {
        const res = await fetch('api/auth.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
            setTimeout(() => {
                window.location.href = 'account.php';
            }, 600);
        } else {
            showToast(data.message || 'Invalid login details', 'error');
            btn.disabled = false;
            btn.innerText = '✦ Sign In to Astitva ✦';
        }
    } catch(err) {
        showToast('Authentication network error', 'error');
        btn.disabled = false;
        btn.innerText = '✦ Sign In to Astitva ✦';
    }
}

async function handleAuthRegister(e) {
    e.preventDefault();
    const btn = document.getElementById('reg-btn');
    btn.disabled = true;
    btn.innerText = 'Forging Membership...';

    const payload = {
        action: 'register',
        name: document.getElementById('reg_name').value.trim(),
        email: document.getElementById('reg_email').value.trim(),
        phone: document.getElementById('reg_phone').value.trim(),
        password: document.getElementById('reg_password').value
    };

    try {
        const res = await fetch('api/auth.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
            setTimeout(() => {
                window.location.href = 'account.php';
            }, 600);
        } else {
            showToast(data.message || 'Registration failed', 'error');
            btn.disabled = false;
            btn.innerText = '✦ Complete Privilege Membership ✦';
        }
    } catch(err) {
        showToast('Registration network error', 'error');
        btn.disabled = false;
        btn.innerText = '✦ Complete Privilege Membership ✦';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
