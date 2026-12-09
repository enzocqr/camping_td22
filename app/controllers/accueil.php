<?php
    function accueil(){
        ob_start();
        include __DIR__ . '/../views/accueil.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layout/main.php';
    }
?>

