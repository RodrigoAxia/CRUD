<?php

include("conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"] ?? null;
    $id = $_POST["id"] ?? null;

    if ($id && $nome) {
        $stmt = $conn->prepare("UPDATE tab_categorias SET nome_categoria=? WHERE id_categoria=?");
        $stmt->bind_param("si", $nome, $id);

        $stmt->execute();

        $result = $stmt->get_result();

        header("Location:listaCategoria.php?update=ok");
        } else {
            header("Location:listaCategoria.php?update=erro");
        }
    }