<?php
/**
 * Model User - representasi tabel `users`.
 */

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function create(string $name, string $email, string $password, string $role = 'user'): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hash,
            'role' => $role,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateLastLogin(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function setRememberToken(int $id, ?string $token): void
    {
        $stmt = $this->db->prepare('UPDATE users SET remember_token = :token WHERE id = :id');
        $stmt->execute(['token' => $token, 'id' => $id]);
    }

    public function findByRememberToken(string $token): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE remember_token = :token LIMIT 1');
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function createPasswordReset(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare(
            'INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'token' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ]);
        return $token; // token mentah dikirim via email, hash disimpan di DB
    }

    public function findValidReset(string $token): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM password_resets WHERE token = :token AND used = 0 AND expires_at > NOW() LIMIT 1'
        );
        $stmt->execute(['token' => hash('sha256', $token)]);
        $reset = $stmt->fetch();
        return $reset ?: null;
    }

    public function resetPassword(int $userId, string $newPassword, int $resetId): void
    {
        $this->db->beginTransaction();
        try {
            $hash = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare('UPDATE users SET password = :password WHERE id = :id');
            $stmt->execute(['password' => $hash, 'id' => $userId]);

            $stmt = $this->db->prepare('UPDATE password_resets SET used = 1 WHERE id = :id');
            $stmt->execute(['id' => $resetId]);

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
