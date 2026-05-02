<?php
class ReservationModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function checkConflict(int $id_asset, string $tgl_reservasi, string $jam_mulai, string $jam_selesai): bool
    {
        $sql = 'SELECT COUNT(*) AS total FROM reservations
                WHERE id_asset = :id_asset
                  AND tgl_reservasi = :tgl_reservasi
                  AND status = "approved"
                  AND (jam_mulai < :jam_selesai AND jam_selesai > :jam_mulai)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_asset' => $id_asset,
            'tgl_reservasi' => $tgl_reservasi,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
        ]);
        $row = $stmt->fetch();
        return $row && $row['total'] > 0;
    }

    public function createBooking(array $data): bool
    {
        $sql = 'INSERT INTO reservations (id_user, id_asset, tgl_reservasi, jam_mulai, jam_selesai, status, created_at)
                VALUES (:id_user, :id_asset, :tgl_reservasi, :jam_mulai, :jam_selesai, :status, :created_at)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_user' => $data['id_user'],
            'id_asset' => $data['id_asset'],
            'tgl_reservasi' => $data['tgl_reservasi'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function findById(int $id_res): ?array
    {
        $sql = 'SELECT * FROM reservations WHERE id_res = :id_res LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_res' => $id_res]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public function getReservationsByUser(int $id_user): array
    {
        $sql = 'SELECT r.*, a.nama_asset, a.tipe, a.harga_per_slot
                FROM reservations r
                JOIN assets a ON r.id_asset = a.id_asset
                WHERE r.id_user = :id_user
                ORDER BY r.tgl_reservasi DESC, r.jam_mulai DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_user' => $id_user]);
        return $stmt->fetchAll();
    }

    public function getAllReservations(): array
    {
        $sql = 'SELECT r.*, u.username, u.role, a.nama_asset FROM reservations r
                JOIN users u ON r.id_user = u.id_user
                JOIN assets a ON r.id_asset = a.id_asset
                ORDER BY r.created_at DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function updateStatus(int $id_res, string $status, int $approved_by = null): bool
    {
        $sql = 'UPDATE reservations SET status = :status, approved_by = :approved_by, updated_at = :updated_at WHERE id_res = :id_res';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'status' => $status,
            'approved_by' => $approved_by,
            'updated_at' => date('Y-m-d H:i:s'),
            'id_res' => $id_res,
        ]);
    }

    public function getBookedTodayCount(): int
    {
        $sql = 'SELECT COUNT(*) AS total FROM reservations WHERE DATE(created_at) = CURDATE()';
        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function getCancelledTodayCount(): int
    {
        $sql = 'SELECT COUNT(*) AS total FROM reservations WHERE DATE(created_at) = CURDATE() AND status = "cancel"';
        return (int) $this->db->query($sql)->fetchColumn();
    }

    public function getAuditLog(): array
    {
        $sql = 'SELECT r.id_res, r.tgl_reservasi, r.jam_mulai, r.jam_selesai, r.status,
                       u.username AS pemesan, a.nama_asset, u2.username AS admin_action
                FROM reservations r
                LEFT JOIN users u ON r.id_user = u.id_user
                LEFT JOIN assets a ON r.id_asset = a.id_asset
                LEFT JOIN users u2 ON r.approved_by = u2.id_user
                ORDER BY r.created_at DESC LIMIT 50';
        return $this->db->query($sql)->fetchAll();
    }
}
