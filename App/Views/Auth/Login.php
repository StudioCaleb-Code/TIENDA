<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tienda</title>
    <link rel="stylesheet" href="<?= BASE_URL; ?>/assets/css/login.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container">
        <h2>Login - Tienda</h2>
        <hr>
        <form action="<?= BASE_URL ?>/login/authenticate" method="POST" id="loginForm">
            
            <p id="mensaje" class="mensaje" style="<?= isset($error) ? 'display:block; color:red;' : 'display:none;' ?>">
                <?= $error ?? '' ?>
            </p>

            <div class="input-group">
                <label for="userName">Usuario</label>
                <div class="input">
                    <i class="bi bi-person"></i>
                    <input type="text" name="userName" id="userName" required>
                </div>
            </div>

            <div class="input-group">
                <label for="userPassword">Contraseña</label>
                <div class="input">
                    <i class="bi bi-unlock2"></i>
                    <input type="password" name="userPassword" id="userPassword" placeholder="••••••••" required>
                    <i class="bi bi-eye-fill" id="togglePassword"></i>
                </div>
            </div>

            <div class="btn-login">
                <button type="submit" id="btnLogin">
                    Ingresar
                </button>
            </div>
        </form>
    </div>

    <script src="<?= BASE_URL; ?>/assets/js/login.js"></script>
</body>
</html>