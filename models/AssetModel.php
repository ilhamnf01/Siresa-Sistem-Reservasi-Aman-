<?php
class AssetModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM assets ORDER BY nama_asset');
        return $stmt->fetchAll();
    }

    public function findById(int $id_asset): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM assets WHERE id_asset = :id_asset LIMIT 1');
        $stmt->execute(['id_asset' => $id_asset]);
        $asset = $stmt->fetch();
        return $asset ?: null;
    }

    public function getAvailableAssetsByDate(string $tgl_reservasi): array
    {
        $sql = 'SELECT a.*,
                       (SELECT COUNT(*) FROM reservations r
                        WHERE r.id_asset = a.id_asset
                          AND r.tgl_reservasi = :tgl_reservasi
                          AND r.status = "approved") AS booked_count
                FROM assets a
                ORDER BY a.nama_asset';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['tgl_reservasi' => $tgl_reservasi]);
        return $stmt->fetchAll();
    }
}
