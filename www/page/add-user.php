<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add user</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="email" placeholder="email" required>
        <input type="text" name="password" placeholder="password" required>
        <input type="submit" name="add_user" value="add user">
    </form>
    <?php
    require_once "../../lib/db.php";
    if($_REQUEST['add_user']){
        if(R::findOne('user', 'email = ?', [$_REQUEST['email']])){
            echo "User already exists";
        }else{
            $user_bean = R::dispense('user');
            $user_bean->email = $_REQUEST['email'];
            $user_bean->password = password_hash($_REQUEST['password'], PASSWORD_BCRYPT);
            R::store($user_bean);
            echo "User added";
        }
    }
    ?>
</body>
</html>