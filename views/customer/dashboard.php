<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SIRESA</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>🏠 Dashboard Pelanggan</h1>
            <nav>
                <a href="<?php echo BASE_URL; ?>availability" class="nav-link">🔍 Cek Ketersediaan</a>
                <a href="<?php echo BASE_URL; ?>history" class="nav-link">📋 Riwayat</a>
                <a href="<?php echo BASE_URL; ?>profile" class="nav-link">👤 Profil</a>
                <a href="<?php echo BASE_URL; ?>logout" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <main>
            <?php if (!empty($flash)): ?>
                <div class="flash-message flash-<?php echo $flash['type']; ?>">
                    <span><?php echo htmlspecialchars($flash['message']); ?></span>
                    <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            <?php endif; ?>

            <h2 style="color: #667eea; margin-bottom: 20px;">👋 Selamat Datang, <?php echo htmlspecialchars($user['username']); ?>!</h2>

            <!-- Quick Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo htmlspecialchars($stats['total_reservations'] ?? 0); ?></h3>
                    <p>Total Reservasi</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo htmlspecialchars($stats['approved'] ?? 0); ?></h3>
                    <p>Disetujui</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo htmlspecialchars($stats['pending'] ?? 0); ?></h3>
                    <p>Menunggu</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo htmlspecialchars($stats['cancelled'] ?? 0); ?></h3>
                    <p>Dibatalkan</p>
                </div>
            </div>

            <!-- Recent Reservations -->
            <div class="card">
                <h2>📅 Reservasi Terbaru</h2>
                <?php if (empty($recent_reservations)): ?>
                    <p style="text-align: center; color: #666;">Belum ada reservasi. <a href="<?php echo BASE_URL; ?>availability" style="color: #667eea;">Buat reservasi sekarang</a></p>
                <?php else: ?>
                    <div class="table-container">
                        <table class="reservation-table">
                            <thead>
                                <tr>
                                    <th>🏨 Aset</th>
                                    <th>📅 Tanggal</th>
                                    <th>⏰ Waktu</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_reservations as $reservation): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($reservation['nama_asset']); ?></td>
                                        <td><?php echo htmlspecialchars($reservation['tgl_reservasi']); ?></td>
                                        <td><?php echo htmlspecialchars($reservation['jam_mulai']) . ' - ' . htmlspecialchars($reservation['jam_selesai']); ?></td>
                                        <td>
                                            <span class="status status-<?php echo $reservation['status']; ?>">
                                                <?php echo htmlspecialchars($reservation['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h2>⚡ Aksi Cepat</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <a href="<?php echo BASE_URL; ?>availability" style="display: block; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="font-size: 32px; margin-bottom: 10px;">🔍</div>
                        <div style="font-weight: bold;">Cek Ketersediaan</div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>history" style="display: block; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="font-size: 32px; margin-bottom: 10px;">📋</div>
                        <div style="font-weight: bold;">Lihat Riwayat</div>
                    </a>
                    <a href="<?php echo BASE_URL; ?>profile" style="display: block; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; text-decoration: none; text-align: center; transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                        <div style="font-size: 32px; margin-bottom: 10px;">👤</div>
                        <div style="font-weight: bold;">Edit Profil</div>
                    </a>
                </div>
            </div>
        </main>
    </div>
    <script src="<?php echo BASE_URL; ?>public/assets/js/script.js"></script>
</body>
</html>