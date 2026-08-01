<?php

include("conn.php");
$id=0;
if(isset($_GET["id"])){
    $id = $_GET["id"];
}
if($id == 0){
    header("Location:listaProduto.php");
}

$stmt = $conn->prepare("SELECT * FROM tab_produtos WHERE id_produto = ?");
$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();
$linha = $result->fetch_assoc();


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Editar Produto</h4>
                    </div>

                    <div class="card-body">

                        <form action="updateProduto.php" method="POST">


                            <div class="mb-3">
                                <label for="id" class="form-label">
                                    ID
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="id"
                                    name="id"
                                    value="<?= $id ?>"
                                    readonly
                                >
                            </div>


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
                                    value="<?= $linha['nome_produto'] ?>"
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
                                    value="<?= $linha['id_categoria'] ?>"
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
                                    value="<?= $linha['valor'] ?>"
                                    required
                                >
                            </div>


                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">
                                    Salvar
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