<?php
    ob_start();
    include __DIR__ . '/../views/view.php';
    $content = ob_get_clean();

    include __DIR__ . '/../views/layout/main.php'
?>

