<?php
$naam = '';
$aantal = '';

if (isset($_POST['naam']) && isset($_POST['aantal'])) {
    $naam = htmlspecialchars($_POST['naam']);
    $aantal = htmlspecialchars($_POST['aantal']);
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulier verwerken</title>
</head>
<body>
    <h1>Formulier verwerken</h1>

    <form method="POST" action="">
        <label for="naam">Naam:</label>
        <input type="text" name="naam" id="naam" required>

        <br><br>

        <label for="aantal">Aantal:</label>
        <input type="number" name="aantal" id="aantal">

        <br><br>

        <button type="submit">Verzenden</button>
    </form>

    <?php if (isset($_POST['naam']) && isset($_POST['aantal'])): ?>
        <p>Naam: <?= $naam ?></p>
        <p>Aantal: <?= $aantal ?></p>
    <?php endif; ?>
</body>
</html>