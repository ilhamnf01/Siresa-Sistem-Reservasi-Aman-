<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi | SIRESA</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>public/assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>📋 Kelola Reservasi</h1>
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

            <?php if (empty($reservations)): ?>
                <div class="no-reservations">
                    <div class="icon">📅</div>
                    <p>Tidak ada reservasi saat ini.</p>
                </div>
            <?php else: ?>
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
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($reservation['id_res']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['username']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['nama_asset']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['tgl_reservasi']); ?></td>
                                    <td><?php echo htmlspecialchars($reservation['jam_mulai']) . ' - ' . htmlspecialchars($reservation['jam_selesai']); ?></td>
                                    <td><span class="status status-<?php echo $reservation['status']; ?>"><?php echo htmlspecialchars($reservation['status']); ?></span></td>
                                    <td class="actions" data-res-id="<?php echo $reservation['id_res']; ?>">
                                        <?php if ($reservation['status'] === 'pending'): ?>
                                            <form method="post" action="<?php echo BASE_URL; ?>approve" class="action-form ajax-form" data-action="approve">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                                <input type="hidden" name="id_res" value="<?php echo $reservation['id_res']; ?>">
                                                <button type="submit" class="btn-approve">✓ Approve</button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($reservation['status'] !== 'cancel'): ?>
                                            <form method="post" action="<?php echo BASE_URL; ?>cancel" class="action-form ajax-form" data-action="cancel">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                                <input type="hidden" name="id_res" value="<?php echo $reservation['id_res']; ?>">
                                                <button type="submit" class="btn-cancel">✕ Cancel</button>
                                            </form>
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
