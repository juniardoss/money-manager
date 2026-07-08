<?php
/**
 * Front Controller / Router aplikasi.
 * Semua request masuk melalui file ini: index.php?page=xxx&action=yyy
 */

require_once __DIR__ . '/config/config.php';

// Auto-login via "remember me" cookie jika session belum aktif
if (!is_logged_in() && !empty($_COOKIE['remember_token'])) {
    require_once BASE_PATH . '/models/User.php';
    [$uid, $rawToken] = array_pad(explode(':', $_COOKIE['remember_token'], 2), 2, null);
    if ($uid && $rawToken) {
        $userModel = new User();
        $user = $userModel->findByRememberToken(hash('sha256', $rawToken));
        if ($user && (int) $user['id'] === (int) $uid) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];
        }
    }
}

$page = $_GET['page'] ?? ($_SESSION['user_id'] ?? null ? 'dashboard' : 'login');
$action = $_GET['action'] ?? 'index';

// Halaman publik yang tidak memerlukan login
$publicPages = ['login', 'register', 'forgot_password', 'reset_password'];

if (!in_array($page, $publicPages, true)) {
    require_login();
}

try {
    switch ($page) {
        // -------------------- AUTH --------------------
        case 'login':
            require_once BASE_PATH . '/controllers/AuthController.php';
            $ctrl = new AuthController();
            $action === 'submit' ? $ctrl->login() : $ctrl->showLogin();
            break;

        case 'register':
            require_once BASE_PATH . '/controllers/AuthController.php';
            $ctrl = new AuthController();
            $action === 'submit' ? $ctrl->register() : $ctrl->showRegister();
            break;

        case 'forgot_password':
            require_once BASE_PATH . '/controllers/AuthController.php';
            $ctrl = new AuthController();
            $action === 'submit' ? $ctrl->forgotPassword() : $ctrl->showForgotPassword();
            break;

        case 'reset_password':
            require_once BASE_PATH . '/controllers/AuthController.php';
            $ctrl = new AuthController();
            $action === 'submit' ? $ctrl->resetPassword() : $ctrl->showResetPassword();
            break;

        case 'logout':
            require_once BASE_PATH . '/controllers/AuthController.php';
            (new AuthController())->logout();
            break;

        // -------------------- DASHBOARD --------------------
        case 'dashboard':
            require_once BASE_PATH . '/controllers/DashboardController.php';
            (new DashboardController())->index();
            break;

        // -------------------- KATEGORI --------------------
        case 'category':
            require_once BASE_PATH . '/controllers/CategoryController.php';
            $ctrl = new CategoryController();
            match ($action) {
                'store' => $ctrl->store(),
                'update' => $ctrl->update(),
                'delete' => $ctrl->delete(),
                default => $ctrl->index(),
            };
            break;

        // -------------------- UANG MASUK --------------------
        case 'income':
            require_once BASE_PATH . '/controllers/IncomeController.php';
            $ctrl = new IncomeController();
            match ($action) {
                'create' => $ctrl->create(),
                'store' => $ctrl->store(),
                'edit' => $ctrl->edit(),
                'update' => $ctrl->update(),
                'delete' => $ctrl->delete(),
                'show' => $ctrl->show(),
                default => $ctrl->index(),
            };
            break;

        // -------------------- UANG KELUAR --------------------
        case 'expense':
            require_once BASE_PATH . '/controllers/ExpenseController.php';
            $ctrl = new ExpenseController();
            match ($action) {
                'create' => $ctrl->create(),
                'store' => $ctrl->store(),
                'edit' => $ctrl->edit(),
                'update' => $ctrl->update(),
                'delete' => $ctrl->delete(),
                'show' => $ctrl->show(),
                default => $ctrl->index(),
            };
            break;

        // -------------------- RIWAYAT TRANSAKSI --------------------
        case 'history':
            require_once BASE_PATH . '/controllers/HistoryController.php';
            $ctrl = new HistoryController();
            match ($action) {
                'export_excel' => $ctrl->exportExcel(),
                'export_pdf' => $ctrl->exportPdf(),
                'print' => $ctrl->print(),
                default => $ctrl->index(),
            };
            break;

        // -------------------- STATISTIK --------------------
        case 'statistics':
            require_once BASE_PATH . '/controllers/StatisticsController.php';
            (new StatisticsController())->index();
            break;

        // -------------------- LAPORAN --------------------
        case 'report':
            require_once BASE_PATH . '/controllers/ReportController.php';
            $ctrl = new ReportController();
            match ($action) {
                'export_excel' => $ctrl->exportExcel(),
                'export_pdf' => $ctrl->exportPdf(),
                'export_csv' => $ctrl->exportCsv(),
                default => $ctrl->index(),
            };
            break;

        // -------------------- PENGATURAN & FITUR TAMBAHAN --------------------
        case 'settings':
            require_once BASE_PATH . '/controllers/SettingsController.php';
            $ctrl = new SettingsController();
            match ($action) {
                'update_profile' => $ctrl->updateProfile(),
                'backup' => $ctrl->backup(),
                'restore' => $ctrl->restore(),
                'import_csv' => $ctrl->importCsv(),
                default => $ctrl->index(),
            };
            break;

        case 'calendar':
            require_once BASE_PATH . '/controllers/CalendarController.php';
            (new CalendarController())->index();
            break;

        case 'reminders':
            require_once BASE_PATH . '/controllers/ReminderController.php';
            $ctrl = new ReminderController();
            match ($action) {
                'store' => $ctrl->store(),
                'update' => $ctrl->update(),
                'delete' => $ctrl->delete(),
                default => $ctrl->index(),
            };
            break;

        default:
            http_response_code(404);
            require BASE_PATH . '/views/errors/404.php';
    }
} catch (Throwable $e) {
    error_log('Unhandled exception: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    if (APP_ENV === 'development') {
        echo '<pre style="padding:2rem;color:#b91c1c;">' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>';
    } else {
        require BASE_PATH . '/views/errors/500.php';
    }
}
