<?php
session_start();
session_destroy();
header("Location: example.html");
exit();
?>
