<?php
session_destroy();
header('Location: ?module=appointments&page=home');
exit;
?>