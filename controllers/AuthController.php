<?php
/**
 * Controller untuk autentikasi: login, register, logout, forgot password.
 */

require_once BASE_PATH . '/models/User.php';

class AuthController
{
    private User $userModel;
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 300; // 5 menit

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if (is_logged_in()) {
            redirect('/index.php?page=dashboard');
        }
        require BASE_PATH . '/views/auth/login.php';
    }

    public function login(): void
    {
        csrf_verify();

        $email = clean_input($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);

        if ($this->isLockedOut($email)) {
            set_flash('error', 'Terlalu banyak percobaan gagal. Silakan coba lagi dalam beberapa menit.');
            redirect('/index.php?page=login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->registerFailedAttempt($email);
            log_activity($user['id'] ?? null, 'login_failed', "Percobaan login gagal untuk email: $email");
            set_flash('error', 'Email atau kata sandi salah.');
            redirect('/index.php?page=login');
        }

        if (!$user['is_active']) {
            set_flash('error', 'Akun Anda dinonaktifkan. Hubungi administrator.');
            redirect('/index.php?page=login');
        }

        $this->clearFailedAttempts($email);
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];

        $this->userModel->updateLastLogin((int) $user['id']);
        log_activity((int) $user['id'], 'login_success', 'Login berhasil');

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->setRememberToken((int) $user['id'], hash('sha256', $token));
            setcookie('remember_token', $user['id'] . ':' . $token, [
                'expires' => time() + (30 * 24 * 3600),
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        redirect('/index.php?page=dashboard');
    }

    public function showRegister(): void
    {
        if (is_logged_in()) {
            redirect('/index.php?page=dashboard');
        }
        require BASE_PATH . '/views/auth/register.php';
    }

    public function register(): void
    {
        csrf_verify();

        $name = clean_input($_POST['name'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $errors = [];
        if (mb_strlen($name) < 3) {
            $errors[] = 'Nama minimal 3 karakter.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        } elseif ($this->userModel->emailExists($email)) {
            $errors[] = 'Email sudah terdaftar.';
        }
        if (mb_strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Kata sandi minimal 8 karakter, mengandung huruf besar dan angka.';
        }
        if ($password !== $passwordConfirm) {
            $errors[] = 'Konfirmasi kata sandi tidak cocok.';
        }

        if (!empty($errors)) {
            set_flash('error', implode(' ', $errors));
            redirect('/index.php?page=register');
        }

        $userId = $this->userModel->create($name, $email, $password, 'user');
        log_activity($userId, 'register', 'Registrasi akun baru');

        set_flash('success', 'Registrasi berhasil! Silakan login.');
        redirect('/index.php?page=login');
    }

    public function logout(): void
    {
        $userId = current_user_id();
        if ($userId) {
            $this->userModel->setRememberToken($userId, null);
            log_activity($userId, 'logout', 'Logout');
        }
        setcookie('remember_token', '', ['expires' => time() - 3600, 'path' => '/']);
        $_SESSION = [];
        session_destroy();
        redirect('/index.php?page=login');
    }

    public function showForgotPassword(): void
    {
        require BASE_PATH . '/views/auth/forgot_password.php';
    }

    public function forgotPassword(): void
    {
        csrf_verify();
        $email = clean_input($_POST['email'] ?? '');
        $user = $this->userModel->findByEmail($email);

        // Selalu tampilkan pesan yang sama agar tidak bocorkan email terdaftar/tidak (anti user enumeration)
        set_flash('success', 'Jika email terdaftar, tautan reset kata sandi telah dikirim.');

        if ($user) {
            $token = $this->userModel->createPasswordReset((int) $user['id']);
            log_activity((int) $user['id'], 'forgot_password_request', 'Permintaan reset kata sandi');
            // TODO: integrasikan dengan layanan email (PHPMailer/SMTP) untuk mengirim tautan berikut:
            // BASE_URL . '/index.php?page=reset_password&token=' . $token
            error_log('Password reset link for ' . $email . ': ?page=reset_password&token=' . $token);
        }

        redirect('/index.php?page=login');
    }

    public function showResetPassword(): void
    {
        $token = $_GET['token'] ?? '';
        $reset = $token ? $this->userModel->findValidReset($token) : null;

        if (!$reset) {
            set_flash('error', 'Tautan reset kata sandi tidak valid atau telah kedaluwarsa.');
            redirect('/index.php?page=forgot_password');
        }

        require BASE_PATH . '/views/auth/reset_password.php';
    }

    public function resetPassword(): void
    {
        csrf_verify();

        $token = $_POST['token'] ?? '';
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $reset = $token ? $this->userModel->findValidReset($token) : null;
        if (!$reset) {
            set_flash('error', 'Tautan reset kata sandi tidak valid atau telah kedaluwarsa.');
            redirect('/index.php?page=forgot_password');
        }

        if (mb_strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            set_flash('error', 'Kata sandi minimal 8 karakter, mengandung huruf besar dan angka.');
            redirect('/index.php?page=reset_password&token=' . urlencode($token));
        }
        if ($password !== $passwordConfirm) {
            set_flash('error', 'Konfirmasi kata sandi tidak cocok.');
            redirect('/index.php?page=reset_password&token=' . urlencode($token));
        }

        $this->userModel->resetPassword((int) $reset['user_id'], $password, (int) $reset['id']);
        log_activity((int) $reset['user_id'], 'password_reset', 'Kata sandi berhasil direset');

        set_flash('success', 'Kata sandi berhasil diubah. Silakan login.');
        redirect('/index.php?page=login');
    }

    // -------------------------------------------------------------------
    // Brute-force protection sederhana berbasis session
    // -------------------------------------------------------------------

    private function isLockedOut(string $email): bool
    {
        $data = $_SESSION['login_attempts'][$email] ?? null;
        if (!$data) {
            return false;
        }
        if ($data['count'] >= self::MAX_ATTEMPTS && (time() - $data['last']) < self::LOCKOUT_SECONDS) {
            return true;
        }
        return false;
    }

    private function registerFailedAttempt(string $email): void
    {
        $data = $_SESSION['login_attempts'][$email] ?? ['count' => 0, 'last' => 0];
        $data['count']++;
        $data['last'] = time();
        $_SESSION['login_attempts'][$email] = $data;
    }

    private function clearFailedAttempts(string $email): void
    {
        unset($_SESSION['login_attempts'][$email]);
    }
}
