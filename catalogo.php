<?php
session_start();

$host = 'localhost';
$dbname = 'Negozio';
$username = 'root';
$password = '';

$db = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

$descrizioneScelta = $_GET['descrizione'] ?? '';

$descrizioni = $db->query(
    "SELECT DISTINCT descrizione FROM Prodotti ORDER BY descrizione"
)->fetchAll(PDO::FETCH_COLUMN);

if ($descrizioneScelta !== '') {
    $query = $db->prepare(
        "SELECT id_prodotto, descrizione, prezzo
         FROM Prodotti
         WHERE descrizione = ?"
    );
    $query->execute([$descrizioneScelta]);
    $listino = $query->fetchAll(PDO::FETCH_ASSOC);
} else {
    $listino = $db->query(
        "SELECT id_prodotto, descrizione, prezzo FROM Prodotti"
    )->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo</title>
</head>
<body>

    <form method="get">
    <label for="descrizione">Filtra per descrizione:</label>

    <select name="descrizione" id="descrizione">
        <option value="">Tutti i prodotti</option>

        <?php foreach ($descrizioni as $descrizione): ?>
            <option value="<?= htmlspecialchars($descrizione) ?>"
                <?= $descrizioneScelta === $descrizione ? 'selected' : '' ?>>
                <?= htmlspecialchars($descrizione) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filtra</button>
</form>


    <div class="catalogo">
    <?php foreach ($listino as $prodotto) {
        echo "
        <div class='card'>
            <h2>" . htmlspecialchars($prodotto['descrizione']) . "</h2>
            <p>ID: " . (int) $prodotto['id_prodotto'] . "</p>
            <p>Prezzo: €" . htmlspecialchars($prodotto['prezzo']) . "</p>

            <form action='checkout.php' method='post'>
                <input
                    type='hidden'
                    name='id_prodotto'
                    value='" . (int) $prodotto['id_prodotto'] . "'
                >

                <button type='button'
                        onclick='this.nextElementSibling.stepDown()'>−</button>

                <input type='number' name='quantita' value='1' min='1'>

                <button type='button'
                        onclick='this.previousElementSibling.stepUp()'>+</button>

                <button type='submit'>Aggiungi al carrello</button>
            </form>
        </div>";
    } ?>
    </div>

</body>
</html>
