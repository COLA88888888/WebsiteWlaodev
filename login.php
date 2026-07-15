<?php
session_start();
require_once 'config/db.php';

// Language selection logic
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = $_SESSION['lang'] ?? 'la';
$lang_file = "lang/{$current_lang}.php";
if (file_exists($lang_file)) {
    include $lang_file;
} else {
    include "lang/la.php";
}

// Clean login request state

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error_message = $lang['fields_required'] ?? 'Please fill in all fields!';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['checked'] = 1;
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['fname'] = $user['fname'] ?? '';
                $_SESSION['lname'] = $user['lname'] ?? '';
                $_SESSION['status'] = $user['status'] ?? 'ພະນັກງານ';
                $_SESSION['permissions'] = $user['permissions'] ?? '[]';
                $_SESSION['profile_img'] = $user['profile_img'] ?? 'default_avatar.png';
                $_SESSION['last_activity'] = time();
                
                // Set language from database preferences if we want, or keep current
                $_SESSION['lang'] = $current_lang;

                // Process Remember Me Cookie
                if (isset($_POST['remember'])) {
                    setcookie('remember_username', $username, time() + (30 * 24 * 60 * 60), "/");
                } else {
                    setcookie('remember_username', '', time() - 3600, "/");
                }
                
                // Write log to database
                $log_stmt = $pdo->prepare("INSERT INTO system_logs (user_id, action, details) VALUES (?, 'Login', 'User logged in successfully')");
                $log_stmt->execute([$user['user_id']]);
                
                if ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ') {
                    header("Location: menu_admin.php");
                } else {
                    header("Location: menu_user.php");
                }
                exit();
            } else {
                $error_message = $lang['invalid_credentials'] ?? 'Invalid username or password!';
            }
        } catch (Exception $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}

// Flags data
$flags = [
    'la' => ['src' => 'assets/img/flags/Laos.png', 'text' => 'ລາວ'],
    'en' => ['src' => 'assets/img/flags/uk.png', 'text' => 'EN'],
    'cn' => ['src' => 'assets/img/flags/China.png', 'text' => '中文'],
];

// Fetch WLaoDev branding settings
$system_name = $lang['login_welcome'] ?? 'ລະບົບຈັດການເວັບໄຊ WLaoDev';
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lang['login_title'] ?? 'ເຂົ້າສູ່ລະບົບ'); ?> | <?php echo htmlspecialchars($system_name); ?></title>
    <!-- Noto Sans Lao Looped & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao+Looped:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="sweetalert/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="assets/css/pages/login.css?v=<?= time(); ?>">
</head>
<body>

    <div class="hero-bg"></div>
    <div class="bottom-slanted-bg"></div>



    <div class="login-wrapper">
        <div class="login-card">
            <div class="hotel-logo-wrapper" style="background: #ffffff; padding: 2px;">
                <img src="assets/img/logo/logo_1779081881.png?v=<?= time(); ?>" alt="WLaoDev Logo" onerror="this.src='assets/img/image.jpg'">
            </div>
            <div class="login-header">
                <h2><?php echo htmlspecialchars($system_name); ?></h2>
                <p><?php echo htmlspecialchars($lang['login_subtitle'] ?? 'ກະລຸນາປ້ອນຂໍ້ມູນບັນຊີຂອງທ່ານ'); ?></p>
            </div>

            <form method="POST" action="">
                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="username"><?php echo htmlspecialchars($lang['username'] ?? 'ຊື່ຜູ້ໃຊ້'); ?></label>
                    <div class="input-icon-container">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" name="username" id="username" class="form-control" placeholder="<?php echo htmlspecialchars($lang['username'] ?? 'ຊື່ຜູ້ໃຊ້'); ?>" value="<?php echo htmlspecialchars($_COOKIE['remember_username'] ?? ''); ?>" required autofocus>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label class="form-label" for="password"><?php echo htmlspecialchars($lang['password'] ?? 'ລະຫັດຜ່ານ'); ?></label>
                    <div class="input-icon-container password-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" id="password" class="form-control" placeholder="<?php echo htmlspecialchars($lang['password'] ?? 'ລະຫັດຜ່ານ'); ?>" required>
                        <span class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember" <?php echo isset($_COOKIE['remember_username']) ? 'checked' : ''; ?>>
                    <label for="remember"><?php echo htmlspecialchars($lang['remember_me'] ?? 'ຈົດຈຳຂ້ອຍໄວ້'); ?></label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-1"></i> <?php echo htmlspecialchars($lang['login_button'] ?? 'ເຂົ້າສູ່ລະບົບ'); ?>
                </button>
            </form>
        </div>
    </div>

    <div class="footer-info">
        <div class="footer-title">ລະບົບຈັດການເວັບໄຊ WLaoDev</div>
        <div class="footer-copy">&copy; <?php echo date('Y'); ?> WLaoDev. All Rights Reserved.</div>
        <div class="footer-contacts" style="margin-top: 8px;">
            <a href="https://web.facebook.com/profile.php?id=100067585680024&locale=th_TH" target="_blank" style="margin: 0 10px; text-decoration: none; color: rgba(255, 255, 255, 0.8);">
                <i class="fab fa-facebook mr-1"></i> WLaoDev
            </a>
            <a href="https://wa.me/8562055949007" target="_blank" style="margin: 0 10px; text-decoration: none; color: rgba(255, 255, 255, 0.8);">
                <i class="fab fa-whatsapp mr-1"></i> +856 20 55 949 007
            </a>
        </div>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var toggleIcon = document.getElementById("toggleIcon");
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        }

        // Show SweetAlert on login error
        <?php if (!empty($error_message)): ?>
            Swal.fire({
                icon: 'error',
                title: '<?php echo htmlspecialchars($lang['login_title'] ?? 'ເຂົ້າສູ່ລະບົບ'); ?>',
                text: '<?php echo addslashes($error_message); ?>',
                confirmButtonColor: '#007bff',
                confirmButtonText: '<?php echo htmlspecialchars($lang['ok'] ?? 'ຕົກລົງ'); ?>'
            });
        <?php endif; ?>
    </script>
</body>
</html>
