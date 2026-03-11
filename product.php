<?php
session_start();

if (!isset($_SESSION["user"]) || !$_SESSION["user"]["logged_in"]) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION["user"];
?>

<h2>ALL PRODUCTS</h2>

<hr>

<div>
    <h3>Product 101</h3>
    <p> 300.5</p>
</div>

<div>
    <h3>wer</h3>
    <p>3400</p>
</div>

<div>
    <h3>Product 202</h3>
    <p>100</p>
</div>