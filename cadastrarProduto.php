<?php

include("conn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"] ?? null;
    $categoria = $_POST["categoria"] ?? null;
    $valor = $_POST["valor"] ?? null;
    $quantidade = $_POST["quantidade"] ?? null;

    //  echo "$nome <br> $categoria <br> $valor <br> $quantidade"; 

    if ($nome && $categoria && $valor && $quantidade) {
        $stmt = $conn->prepare("INSERT INTO tab_produtos (nome_produto, id_categoria, valor, quantidade) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sidi", $nome, $categoria, $valor, $quantidade);

        $stmt->execute();

        header("Location:listaProduto.php?cadastro=ok");
        } else {
            header("Location:listaProduto.php?cadastro=erro");
        }
}


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOJADB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Cadastro de Produto</h4>
                    </div>

                    <div class="card-body">

                        <form method="POST">

                            <div class="mb-3">
                                <label for="nome" class="form-label">
                                    Nome
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="nome"
                                    name="nome"
                                    maxlength="50"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="categoria" class="form-label">
                                    Categoria
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="categoria"
                                    name="categoria"
                                    maxlength="50"
                                    required
                                >
                            </div>


                            <div class="mb-3">
                                <label for="valor" class="form-label">
                                    Valor
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="valor"
                                    name="valor"
                                    step="0.01"
                                    min="0"
                                    required
                                >
                            </div>

                                <div class="mb-3">
                                <label for="quantidade" class="form-label">
                                    quantidade
                                </label>

                                <input
                                    type="number"
                                    class="form-control"
                                    id="quantidade"
                                    name="quantidade"
                                    min="0"
                                    required
                                >
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">
                                    Cadastrar
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>