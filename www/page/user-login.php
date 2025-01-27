<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user login</title>
</head>

<body>
    <form action="" method="post">
        <input type="text" name="email" placeholder="email" required>
        <input type="text" name="password" placeholder="password" required>
        <input type="submit" name="login" value="login">
    </form>
    <?php
    require_once "../../lib/db.php";
    if ($_REQUEST["login"]) {
        $user = R::findOne('user', 'email = ?', [$_REQUEST['email']]);
        if ($user) {
            if (password_verify($_REQUEST['password'], $user->password)) {
                echo "Login successful";
            } else {
                echo "Incorrect password";
            }
        } else {
            echo "User not found";
        }
    }
    ?>
</body>

</html>