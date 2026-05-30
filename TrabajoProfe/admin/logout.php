<?php
session_start();
session_destroy();
header('Location: /TrabajoProfe/admin/login.php');
exit;