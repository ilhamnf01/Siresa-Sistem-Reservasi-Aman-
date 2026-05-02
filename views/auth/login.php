<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIRESA</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-bg">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-brand">
                <div class="brand-icon">📅</div>
                <h1>SIRESA</h1>
                <p class="brand-tagline">Sistem Reservasi Aman</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error animate-shake">
                    <span class="alert-icon">⚠️</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo BASE_URL; ?>login" class="login-form" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                <div class="input-group">
                    <input type="email" id="email" name="email" required placeholder=" " autocomplete="email">
                    <label for="email">📧 Email</label>
                    <div class="input-line"></div>
                </div>

                <div class="input-group">
                    <input type="password" id="password" name="password" required placeholder=" " autocomplete="current-password">
                    <label for="password">🔐 Password</label>
                    <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
                    <div class="input-line"></div>
                </div>

                <button type="submit" class="btn-login-modern" id="loginBtn">
                    <span class="btn-text">Masuk Sekarang</span>
                    <span class="btn-loader" style="display:none;">
                        <span class="spinner"></span> Memuat...
                    </span>
                </button>
            </form>

            <div class="login-footer">
                <p>Demo Account:</p>
                <div class="demo-accounts">
                    <span class="demo-badge" title="admin@siresa.local / password">👨‍💼 Admin</span>
                    <span class="demo-badge" title="customer@siresa.local / password">👤 Customer</span>
                    <span class="demo-badge" title="auditor@siresa.local / password">📊 Auditor</span>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo BASE_URL; ?>public/assets/js/script.js"></script>
</body>
</html>
