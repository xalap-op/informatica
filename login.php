<?php
session_start();

$errore = "";

if (isset($_POST["username"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == "admin" && $password == "passwordAdmin") {
        $_SESSION["admin"] = true;
        header("Location: index.php");
        exit;
    } elseif ($username == "admin" && $password == "password123") {
        $_SESSION["login_user"] = $username;
        header("Location: catalogo.php");
        exit;
    } else {
        $errore = "Username o password errati";
    }
}

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login amministratore</title>
</head>
<body>
    <h1>Login amministratore</h1>

    <form method="POST" action="login.php">
        <label>Username:</label>
        <input type="text" name="username" required><br>

        <label>Password:</label>
        <input type="password" name="password" required><br>

        <input type="submit" value="Accedi">
    </form>

    <?php
    if ($errore != "") {
        echo $errore;
    }
    ?>
</body>
</html>
