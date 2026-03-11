<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (isset($_COOKIE["user"])) {

        $savedUser = json_decode($_COOKIE["user"], true);

        if (
            $username == $savedUser["username"] &&
            password_verify($password, $savedUser["password"])
        ) {

            $_SESSION["user"] = [
                "username" => $savedUser["username"],
                "logged_in" => true,
                "login_time" => time()
            ];

            header("Location: product.php");
            exit;
        } else {
            $message = "<p style='color:red'>Sai tài khoản hoặc mật khẩu</p>";
        }
    } else {
        $message = "<p style='color:red'>Chưa có tài khoản. Hãy đăng ký.</p>";
    }
}
?>

<h2>Login</h2>

<?= $message ?>

<form method="post">

    Tên đăng nhập:
    <input type="text" name="username" required>
    <br><br>

    Mật khẩu:
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>

</form>

<p><a href="register.php">Register</a></p>