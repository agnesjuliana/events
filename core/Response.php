<?php
// ============================================================
// Response — Redirect, JSON, and view helpers
// ============================================================

class Response {
    /**
     * HTTP redirect
     */
    public static function redirect(string $path, int $code = 302): never {
        http_response_code($code);
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    /**
     * Redirect back to referer
     */
    public static function back(): never {
        $referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/';
        header('Location: ' . $referer);
        exit;
    }

    /**
     * JSON response
     */
    public static function json(array $data, int $code = 200): never {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Success JSON
     */
    public static function success(string $message, array $data = [], int $code = 200): never {
        self::json(['success' => true, 'message' => $message, 'data' => $data], $code);
    }

    /**
     * Error JSON
     */
    public static function error(string $message, array $errors = [], int $code = 400): never {
        self::json(['success' => false, 'message' => $message, 'errors' => $errors], $code);
    }

    /**
     * Render a view file
     */
    public static function view(string $viewPath, array $data = []): void {
        extract($data, EXTR_SKIP);
        $file = __DIR__ . '/../views/' . $viewPath . '.php';
        if (!file_exists($file)) {
            http_response_code(500);
            die("View not found: {$viewPath}");
        }
        include $file;
    }

    /**
     * Abort with HTTP status
     */
    public static function abort(int $code = 404): never {
        http_response_code($code);
        $file = __DIR__ . '/../views/errors/' . $code . '.php';
        if (file_exists($file)) include $file;
        else echo "<h1>$code Error</h1>";
        exit;
    }
}
