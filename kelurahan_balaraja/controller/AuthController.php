<?php
session_start();
include_once "../config/db_config.php";
include_once "../model/User.php";

class AuthController 
{
    private $user;

    public function __construct($db)
    {
        $this->user = new User($db);
    }

    public function login()
    {
        if (!isset($_POST['username']) || !isset($_POST['password'])) {
            header("Location: ../view/login.php?error=1");
            exit;
        }

        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $userData = $this->user->login($username, $password);

        if ($userData) {
            $_SESSION['user_id']  = $userData['id'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['role']     = $userData['role']; // admin / pegawai

            // redirect sesuai role
            if ($userData['role'] == "admin") {
                header("Location: ../view/dashboard.php");
            } else {
                header("Location: ../view/dashboard.php");
            }

            exit;
        } else {
            header("Location: ../view/login.php?error=1");
            exit;
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: ../view/login.php");
        exit;
    }
}

$db = $conn;

$auth = new AuthController($db);

// tentukan aksi
if (isset($_GET['action']) && $_GET['action'] == "login") {
    $auth->login();
}

if (isset($_GET['action']) && $_GET['action'] == "logout") {
    $auth->logout();
}
?>
