<?php
/**
 * Model Category - kategori uang masuk & uang keluar.
 * Kategori dengan user_id NULL adalah kategori default (global, dibuat sistem).
 */

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** Ambil kategori milik user + kategori default, difilter berdasarkan tipe. */
    public function allForUser(int $userId, ?string $type = null): array
    {
        $sql = 'SELECT * FROM categories WHERE (user_id = :user_id OR user_id IS NULL)';
        $params = ['user_id' => $userId];
        if ($type) {
            $sql .= ' AND type = :type';
            $params['type'] = $type;
        }
        $sql .= ' ORDER BY is_default DESC, name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $userId, string $name, string $type, string $icon, string $color): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (user_id, name, type, icon, color) VALUES (:user_id, :name, :type, :icon, :color)'
        );
        $stmt->execute(['user_id' => $userId, 'name' => $name, 'type' => $type, 'icon' => $icon, 'color' => $color]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, string $name, string $icon, string $color): bool
    {
        // Hanya pemilik kategori (bukan default) yang bisa mengubah
        $stmt = $this->db->prepare(
            'UPDATE categories SET name = :name, icon = :icon, color = :color
             WHERE id = :id AND user_id = :user_id AND is_default = 0'
        );
        $stmt->execute(['name' => $name, 'icon' => $icon, 'color' => $color, 'id' => $id, 'user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }

    /** Hapus kategori milik user. Melempar PDOException jika masih dipakai transaksi (FK RESTRICT). */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id AND user_id = :user_id AND is_default = 0');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function isOwnedByUser(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM categories WHERE id = :id AND (user_id = :user_id OR user_id IS NULL)');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        return (bool) $stmt->fetch();
    }

    public function countByType(int $userId, string $type): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM categories WHERE (user_id = :user_id OR user_id IS NULL) AND type = :type'
        );
        $stmt->execute(['user_id' => $userId, 'type' => $type]);
        return (int) $stmt->fetchColumn();
    }
}
