<?php 

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="./imagens/iconlion.png" type="image/x-icon">
    <title>Login & Cadastro - Usuario e Administrador</title>
</head>
<body>
    
    <div class="container">
        <div class="form-box <?=  isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?=  showError($errors['login']); ?>
                <input type="email" name="email" placeholder="E-mail" required>
                <input type="password" name="password" placeholder="Senha" required>
                <button type="submit" name="login">Entrar</button>
                <p>Não possui uma conta? <a href="#" onclick="showForm('register-form')">Cadastre-se</a></p>
            </form>
        </div>

        <div class="form-box <?=  isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Cadastro</h2>
                <?=  showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Nome" required>
                <input type="email" name="email" placeholder="E-mail" required>
                <input type="password" name="password" placeholder="Senha" required>
                <select name="funcao" required>
                    <option value="">--Selecione sua Função--</option>
                    <option value="user">Usuário</option>
                    <option value="admin">Administrador</option>
                </select>
                <button type="submit" name="register">Cadastre-se</button>
                <p>Já possui uma conta? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>