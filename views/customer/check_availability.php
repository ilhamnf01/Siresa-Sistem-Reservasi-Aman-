<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Ketersediaan | SIRESA</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>🔍 Cek Ketersediaan</h1>
            <nav>
                <?php if ($_SESSION['role'] === 'pelanggan'): ?>
                    <a href="<?php echo BASE_URL; ?>dashboard" class="nav-link">🏠 Beranda</a>
                    <a href="<?php echo BASE_URL; ?>history" class="nav-link">📋 Riwayat</a>
                    <a href="<?php echo BASE_URL; ?>profile" class="nav-link">👤 Profil</a>
                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <a href="<?php echo BASE_URL; ?>dashboard" class="nav-link">📋 Kelola Reservasi</a>
                    <a href="<?php echo BASE_URL; ?>profile" class="nav-link">👤 Profil</a>
                <?php elseif ($_SESSION['role'] === 'auditor'): ?>
                    <a href="<?php echo BASE_URL; ?>auditor" class="nav-link">📊 Dashboard</a>
                    <a href="<?php echo BASE_URL; ?>profile" class="nav-link">👤 Profil</a>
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

            <div class="card">
                <h2>Pilih Tanggal Reservasi</h2>
                <form method="get" action="<?php echo BASE_URL; ?>availability" class="form-container">
                    <div class="form-row">
                        <div class="form-group">
                            <label>📅 Tanggal Reservasi</label>
                            <input type="date" name="tgl_reservasi" value="<?php echo htmlspecialchars($selectedDate); ?>" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn-primary">🔍 Cek Ketersediaan</button>
                </form>
            </div>

            <h2 style="color: #667eea; margin-top: 30px;">📦 Daftar Aset</h2>
            <?php if (empty($assets) && !empty($_GET['tgl_reservasi'])): ?>
                <div class="no-reservations">
                    <div class="icon">📭</div>
                    <p>Tidak ada aset yang tersedia.</p>
                </div>
            <?php elseif (empty($assets)): ?>
                <div class="no-reservations">
                    <div class="icon">📅</div>
                    <p>Silakan pilih tanggal untuk melihat daftar aset.</p>
                </div>
            <?php else: ?>
                <div class="asset-grid">
                    <?php foreach ($assets as $asset): ?>
                        <div class="asset-card">
                            <h3>🏨 <?php echo htmlspecialchars($asset['nama_asset']); ?></h3>
                            <p><strong>Tipe:</strong> <?php echo htmlspecialchars($asset['tipe']); ?></p>
                            <div class="asset-price">Rp <?php echo number_format($asset['harga_per_slot'], 0, ',', '.'); ?>/slot</div>
                            <?php if ((int)$asset['booked_count'] > 0): ?>
                                <p style="font-size: 12px; color: #e67e22;">⚠️ <?php echo (int)$asset['booked_count']; ?> booking aktif hari ini</p>
                            <?php else: ?>
                                <p style="font-size: 12px; color: #27ae60;">✓ Belum ada booking hari ini</p>
                            <?php endif; ?>
                            
                            <?php if ($_SESSION['role'] === 'pelanggan'): ?>
                                <form method="post" action="<?php echo BASE_URL; ?>reserve" onsubmit="return validateBookingForm(this)">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                    <input type="hidden" name="id_asset" value="<?php echo $asset['id_asset']; ?>">
                                    <input type="hidden" name="tgl_reservasi" value="<?php echo htmlspecialchars($selectedDate); ?>">
                                    
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label>⏰ Jam Mulai</label>
                                            <input type="time" name="jam_mulai" required>
                                        </div>
                                        <div class="form-group">
                                            <label>⏰ Jam Selesai</label>
                                            <input type="time" name="jam_selesai" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn-submit">📝 Booking Sekarang</button>
                                </form>
                            <?php else: ?>
                                <div style="margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 12px; color: #666;">
                                    💡 Hanya pelanggan yang dapat melakukan booking
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
    <script src="<?php echo BASE_URL; ?>public/assets/js/script.js"></script>
</body>
</html>
