<?php
session_start();
session_unset();
session_destroy();
header("Location: /pizzeria/index.php");
exit;
