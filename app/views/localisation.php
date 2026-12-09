<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan du camping</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="plan">
        <img src="img/preview_camping.png" alt="Plan du camping">
        <?php foreach ($points as $point) : ?>
            <div class="point" style="left: <?= $point['x'] ?>%; top: <?= $point['y'] ?>%"><?= $point['nom'] ?></div>
        <?php endforeach; ?>
    </div>
</body>

</html>