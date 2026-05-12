<?php
session_start();
session_destroy();
header('Location: /Ryzhikovphp/coursepoint/login.php');
exit;
