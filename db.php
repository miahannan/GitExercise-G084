<?php
$conn = new mysqli("localhost", "root", "", "fixyourgrammar");
if ($conn->connect_error) {
    die("DB failed");
}
?>