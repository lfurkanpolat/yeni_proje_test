<?php 
session_start();
include_once("../baglanti.php");


// --- Ayarlar ---
$errorMessage = "";

// Form gönderildiyse
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === "" || $password === "") {
        $errorMessage = "Lütfen tüm alanları doldurun.";
    } else {
        // Hazırlanmış ifade (SQL Injection koruması)
        $stmt = $baglanti->prepare("SELECT yetkil_user_name, yetkili_password FROM ayarlar WHERE yetkil_user_name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $errorMessage = "Kullanıcı adı veya şifre hatalı!";
        } else {
            $row = $result->fetch_assoc();

            // Eski şifreleme kullanan sistemler için:
            $hashedInput = sha1(base64_encode(md5(base64_encode($password))));

            // Eğer veritabanında modern password_hash ile kayıt varsa password_verify() kullan
            if (password_verify($password, $row['yetkili_password']) || $row['yetkili_password'] === $hashedInput) {
                $_SESSION['firkurum'] = $username;
                echo "<script>location.href='index.php';</script>";
                exit;
            } else {
                $errorMessage = "Kullanıcı adı veya şifre hatalı!";
            }
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Girişi</title>
    <style>
        /* Sayfa genel stil */
        * { box-sizing: border-box; font-family: "Inter", sans-serif; }
        body {
            margin: 0;
            background: linear-gradient(135deg, #3b82f6, #9333ea);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-container {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 380px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-container img {
            width: 80px;
            margin-bottom: 1rem;
        }
        .login-container h2 {
            margin-bottom: 1.5rem;
            color: #222;
            font-weight: 600;
        }
        .form-group { text-align: left; margin-bottom: 1rem; }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            transition: border-color 0.3s;
        }
        .form-group input:focus { border-color: #6366f1; }
        .remember {
            text-align: left;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #555;
        }
        .login-btn {
            width: 100%;
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0.75rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }
        .login-btn:hover { background: #2563eb; }
        .message {
            margin-top: 1rem;
            font-size: 0.95rem;
            color: red;
        }
    </style>
</head>
<body>

<div class="login-container">

    <h2>Yönetici Girişi</h2>

    <form method="post" action="">
        <div class="form-group">
            <input type="text" name="username" placeholder="Kullanıcı Adı" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Şifre" required>
        </div>
        <div class="remember">
            <label><input type="checkbox" name="remember"> Beni Hatırla</label>
        </div>
        <button type="submit" name="gonder" class="login-btn">Giriş Yap</button>
    </form>

    <?php if ($errorMessage): ?>
        <div class="message"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>
</div>

</body>
</html>
