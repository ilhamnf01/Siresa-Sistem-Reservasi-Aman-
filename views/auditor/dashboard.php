<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Auditor | SIRESA</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>📊 Dashboard Auditor</h1>
            <nav>
                <a href="<?php echo BASE_URL; ?>availability" class="nav-link">🔍 Cek Ketersediaan</a>
                <a href="<?php echo BASE_URL; ?>profile" class="nav-link">👤 Profil</a>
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

            <!-- Ringkasan Hari Ini -->
            <h2 style="color: #667eea; margin-bottom: 20px;">📅 Ringkasan Hari Ini</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo htmlspecialchars($today); ?></h3>
                    <p>Booking Hari Ini</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo htmlspecialchars($cancelled); ?></h3>
                    <p>Pembatalan Hari Ini</p>
                </div>
            </div>

            <!-- Status Aset -->
            <div class="card">
                <h2>🏨 Status Aset Saat Ini</h2>
                <div class="table-container">
                    <table class="reservation-table">
                        <thead>
                            <tr>
                                <th>Nama Aset</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($status_assets as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['nama_asset']); ?></td>
                                    <td>
                                        <span class="status status-<?php echo strtolower(str_replace(' ', '-', $item['status_saat_ini'])); ?>">
                                            <?php echo htmlspecialchars($item['status_saat_ini']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tren Booking -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
                
                <!-- Tren Mingguan -->
                <div class="card">
                    <h2>📈 Tren Booking Mingguan</h2>
                    <div class="trend-container">
                        <ul class="trend-list">
                            <?php foreach ($trend_weekly as $row): ?>
                                <li class="trend-item">
                                    <span class="trend-date">📅 <?php echo htmlspecialchars($row['tanggal']); ?></span>
                                    <span class="trend-count">📊 <?php echo htmlspecialchars($row['jumlah']); ?> booking</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Tren Bulanan -->
                <div class="card">
                    <h2>📊 Tren Booking Bulanan</h2>
                    <div class="trend-container">
                        <ul class="trend-list">
                            <?php foreach ($trend_monthly as $row): ?>
                                <li class="trend-item">
                                    <span class="trend-date">📆 <?php echo htmlspecialchars($row['bulan']); ?></span>
                                    <span class="trend-count">📊 <?php echo htmlspecialchars($row['jumlah']); ?> booking</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Log Audit -->
            <div class="card">
                <h2>📋 Log Audit Reservasi</h2>
                <div class="table-container">
                    <table class="reservation-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemesan</th>
                                <th>Aset</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Status</th>
                                <th>Admin Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($audit_logs)): ?>
                                <?php foreach ($audit_logs as $log): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($log['id_res']); ?></td>
                                        <td><?php echo htmlspecialchars($log['pemesan']); ?></td>
                                        <td><?php echo htmlspecialchars($log['nama_asset']); ?></td>
                                        <td><?php echo htmlspecialchars($log['tgl_reservasi']); ?></td>
                                        <td><?php echo htmlspecialchars($log['jam_mulai']) . ' - ' . htmlspecialchars($log['jam_selesai']); ?></td>
                                        <td>
                                            <span class="status status-<?php echo $log['status']; ?>">
                                                <?php echo htmlspecialchars($log['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($log['admin_action'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #666;">Belum ada data audit log</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="<?php echo BASE_URL; ?>public/assets/js/script.js"></script>
</body>
</html>
