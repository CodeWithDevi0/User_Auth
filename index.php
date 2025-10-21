<?php
session_start();
$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? '',
];

$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error){
    return !empty($error) ? "<p class='text-danger text-center'>$error</p>" : '';
}


function isActiveForm($formName, $activeForm){
    return $formName === $activeForm ? 'active' : '';
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./css/style.css">
    <title>User-Authentication</title>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center" style="width: 100vw; height: 100vh;">
        <div class="form-box <?= isActiveForm('login', $activeForm); ?> border rounded-3 mb-3" id="login-form">
            <h2 class="text-center mt-3">Login</h2>
            <?= showError($errors['login']); ?>
            <form action="./database/login_register.php" method="post">
                <div class="form-group d-flex flex-column gap-3 p-4">
                    <input name="email" type="email" placeholder="Email" class="form-control rounded-pill" required>
                    <input name="password" type="password" placeholder="Password" class="form-control rounded-pill" required>
                    <button name="login" type="submit" class="btn btn-primary rounded-pill px-4 py-2 mt-2">Login</button>
                    <p class="text-center mt-3">Don't have an account? <a href="#" class="text-decoration-none" onclick="showForm('register-form')">Register</a></p>
                </div>
            </form>
        </div>


        <div class="form-box <?= isActiveForm('register', $activeForm); ?> border rounded-3 mb-3" id="register-form">
            <h2 class="text-center mt-3">Register</h2>
            <?= showError($errors['register']); ?>
            <form action="./database/login_register.php" method="post">
                <div class="form-group d-flex flex-column gap-3 p-4">
                    <input name="username" type="text" placeholder="Username" class="form-control rounded-pill" required>
                    <input name="email" type="email" placeholder="Email" class="form-control rounded-pill" required>
                    <input name="password" type="password" placeholder="Password" class="form-control rounded-pill" required>
                    <label for="role">Role</label>
                    <select name="role" class="form-control rounded-pill text-muted" required>
                        <option value="">--Select Role--</option>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                    <button name="register" type="submit" class="btn btn-primary rounded-pill px-4 py-2 mt-2">Register</button>
                    <p class="text-center mt-3">Already have an account? <a href="#" class="text-decoration-none" onclick="showForm('login-form')">Login</a></p>
                </div>
            </form>
        </div>
    </div>


    <script src="./js/script.js"></script>
</body>
</html>