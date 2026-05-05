<?php
session_start();
session_destroy();
header("Location: /smartshop/index.php");
exit();
?>