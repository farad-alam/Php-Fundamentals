


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php Form</title>
</head>
<body>
    <?php 
    session_start();
    ?>
    <form action="./index.php" method="post">
        <input type="text" name="name" id="">
        <input type="email" name="email" id="">
        <input type="password" name="pass" id="">
        <input type="submit" value="submit">
    </form>
</body>
</html>