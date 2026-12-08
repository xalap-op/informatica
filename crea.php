<?php
include 'connessione.php';

$errore = "";

$categorie = $db->query(
    "SELECT DISTINCT categoria FROM prodotto ORDER BY categoria"
)->fetchAll(PDO::FETCH_COLUMN);

if (isset($_POST["nome"])) {
    $nome = trim($_POST["nome"]);
    $descrizione = trim($_POST["descrizione"]);
    $prezzo = $_POST["prezzo"];
    $categoria = trim($_POST["categoria"]);

    if ($nome == "" || $categoria == "" || !is_numeric($prezzo) || $prezzo < 0) {
        $errore = "Inserisci dati validi e un prezzo non negativo.";
    } else {
        $query = $db->prepare(
            "INSERT INTO prodotto (nome, descrizione, prezzo, categoria)
             VALUES (?, ?, ?, ?)"
        );
        $query->execute([$nome, $descrizione, $prezzo, $categoria]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Aggiungi prodotto</title>
</head>
<body>
    <h1>Aggiungi prodotto</h1>

    <form method="post" action="crea.php">
        <label>Nome:</label>
        <input type="text" name="nome" maxlength="150" required><br>

        <label>Descrizione:</label>
        <textarea name="descrizione"></textarea><br>

        <label>Prezzo:</label>
        <input type="number" name="prezzo" min="0" step="0.01" required><br>

        <label>Categoria:</label>
        <select name="categoria">
            <option value="">Seleziona una categoria</option>
            <?php foreach ($categorie as $categoria): ?>
                <option value="<?= htmlspecialchars($categoria) ?>">
                    <?= htmlspecialchars($categoria) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p>Oppure inserisci una categoria nuova:</p>
        <input type="text" name="categoria" maxlength="100">

        <button type="submit">Aggiungi</button>
    </form>

    <?php
    if ($errore != "") {
        echo $errore;
    }
    ?>

    <p><a href="index.php">Torna al catalogo</a></p>
</body>
</html>
