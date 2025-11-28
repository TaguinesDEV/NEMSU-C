<?php
session_start();
session_unset();
session_destroy();

header("Location: /DCS_SYSTEM/faculty/index.php");
exit();
?>
