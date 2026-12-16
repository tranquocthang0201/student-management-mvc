<?php

abstract class ManagementController {
    protected $csrfToken;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit();
        }
        if ($_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            exit('Bạn không có quyền truy cập chức năng này.');
        }
        $_SESSION['management_csrf'] ??= bin2hex(random_bytes(32));
        $this->csrfToken = $_SESSION['management_csrf'];
    }

    protected function requirePost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('Yêu cầu này chỉ hỗ trợ phương thức POST.');
        }
        if (!hash_equals($this->csrfToken, $this->postedText('csrf_token'))) {
            http_response_code(403);
            exit('Biểu mẫu đã hết hạn. Vui lòng tải lại trang và thử lại.');
        }
    }

    protected function postedText($field) {
        $value = $_POST[$field] ?? '';
        return is_string($value) ? $value : '';
    }

    protected function validName($name) {
        return preg_match('/\A.{1,100}\z/us', $name) === 1;
    }

    protected function redirectToList($action, $message, $type = 'success') {
        $_SESSION['management_flash'][$action] = ['message' => $message, 'type' => $type];
        header('Location: index.php?action=' . $action, true, 303);
        exit();
    }

    protected function takeFlash($action) {
        $flash = $_SESSION['management_flash'][$action] ?? null;
        unset($_SESSION['management_flash'][$action]);
        return $flash;
    }
}
