<?php

include("conn.php");

$id=0;
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $stmt = $conn->prepare("DELETE FROM tab_categorias WHERE id_categoria = ?");
    $stmt->bind_param("i", $id);
    
    $stmt->execute();

    header("Location:listaCategoria.php?delete=ok");
}