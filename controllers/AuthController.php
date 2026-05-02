<?php
class AuthController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$this->verifyCsrfToken()) {
                $error = 'Sesi tidak valid. Silakan coba lagi.';
            } else {
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                if (empty($email) || empty($password)) {
                    $error = 'Email dan password harus diisi.';
                } else {
                    $user = $this->userModel->findByEmail($email);

                    if ($user && password_verify($password, $user['password'])) {
                        session_regenerate_id(true);
                        $_SESSION['user'] = $user['id_user'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['username'] = $user['username'];
                        $this->setFlash('success', 'Selamat datang, ' . htmlspecialchars($user['username']) . '!');
                        $this->redirect('/dashboard');
                    }
                    $error = 'Email atau password salah.';
                }
            }
        }

        $this->render('auth/login.php', [
            'error' => $error ?? null,
        ]);
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ' . BASE_URL . 'login');
        exit;
    }
}
