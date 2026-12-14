<?php
/**
 * Astitva Perfumes - Admin Login Portal
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if (isAdmin()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $db = Database::getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email AND role = 'admin'");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        loginUser($user);
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid admin credentials or unauthorized account level';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Salon Control — Astitva Perfumes</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="display:flex; align-items:center; justify-content:center; min-height:100vh; background:#08090b;">

    <div style="background:#111218; border:1px solid var(--border-gold); padding:40px; border-radius:var(--radius-md); width:100%; max-width:440px; box-shadow:var(--shadow-luxury);">
        <div style="text-align:center; margin-bottom:28px;">
            <div style="font-size:1.8rem; color:var(--gold-primary);">✦</div>
            <h2 style="font-family:var(--font-serif); font-size:1.8rem; letter-spacing:0.15em; text-transform:uppercase; color:#fff;">ASTITVA</h2>
            <div style="font-size:0.75rem; letter-spacing:0.25em; text-transform:uppercase; color:var(--gold-light);">Maison Concierge & Administration</div>
        </div>

        <?php if ($error): ?>
            <div style="background:rgba(255,107,107,0.15); border:1px solid #ff6b6b; color:#ff6b6b; padding:12px; border-radius:4px; font-size:0.85rem; margin-bottom:20px;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Admin Access Email</label>
                <input type="email" name="email" class="form-control" required value="admin@astitvaperfumes.com">
            </div>

            <div class="form-group">
                <label>Master Security Key / Password</label>
                <input type="password" name="password" class="form-control" required value="Admin@12345">
            </div>

            <button type="submit" class="btn-gold" style="width:100%; padding:14px; margin-top:8px;">
                Authenticate & Enter Salon Control
            </button>
        </form>

        <div style="text-align:center; margin-top:24px;">
            <a href="../index.php" style="font-size:0.8rem; color:var(--text-muted); text-decoration:underline;">← Return to Main Boutique Store</a>
        </div>
    </div>

</body>
</html>
