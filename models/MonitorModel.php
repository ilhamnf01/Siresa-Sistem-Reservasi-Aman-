<?php
class MonitorModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAssetStatusToday(): array
    {
        $sql = 'SELECT a.nama_asset,
                       COALESCE((SELECT status
                                 FROM reservations r2
                                 WHERE r2.id_asset = a.id_asset
                                   AND r2.tgl_reservasi = CURDATE()
                                 ORDER BY r2.id_res DESC
                                 LIMIT 1), "available") AS status_saat_ini
                FROM assets a';
        return $this->db->query($sql)->fetchAll();
    }

    public function getWeeklyBookingTrend(): array
    {
        $sql = 'SELECT DATE(created_at) AS tanggal, COUNT(*) AS jumlah
                FROM reservations
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY DATE(created_at)
                ORDER BY DATE(created_at)';
        return $this->db->query($sql)->fetchAll();
    }

    public function getMonthlyBookingTrend(): array
    {
        $sql = 'SELECT DATE_FORMAT(created_at, "%Y-%m") AS bulan, COUNT(*) AS jumlah
                FROM reservations
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
                GROUP BY DATE_FORMAT(created_at, "%Y-%m")
                ORDER BY DATE_FORMAT(created_at, "%Y-%m")';
        return $this->db->query($sql)->fetchAll();
    }
}
