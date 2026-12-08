<?php
include 'connessione.php';

$ricerca = "";
$categoriaScelta = "";

if (isset($_GET["ricerca"])) {
    $ricerca = $_GET["ricerca"];
}

if (isset($_GET["categoria"])) {
    $categoriaScelta = $_GET["categoria"];
}

$categorie = $db->query(
    "SELECT DISTINCT categoria FROM prodotto ORDER BY categoria"
)->fetchAll(PDO::FETCH_COLUMN);

if ($ricerca != "") {
    $query = $db->prepare(
        "SELECT * FROM prodotto WHERE nome LIKE ? ORDER BY id"
    );
    $query->execute(["%" . $ricerca . "%"]);
    $prodotti = $query->fetchAll(PDO::FETCH_ASSOC);
} elseif ($categoriaScelta != "") {
    $query = $db->prepare(
        "SELECT * FROM prodotto WHERE categoria = ? ORDER BY id"
    );
    $query->execute([$categoriaScelta]);
    $prodotti = $query->fetchAll(PDO::FETCH_ASSOC);
} else {
    $prodotti = $db->query(
        "SELECT * FROM prodotto ORDER BY id"
    )->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Catalogo prodotti</title>
</head>
<body>
    <h1>Catalogo prodotti</h1>

    <form method="get" action="index.php">
        <label>Cerca per nome:</label>
        <input type="text" name="ricerca">

        <label>Filtra per categoria:</label>
        <select name="categoria">
            <option value="">Tutte le categorie</option>

            <?php foreach ($categorie as $categoria): ?>
                <option value="<?= htmlspecialchars($categoria) ?>">
                    <?= htmlspecialchars($categoria) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Cerca</button>
    </form>

    <p><a href="crea.php">Aggiungi un prodotto</a></p>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrizione</th>
            <th>Prezzo</th>
            <th>Categoria</th>
            <th>Azioni</th>
        </tr>

        <?php foreach ($prodotti as $prodotto): ?>
            <tr>
                <td><?= (int) $prodotto["id"] ?></td>
                <td><?= htmlspecialchars($prodotto["nome"]) ?></td>
                <td><?= htmlspecialchars($prodotto["descrizione"] ?? "") ?></td>
                <td>€<?= htmlspecialchars($prodotto["prezzo"]) ?></td>
                <td><?= htmlspecialchars($prodotto["categoria"]) ?></td>
                <td>
                    <a href="modifica.php?id=<?= (int) $prodotto["id"] ?>">Modifica</a>

                    <form method="post" action="elimina.php"
                          style="display:inline"
                          onsubmit="return confirm('Vuoi eliminare questo prodotto?')">
                        <input type="hidden" name="id"
                               value="<?= (int) $prodotto["id"] ?>">
                        <button type="submit">Elimina</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="logout.php">Esci</a></p>
</body>
</html>
