<?php

require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username   = trim($_POST['username'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');

    if (
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($first_name) ||
        empty($last_name)
    ) {

        $message = 'Заполните все поля.';

    } else {

        $stmt = $pdo->prepare("
            SELECT id
            FROM users
            WHERE username = ?
               OR email = ?
            LIMIT 1
        ");

        $stmt->execute([
            $username,
            $email
        ]);

        if ($stmt->fetch()) {

            $message = 'Имя пользователя или адрес электронной почты уже зарегистрированы.';

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $insert = $pdo->prepare("
                INSERT INTO users (
                    username,
                    email,
                    password,
                    first_name,
                    last_name
                )
                VALUES (
                    ?, ?, ?, ?, ?
                )
            ");

            $insert->execute([
                $username,
                $email,
                $hash,
                $first_name,
                $last_name
            ]);

            $message = 'Учетная запись успешно создана.';
        }
    }
}
?>

<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<title>Cadastro</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f5f5f5;
}

.container{
    width:400px;
    margin:50px auto;
    background:#fff;
    padding:20px;
    border:1px solid #ccc;
}

input{
    width:100%;
    padding:8px;
    margin-bottom:10px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:10px;
}
</style>

</head>
<body>

<div class="container">

<h2>Criar Conta</h2>

<?php if($message): ?>

<p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="post">

<input
 type="text"
 name="first_name"
 placeholder="Имя"
 required>

<input
 type="text"
 name="last_name"
 placeholder="Фамилия"
 required>

<input
 type="text"
 name="username"
 placeholder="имя пользователя"
 required>

<input
 type="email"
 name="email"
 placeholder="Email"
 required>

<input
 type="password"
 name="password"
 placeholder="Пароль"
 required>

<button type="submit">
??????????????????
</button>

</form>

</div>

</body>
</html>
