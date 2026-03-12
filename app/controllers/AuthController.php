<?php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/User.php';

class AuthController extends Controller {
    public function login() {
        if (isLoggedIn()) {
            $this->redirect(isAdmin() ? '/admin/index.php' : '/index.php');
        }
        $error = '';
        $userModel = new User();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            if (empty($username) || empty($password)) {
                $error = 'Vui lòng nhập tên đăng nhập và mật khẩu';
            } else {
                $user = $userModel->findByUsername($username);
                if ($user && $password === $user['password']) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    $this->redirect($user['role'] === 'admin' ? '/admin/index.php' : '/index.php');
                }
                $error = $user ? 'Mật khẩu không chính xác' : 'Tên đăng nhập không tồn tại';
            }
        }
        $page_title = 'Đăng Nhập';
        require ROOT_PATH . '/views/auth/login.php';
    }

    public function register() {
        if (isLoggedIn()) $this->redirect('/index.php');
        $error = '';
        $success = '';
        $userModel = new User();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $password_confirm = trim($_POST['password_confirm'] ?? '');
            $full_name = trim($_POST['full_name'] ?? '');
            if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
                $error = 'Vui lòng điền đầy đủ thông tin';
            } elseif ($password !== $password_confirm) {
                $error = 'Mật khẩu không trùng khớp';
            } elseif (strlen($password) < 6) {
                $error = 'Mật khẩu phải có ít nhất 6 ký tự';
            } elseif ($userModel->existsUsernameOrEmail($username, $email)) {
                $error = 'Tên đăng nhập hoặc email đã tồn tại';
            } else {
                if ($userModel->create($username, $email, $password, $full_name)) {
                    $success = 'Đăng ký thành công! Vui lòng đăng nhập.';
                    header('Refresh: 2; URL=' . BASE_URL . '/login.php');
                } else {
                    $error = 'Có lỗi xảy ra. Vui lòng thử lại.';
                }
            }
        }
        $page_title = 'Đăng Ký';
        require ROOT_PATH . '/views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login.php');
    }
}
