<?php
/**
 * Base model untuk transaksi (Income & Expense berbagi struktur & query yang sama,
 * hanya berbeda nama tabel dan nama kolom "pihak" -> source (uang masuk) / destination (uang keluar)).
 */

abstract class BaseTransactionModel
{
    protected PDO $db;
    protected string $table;      // 'income' | 'expenses'
    protected string $partyField; // 'source' | 'destination'

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** Ambil satu transaksi berdasarkan ID, dibatasi scope user jika bukan admin. */
    public function find(int $id, ?int $userId): ?array
    {
        $sql = "SELECT t.*, c.name AS category_name, c.color AS category_color, c.icon AS category_icon
                FROM {$this->table} t
                JOIN categories c ON c.id = t.category_id
                WHERE t.id = :id" . ($userId !== null ? ' AND t.user_id = :user_id' : '');
        $stmt = $this->db->prepare($sql);
        $params = ['id' => $id];
        if ($userId !== null) {
            $params['user_id'] = $userId;
        }
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table}
                (user_id, category_id, transaction_date, amount, {$this->partyField}, description, payment_method, status, proof_file)
                VALUES (:user_id, :category_id, :transaction_date, :amount, :party, :description, :payment_method, :status, :proof_file)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $data['user_id'],
            'category_id' => $data['category_id'],
            'transaction_date' => $data['transaction_date'],
            'amount' => $data['amount'],
            'party' => $data['party'],
            'description' => $data['description'] ?? null,
            'payment_method' => $data['payment_method'],
            'status' => $data['status'],
            'proof_file' => $data['proof_file'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, ?int $userId, array $data): bool
    {
        $sql = "UPDATE {$this->table} SET
                    category_id = :category_id,
                    transaction_date = :transaction_date,
                    amount = :amount,
                    {$this->partyField} = :party,
                    description = :description,
                    payment_method = :payment_method,
                    status = :status" .
                (isset($data['proof_file']) ? ', proof_file = :proof_file' : '') . "
                WHERE id = :id" . ($userId !== null ? ' AND user_id = :user_id' : '');

        $params = [
            'category_id' => $data['category_id'],
            'transaction_date' => $data['transaction_date'],
            'amount' => $data['amount'],
            'party' => $data['party'],
            'description' => $data['description'] ?? null,
            'payment_method' => $data['payment_method'],
            'status' => $data['status'],
            'id' => $id,
        ];
        if (isset($data['proof_file'])) {
            $params['proof_file'] = $data['proof_file'];
        }
        if ($userId !== null) {
            $params['user_id'] = $userId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $id, ?int $userId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id" . ($userId !== null ? ' AND user_id = :user_id' : '');
        $stmt = $this->db->prepare($sql);
        $params = ['id' => $id];
        if ($userId !== null) {
            $params['user_id'] = $userId;
        }
        $stmt->execute($params);
        return $stmt->rowCount() > 0;
    }

    /**
     * Daftar transaksi dengan search, filter, sort, dan pagination.
     * $filters: keyword, category_id, date_from, date_to, min_amount, max_amount, status, sort_by, sort_dir
     */
    public function paginate(?int $userId, array $filters, int $page, int $perPage): array
    {
        [$where, $params] = $this->buildWhere($userId, $filters);

        $allowedSort = ['transaction_date', 'amount', 'created_at'];
        $sortBy = in_array($filters['sort_by'] ?? '', $allowedSort, true) ? $filters['sort_by'] : 'transaction_date';
        $sortDir = strtoupper($filters['sort_dir'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} t JOIN categories c ON c.id = t.category_id $where");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $offset = max(0, ($page - 1) * $perPage);
        $sql = "SELECT t.*, c.name AS category_name, c.color AS category_color, c.icon AS category_icon
                FROM {$this->table} t
                JOIN categories c ON c.id = t.category_id
                $where
                ORDER BY t.$sortBy $sortDir
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage),
        ];
    }

    /** Ambil seluruh baris sesuai filter tanpa pagination (untuk export). */
    public function all(?int $userId, array $filters = []): array
    {
        [$where, $params] = $this->buildWhere($userId, $filters);
        $sql = "SELECT t.*, c.name AS category_name
                FROM {$this->table} t
                JOIN categories c ON c.id = t.category_id
                $where
                ORDER BY t.transaction_date DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    private function buildWhere(?int $userId, array $filters): array
    {
        $conditions = [];
        $params = [];

        if ($userId !== null) {
            $conditions[] = 't.user_id = :user_id';
            $params['user_id'] = $userId;
        }
        if (!empty($filters['keyword'])) {
            $conditions[] = "(t.{$this->partyField} LIKE :keyword OR t.description LIKE :keyword)";
            $params['keyword'] = '%' . $filters['keyword'] . '%';
        }
        if (!empty($filters['category_id'])) {
            $conditions[] = 't.category_id = :category_id';
            $params['category_id'] = $filters['category_id'];
        }
        if (!empty($filters['date_from'])) {
            $conditions[] = 't.transaction_date >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $conditions[] = 't.transaction_date <= :date_to';
            $params['date_to'] = $filters['date_to'];
        }
        if (!empty($filters['min_amount'])) {
            $conditions[] = 't.amount >= :min_amount';
            $params['min_amount'] = $filters['min_amount'];
        }
        if (!empty($filters['max_amount'])) {
            $conditions[] = 't.amount <= :max_amount';
            $params['max_amount'] = $filters['max_amount'];
        }
        if (!empty($filters['status'])) {
            $conditions[] = 't.status = :status';
            $params['status'] = $filters['status'];
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }

    // -------------------------------------------------------------------
    // Aggregate queries untuk Dashboard / Statistik / Laporan
    // -------------------------------------------------------------------

    public function totalAmount(?int $userId, ?string $from = null, ?string $to = null): float
    {
        [$where, $params] = $this->buildWhere($userId, ['date_from' => $from, 'date_to' => $to]);
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(amount),0) FROM {$this->table} t $where");
        $stmt->execute($params);
        return (float) $stmt->fetchColumn();
    }

    public function countTransactions(?int $userId, ?string $from = null, ?string $to = null): int
    {
        [$where, $params] = $this->buildWhere($userId, ['date_from' => $from, 'date_to' => $to]);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} t $where");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function recent(?int $userId, int $limit = 5): array
    {
        $sql = "SELECT t.*, c.name AS category_name, c.icon AS category_icon, c.color AS category_color
                FROM {$this->table} t JOIN categories c ON c.id = t.category_id"
                . ($userId !== null ? ' WHERE t.user_id = :user_id' : '') .
                " ORDER BY t.created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        if ($userId !== null) {
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Total per bulan dalam satu tahun, untuk grafik line/bar/area. Return array 1..12 => total. */
    public function monthlyTotals(?int $userId, int $year): array
    {
        $sql = "SELECT MONTH(transaction_date) AS m, COALESCE(SUM(amount),0) AS total
                FROM {$this->table}
                WHERE YEAR(transaction_date) = :year" . ($userId !== null ? ' AND user_id = :user_id' : '') . "
                GROUP BY MONTH(transaction_date)";
        $stmt = $this->db->prepare($sql);
        $params = ['year' => $year];
        if ($userId !== null) {
            $params['user_id'] = $userId;
        }
        $stmt->execute($params);
        $result = array_fill(1, 12, 0.0);
        foreach ($stmt->fetchAll() as $row) {
            $result[(int) $row['m']] = (float) $row['total'];
        }
        return $result;
    }

    /** Total per tahun, untuk perbandingan cash flow tahunan. */
    public function yearlyTotals(?int $userId, int $fromYear, int $toYear): array
    {
        $sql = "SELECT YEAR(transaction_date) AS y, COALESCE(SUM(amount),0) AS total
                FROM {$this->table}
                WHERE YEAR(transaction_date) BETWEEN :from_year AND :to_year"
                . ($userId !== null ? ' AND user_id = :user_id' : '') . "
                GROUP BY YEAR(transaction_date)";
        $stmt = $this->db->prepare($sql);
        $params = ['from_year' => $fromYear, 'to_year' => $toYear];
        if ($userId !== null) {
            $params['user_id'] = $userId;
        }
        $stmt->execute($params);
        $result = [];
        for ($y = $fromYear; $y <= $toYear; $y++) {
            $result[$y] = 0.0;
        }
        foreach ($stmt->fetchAll() as $row) {
            $result[(int) $row['y']] = (float) $row['total'];
        }
        return $result;
    }

    /** Distribusi total per kategori (untuk pie chart). */
    public function totalsByCategory(?int $userId, ?string $from = null, ?string $to = null): array
    {
        [$where, $params] = $this->buildWhere($userId, ['date_from' => $from, 'date_to' => $to]);
        $sql = "SELECT c.name, c.color, COALESCE(SUM(t.amount),0) AS total
                FROM {$this->table} t
                JOIN categories c ON c.id = t.category_id
                $where
                GROUP BY c.id, c.name, c.color
                ORDER BY total DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Transaksi dengan nominal terbesar dalam rentang waktu. */
    public function largest(?int $userId, ?string $from = null, ?string $to = null): ?array
    {
        [$where, $params] = $this->buildWhere($userId, ['date_from' => $from, 'date_to' => $to]);
        $sql = "SELECT t.*, c.name AS category_name
                FROM {$this->table} t JOIN categories c ON c.id = t.category_id
                $where ORDER BY t.amount DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function averageAmount(?int $userId, ?string $from = null, ?string $to = null): float
    {
        [$where, $params] = $this->buildWhere($userId, ['date_from' => $from, 'date_to' => $to]);
        $stmt = $this->db->prepare("SELECT COALESCE(AVG(amount),0) FROM {$this->table} t $where");
        $stmt->execute($params);
        return (float) $stmt->fetchColumn();
    }

    public function categoryName(): string
    {
        return $this->table;
    }
}
