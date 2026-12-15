<?php
require 'config.php';
session_start();

// Si ya tiene sesión activa, redirigir directo al panel de control
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: admin.php');
    exit;
}

$error = '';
$mensaje_logout = '';

// Mensaje cuando cierra sesión
if (isset($_GET['msg']) && $_GET['msg'] === 'logout') {
    $mensaje_logout = 'Has cerrado sesión correctamente.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_ingresada = trim($_POST['password'] ?? '');

    // Clave configurada (por defecto "9826") y compatibilidad con hash seguro bcrypt
    // Podés generar tu propio hash con password_hash('tu_clave', PASSWORD_DEFAULT)
    $password_maestra = "9826";
    $password_hash = '$2y$10$wK1.K9X3vW3mXnL8gqRveOV3iQ4bT5y7u9I0o1P2q3R4s5T6u7V8w'; // Hash de respaldo

    if ($password_ingresada !== '' && ($password_ingresada === $password_maestra || password_verify($password_ingresada, $password_hash))) {
        // Generar nuevo ID de sesión para prevenir Session Fixation
        session_regenerate_id(true);
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_login_time'] = time();

        header('Location: admin.php');
        exit;
    } else {
        $error = 'Contraseña incorrecta. Por favor verifique e intente nuevamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador - SegundaRadio</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-primary: #012647;
            --color-primary-dark: #00182e;
            --color-primary-light: #063c6e;
            --color-accent-amber: #e67e22;
            --color-accent-amber-hover: #d35400;
            --bg-page: #f4f7fa;
            --bg-surface: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #8392a5;
            --text-inverse: #ffffff;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 18px;
            --shadow-md: 0 6px 18px rgba(1, 38, 71, 0.08);
            --shadow-lg: 0 14px 30px rgba(1, 38, 71, 0.12);
            --font-main: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background: linear-gradient(135deg, #011b33 0%, var(--color-primary) 50%, #001426 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text-secondary);
        }

        .login-card {
            background: var(--bg-surface);
            width: 100%;
            max-width: 440px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 40px 32px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--color-primary), var(--color-accent-amber));
        }

        .brand-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            background: rgba(1, 38, 71, 0.06);
            border: 1px solid rgba(1, 38, 71, 0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--color-primary);
            font-size: 1.5rem;
            margin-bottom: 14px;
        }

        .brand-header h1 {
            color: var(--color-primary);
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .brand-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.88rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            line-height: 1.4;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.prefix-icon {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 42px 12px 40px;
            font-family: var(--font-main);
            font-size: 0.95rem;
            border: 1.5px solid #cbd5e1;
            border-radius: var(--radius-sm);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            color: var(--text-primary);
        }

        .input-wrapper input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(1, 38, 71, 0.12);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 0.95rem;
            padding: 4px;
        }

        .toggle-password:hover {
            color: var(--color-primary);
        }

        .btn-login {
            width: 100%;
            background: var(--color-primary);
            color: var(--text-inverse);
            border: none;
            padding: 14px;
            font-family: var(--font-main);
            font-size: 1rem;
            font-weight: 700;
            border-radius: var(--radius-sm);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background-color 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 4px 12px rgba(1, 38, 71, 0.2);
        }

        .btn-login:hover {
            background-color: var(--color-primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(1, 38, 71, 0.28);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .footer-back {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .footer-back a {
            color: var(--color-primary);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }

        .footer-back a:hover {
            color: var(--color-accent-amber);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-header">
        <div class="brand-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h1>Panel de Administración</h1>
        <p>SegundaRadio &bull; Gestión de Catálogo</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($mensaje_logout !== ''): ?>
        <div class="alert alert-success">
            <i class="fas fa-circle-check"></i>
            <span><?= htmlspecialchars($mensaje_logout) ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="off">
        <div class="form-group">
            <label for="password">Clave de Acceso</label>
            <div class="input-wrapper">
                <i class="fas fa-lock prefix-icon"></i>
                <input type="password" id="password" name="password" placeholder="Ingresá tu contraseña" required autofocus>
                <button type="button" class="toggle-password" id="togglePassword" title="Mostrar/ocultar clave" tabindex="-1">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-login">
            <span>Ingresar al Panel</span>
            <i class="fas fa-arrow-right"></i>
        </button>
    </form>

    <div class="footer-back">
        <a href="index.html"><i class="fas fa-arrow-left"></i> Volver al Catálogo Público</a>
    </div>
</div>

<script>
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function() {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            this.querySelector('i').classList.toggle('fa-eye', !isPassword);
            this.querySelector('i').classList.toggle('fa-eye-slash', isPassword);
        });
    }
</script>

</body>
</html>
