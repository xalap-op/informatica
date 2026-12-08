<?php
include 'connessione.php';

$id = $_GET["id"];
$errore = "";

$query = $db->prepare("SELECT * FROM prodotto WHERE id = ?");
$query->execute([$id]);
$prodotto = $query->fetch(PDO::FETCH_ASSOC);

if (!$prodotto) {
    exit("Prodotto non trovato");
}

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
            "UPDATE prodotto
             SET nome = ?, descrizione = ?, prezzo = ?, categoria = ?
             WHERE id = ?"
        );
        $query->execute([$nome, $descrizione, $prezzo, $categoria, $id]);

        header("Location: index.php?messaggio=modificato");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Modifica prodotto</title>
</head>
<body>
    <h1>Modifica prodotto</h1>

    <form method="post">
        <label>Nome:</label>
        <input type="text" name="nome"
               value="<?= htmlspecialchars($prodotto["nome"]) ?>" required><br>

        <label>Descrizione:</label>
        <textarea name="descrizione"><?= htmlspecialchars($prodotto["descrizione"] ?? "") ?></textarea><br>

        <label>Prezzo:</label>
        <input type="number" name="prezzo" min="0" step="0.01"
               value="<?= htmlspecialchars($prodotto["prezzo"]) ?>" required><br>

        <label>Categoria:</label>
        <select name="categoria" required>
            <?php foreach ($categorie as $categoria): ?>
                <option value="<?= htmlspecialchars($categoria) ?>"
                    <?= $prodotto["categoria"] == $categoria ? "selected" : "" ?>>
                    <?= htmlspecialchars($categoria) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Salva modifiche</button>
    </form>

    <?php
    if ($errore != "") {
        echo $errore;
    }
    ?>

    <p><a href="index.php">Torna al catalogo</a></p>
</body>
</html>
