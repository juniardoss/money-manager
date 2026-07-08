<?php
/** Model Reminder - tabel `bill_reminders` (Pengingat Tagihan). */

class Reminder
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function allForUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM bill_reminders WHERE user_id = :user_id ORDER BY due_date ASC');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /** Tagihan yang jatuh tempo dalam N hari ke depan dan belum lunas (untuk notifikasi). */
    public function upcoming(int $userId, int $days = 7): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM bill_reminders
             WHERE user_id = :user_id AND is_paid = 0
               AND due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)
             ORDER BY due_date ASC'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(int $userId, string $title, ?float $amount, string $dueDate, string $repeat, ?string $notes): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO bill_reminders (user_id, title, amount, due_date, repeat_type, notes)
             VALUES (:user_id, :title, :amount, :due_date, :repeat_type, :notes)'
        );
        $stmt->execute([
            'user_id' => $userId, 'title' => $title, 'amount' => $amount,
            'due_date' => $dueDate, 'repeat_type' => $repeat, 'notes' => $notes,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $userId, string $title, ?float $amount, string $dueDate, string $repeat, ?string $notes, bool $isPaid): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE bill_reminders SET title = :title, amount = :amount, due_date = :due_date,
                repeat_type = :repeat_type, notes = :notes, is_paid = :is_paid
             WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            'title' => $title, 'amount' => $amount, 'due_date' => $dueDate, 'repeat_type' => $repeat,
            'notes' => $notes, 'is_paid' => $isPaid ? 1 : 0, 'id' => $id, 'user_id' => $userId,
        ]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM bill_reminders WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }
}
