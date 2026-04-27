<?php
// ============================================================
// Auth — Session management and role-based access
// ============================================================

class Auth {
    /**
     * Start a session (safe to call multiple times)
     */
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => false, // set true on HTTPS
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    /**
     * Log the user in by creating session
     */
    public static function login(array $user): void {
        self::start();
        session_regenerate_id(true);
        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user_name']   = $user['name'];
        $_SESSION['user_email']  = $user['email'];
        $_SESSION['user_role']   = $user['role'];
        $_SESSION['user_status'] = $user['status'];
        $_SESSION['logged_in']   = true;
    }

    /**
     * Log the user out and destroy session
     */
    public static function logout(): void {
        self::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'],
                $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool {
        self::start();
        return !empty($_SESSION['logged_in']) && !empty($_SESSION['user_id']);
    }

    /**
     * Get current user data
     */
    public static function user(): ?array {
        self::start();
        if (!self::check()) return null;
        return [
            'id'     => $_SESSION['user_id'],
            'name'   => $_SESSION['user_name'],
            'email'  => $_SESSION['user_email'],
            'role'   => $_SESSION['user_role'],
            'status' => $_SESSION['user_status'],
        ];
    }

    /**
     * Get current user role
     */
    public static function role(): ?string {
        self::start();
        return $_SESSION['user_role'] ?? null;
    }

    /**
     * Check if user has specific role(s)
     */
    public static function hasRole(string ...$roles): bool {
        self::start();
        return in_array($_SESSION['user_role'] ?? '', $roles, true);
    }

    /**
     * Require login — redirect if not authenticated
     */
    public static function requireLogin(): void {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
    }

    /**
     * Require specific role — show 403 if unauthorized
     */
    public static function requireRole(string ...$roles): void {
        self::requireLogin();
        if (!self::hasRole(...$roles)) {
            http_response_code(403);
            include __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }

    /**
     * Redirect to appropriate dashboard based on role
     */
    public static function redirectToDashboard(): void {
        $role = self::role();
        if ($role === ROLE_ADMIN) {
            header('Location: ' . BASE_URL . '/admin/dashboard');
        } elseif ($role === ROLE_PIC) {
            header('Location: ' . BASE_URL . '/pic/dashboard');
        } else {
            header('Location: ' . BASE_URL . '/tenant/dashboard');
        }
        exit;
    }
}
