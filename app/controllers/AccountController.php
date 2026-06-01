<?php

require_once 'app/configs/database.php';
require_once 'app/models/AccountModel.php';

class AccountController
{
    private $accountModel;
    private $db;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->db = (new Database())->getConnection();
        $this->accountModel = new AccountModel($this->db);
    }

    public function register()
    {
        include_once 'app/views/accounts/register.php';
    }

    public function login()
    {
        include_once 'app/views/accounts/login.php';
    }

    public function forgotPassword()
    {
        include_once 'app/views/accounts/forgot_password.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /THMANGUONMO/account/register');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirmpassword'] ?? '';

        $errors = [];

        if (empty($username)) {
            $errors['username'] = "Vui lòng nhập username!";
        }

        if (empty($password)) {
            $errors['password'] = "Vui lòng nhập password!";
        }

        if ($password !== $confirmPassword) {
            $errors['confirmPass'] = "Mật khẩu xác nhận không đúng!";
        }

        if (!empty($username)) {
            $account = $this->accountModel->getAccountByUsername($username);

            if ($account) {
                $errors['account'] = "Tài khoản này đã có người đăng ký!";
            }
        }

        if (count($errors) > 0) {
            include_once 'app/views/accounts/register.php';
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        $result = $this->accountModel->save($username, $passwordHash);

        if ($result) {
            header('Location: /THMANGUONMO/account/login');
            exit;
        }

        echo "Đăng ký thất bại.";
    }

    public function checkLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /THMANGUONMO/account/login');
            exit;
        }
    
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
    
        if (empty($username) || empty($password)) {
            $error = "Vui lòng nhập username và password.";
            include_once 'app/views/accounts/login.php';
            return;
        }
    
        $account = $this->accountModel->getAccountByUsername($username);
    
        if (!$account) {
            $error = "Không tìm thấy tài khoản.";
            include_once 'app/views/accounts/login.php';
            return;
        }
    
        if (!password_verify($password, $account->password)) {
            $error = "Sai mật khẩu.";
            include_once 'app/views/accounts/login.php';
            return;
        }
    
        $_SESSION['username'] = $account->username;
    
        header('Location: /THMANGUONMO/product/list');
        exit;
    }

    public function resetPassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /THMANGUONMO/account/forgotPassword');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $newPassword = $_POST['newpassword'] ?? '';

        if (empty($username) || empty($newPassword)) {
            echo "Vui lòng nhập username và mật khẩu mới.";
            return;
        }

        $account = $this->accountModel->getAccountByUsername($username);
        if (!$account) {

            $error = "Không tìm thấy tài khoản.";
        
            include_once 'app/views/accounts/login.php';
            return;
        }

        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $result = $this->accountModel->updatePassword($username, $passwordHash);

        if ($result) {
            header('Location: /THMANGUONMO/account/login');
            exit;
        }

        echo "Đổi mật khẩu thất bại.";
    }

    public function logout()
    {
        unset($_SESSION['username']);
        unset($_SESSION['role']);
        unset($_SESSION['cart']);
    
        header('Location: /THMANGUONMO/product/list');
        exit;
    }
}