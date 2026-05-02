<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking | SIRESA</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>📋 Riwayat Reservasi</h1>
            <nav>
                <a href="<?php echo BASE_URL; ?>dashboard" class="nav-link">🏠 Beranda</a>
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

            <?php if (empty($history)): ?>
                <div class="no-reservations">
                    <div class="icon">📭</div>
                    <p>Belum ada riwayat reservasi.</p>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table class="reservation-table">
                        <thead>
                            <tr>
                                <th>🏨 Aset</th>
                                <th>📅 Tanggal</th>
                                <th>⏰ Waktu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($history as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['nama_asset']); ?></td>
                                    <td><?php echo htmlspecialchars($item['tgl_reservasi']); ?></td>
                                    <td><?php echo htmlspecialchars($item['jam_mulai']) . ' - ' . htmlspecialchars($item['jam_selesai']); ?></td>
                                    <td><span class="status status-<?php echo $item['status']; ?>"><?php echo htmlspecialchars($item['status']); ?></span></td>
                                    <td>
                                        <?php if ($item['status'] === 'pending'): ?>
                                            <form method="post" action="<?php echo BASE_URL; ?>cancel-booking" class="action-form" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                                <input type="hidden" name="id_res" value="<?php echo $item['id_res']; ?>">
                                                <button type="submit" class="btn-cancel" style="padding: 6px 12px; font-size: 12px;">✕ Batalkan</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #999; font-size: 12px;">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
    <script src="<?php echo BASE_URL; ?>public/assets/js/script.js"></script>
</body>
</html>
