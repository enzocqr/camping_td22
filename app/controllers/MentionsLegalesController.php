<?php
ob_start();
require __DIR__ . '/../views/mentions-legales.php';
$content = ob_get_clean();
require __DIR__ . '/../views/layout/main.php';