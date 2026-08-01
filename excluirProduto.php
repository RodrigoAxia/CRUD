<?php

include("conn.php");

$id=0;
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $stmt = $conn->prepare("DELETE FROM tab_produtos WHERE id_produto = ?");
    $stmt->bind_param("i", $id);
    
    $stmt->execute();

    header("Location:listaProduto.php?delete=ok");
}