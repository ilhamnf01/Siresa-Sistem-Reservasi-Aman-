<?php
class UserModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT * FROM users WHERE email = :email LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id_user): ?array
    {
        $sql = 'SELECT * FROM users WHERE id_user = :id_user LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_user' => $id_user]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function updateFoto(int $id_user, array $file): bool
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file['type'], $allowed, true)) {
            return false;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return false;
        }

        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', basename($file['name']));
        $targetFilePath = PROFILE_UPLOAD_DIR . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $targetFilePath)) {
            return false;
        }

        $sql = 'UPDATE users SET foto_profil = :foto WHERE id_user = :id_user';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['foto' => $fileName, 'id_user' => $id_user]);
    }
}
