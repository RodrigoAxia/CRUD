<?php

include("conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"] ?? null;
    $categoria = $_POST["categoria"] ?? null;
    $valor = $_POST["valor"] ?? null;
    $id = $_POST["id"] ?? null;
    $quantidade = $_POST["quantidade"] ?? null;

    if ($id && $nome && $categoria && $valor && $quantidade ) {
        $stmt = $conn->prepare("UPDATE tab_produtos SET nome_produto=?, id_categoria=?, valor=?, quantidade=? WHERE id_produto=?");
        $stmt->bind_param("ssdii", $nome, $categoria, $valor, $quantidade, $id);

        $stmt->execute();

        $result = $stmt->get_result();

        header("Location:listaProduto.php?update=ok");
        } else {
            header("Location:listaProduto.php?update=erro");
        }
    }