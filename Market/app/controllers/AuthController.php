
<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/Market/app/bootstrap.php';
require_once ROOT_PATH . '/app/middleware/auth.php';

?><?php

    class AuthController
    {
        private PDO $pdo;

        public function __construct(PDO $pdo)
        {
            $this->pdo = $pdo;
        }

        /* =========================
       Register
    ========================= */
        public function register(array $data)
        {
            $name     = trim($data['name'] ?? '');
            $email    = trim($data['email'] ?? '');
            $password = $data['password'] ?? '';

            if ($name === '' || $email === '' || $password === '') {
                return "All fields are required.";
            }

            // 1️⃣ فحص الإيميل مسبقًا
            $check = $this->pdo->prepare(
                "SELECT user_id FROM users WHERE user_email = ? LIMIT 1"
            );
            $check->execute([$email]);

            if ($check->fetch()) {
                return "Email already exists. Please login instead.";
            }

            // 2️⃣ تشفير كلمة المرور
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $this->pdo->prepare("
            INSERT INTO users (user_name, user_email, user_password, user_role, user_status)
            VALUES (?, ?, ?, 'user', 'active')
        ");

                $stmt->execute([$name, $email, $hashedPassword]);

                return true;
            } catch (PDOException $e) {
                return "Something went wrong. Please try again.";
            }
        }


        /* =========================
       Login
    ========================= */
       public function login(string $email, string $password): string
{
    $stmt = $this->pdo->prepare("
        SELECT * FROM users
        WHERE user_email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return 'invalid';
    }

    if (!password_verify($password, $user['user_password'])) {
        return 'invalid';
    }

    if ($user['user_status'] === 'blocked') {
        return 'blocked';
    }

    // Session
    $_SESSION['user_id']   = $user['user_id'];
    $_SESSION['user_name'] = $user['user_name'];
    $_SESSION['user_role'] = $user['user_role'];

    return 'success';
}


        /* =========================
       Logout
    ========================= */
        public function logout(): void
        {


            session_destroy();
        }
    }
