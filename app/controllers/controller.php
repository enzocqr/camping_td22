<?php
    ob_start();
    include __DIR__ . '/../views/view';
    $content = ob_get_clean();
?>

