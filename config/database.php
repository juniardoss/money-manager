<?php
/**
 * Koneksi database menggunakan PDO (prepared statement, exception mode).
 * Singleton agar hanya ada satu koneksi aktif per request.
 */

class Database
{
    private static ?PDO $instance = null;

    private const HOST = '127.0.0.1';
    private const DB_NAME = 'cashflow_app';
    private const USER = 'root';
    private const PASS = '';
    private const CHARSET = 'utf8mb4';

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DB_NAME . ';charset=' . self::CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, self::USER, self::PASS, $options);
            } catch (PDOException $e) {
                // Jangan tampilkan detail koneksi ke pengguna akhir
                error_log('Database connection error: ' . $e->getMessage());
                die('Terjadi kesalahan koneksi database. Silakan coba lagi nanti.');
            }
        }

        return self::$instance;
    }
}
