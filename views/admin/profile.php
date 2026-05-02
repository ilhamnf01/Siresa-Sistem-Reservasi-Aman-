<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | SIRESA</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>👤 Profil Pengguna</h1>
            <nav>
                <?php if ($_SESSION['role'] === 'pelanggan'): ?>
                    <a href="<?php echo BASE_URL; ?>dashboard" class="nav-link">🏠 Beranda</a>
                    <a href="<?php echo BASE_URL; ?>availability" class="nav-link">🔍 Cek Ketersediaan</a>
                    <a href="<?php echo BASE_URL; ?>history" class="nav-link">📋 Riwayat</a>
                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <a href="<?php echo BASE_URL; ?>dashboard" class="nav-link">📋 Kelola Reservasi</a>
                    <a href="<?php echo BASE_URL; ?>availability" class="nav-link">🔍 Cek Ketersediaan</a>
                <?php elseif ($_SESSION['role'] === 'auditor'): ?>
                    <a href="<?php echo BASE_URL; ?>auditor" class="nav-link">📊 Dashboard</a>
                    <a href="<?php echo BASE_URL; ?>availability" class="nav-link">🔍 Cek Ketersediaan</a>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>logout" class="nav-link logout">🚪 Logout</a>
            </nav>
        </header>

        <main>
            <?php if (!empty($flash)): ?>
                <div class="flash-message flash-<?php echo $flash['type']; ?>">
                    <span><?php echo htmlspecialchars($flash['message']); ?></span>
                    <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            <?php endif; ?>

            <div class="profile-wrapper">
                <div class="profile-info">
                    <h2>Informasi Profil</h2>
                    
                    <div class="user-item">
                        <label>👤 Username</label>
                        <value><?php echo htmlspecialchars($user['username']); ?></value>
                    </div>

                    <div class="user-item">
                        <label>📧 Email</label>
                        <value><?php echo htmlspecialchars($user['email']); ?></value>
                    </div>

                    <div class="user-item">
                        <label>🔐 Role/Peran</label>
                        <value>
                            <?php 
                            $role_display = [
                                'admin' => 'Administrator 👨‍💼',
                                'pelanggan' => 'Pelanggan 👤',
                                'auditor' => 'Auditor 📊'
                            ];
                            echo htmlspecialchars($role_display[$user['role']] ?? $user['role']);
                            ?>
                        </value>
                    </div>
                </div>

                <div class="profile-photo">
                    <h2>Foto Profil</h2>
                    <div style="text-align: center;">
                        <?php if (!empty($user['foto_profil'])): ?>
                            <img src="<?php echo rtrim(PROFILE_UPLOAD_URL, '/'); ?>/<?php echo htmlspecialchars($user['foto_profil']); ?>" alt="Foto Profil">
                        <?php else: ?>
                            <div style="width: 200px; height: 200px; border-radius: 50%; background: #f0f0f0; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 80px;">
                                👤
                            </div>
                        <?php endif; ?>
                    </div>

                    <form method="post" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>profile" class="form-container">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                        <div class="form-group">
                            <label>Pilih Foto (JPEG/PNG)</label>
                            <input type="file" name="foto" accept="image/png,image/jpeg" required>
                        </div>
                        <button type="submit" class="btn-primary">💾 Simpan Foto</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <script src="<?php echo BASE_URL; ?>public/assets/js/script.js"></script>
</body>
</html>
