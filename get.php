<?php
require_once 'start.php';

if (isset($_SESSION['username']) && isset($_SESSION['favorite_color'])) {
    echo "Username: " . $_SESSION["username"] ."<br>";
    echo "Warna Favorite: " . $_SESSION['favorite_color'];
} else {
    echo "Session belum diatur.";
}
?>