<?php
include 'connessione.php';

if (isset($_POST["id"])) {
    $id = $_POST["id"];

    $query = $db->prepare("DELETE FROM prodotto WHERE id = ?");
    $query->execute([$id]);
}

header("Location: index.php");
exit;
?>
