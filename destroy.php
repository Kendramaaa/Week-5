<?php
require_once 'start.php';

session_unset();
session_abort();

echo "Session telah dihapus.";
?>