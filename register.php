<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if (!empty($username) && !empty($password)) {

        $user = [
            "username" => $username,
            "password" => password_hash($password, PASSWORD_BCRYPT)
        ];

        // lưu cookie 7 ngày
        setcookie("user", json_encode($user), time() + (86400 * 7), "/");

        echo "<p style='color:green'>Đăng ký thành công. 
        <a href='login.php'>Đăng nhập</a></p>";
    } else {
        echo "<p style='color:red'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

<h2>Register</h2>

<form method="post">

    Tên đăng nhập:
    <input type="text" name="username" required>
    <br><br>

    Mật khẩu:
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Đăng ký</button>

</form>