<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Produtos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">


        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Produtos Cadastrados</h4>

            <button class="btn btn-light btn-sm">
                <a href="cadastrarProduto.php?id=0" class="btn btn-light btn-sm">
                    Novo Produto
                    <i class="bi bi-pencil-square"></i>
                </a>
            </button>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Valor</th>
                            <th>quantidade</th>
                            <th width="120">Editar</th>
                            <th width="120">Excluir</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    include("conn.php");

                    $sql = "SELECT * FROM tab_produtos";
                    $result = $conn->query($sql);
                    
                    while($linha = $result->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $linha['id_produto']; ?></td>
                            <td><?= $linha['nome_produto']; ?></td>
                            <td><?= $linha['id_categoria']; ?></td>
                            <td><?= $linha['valor'] ?></td>
                            <td><?= $linha['quantidade'] ?></td>

                            <td class="text-center">
                                <a href="editarProduto.php?id=<?= $linha["id_produto"] ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                    Editar
                                </a>
                            </td> 
    
                            <td class="text-center">
                                <a href="excluirProduto.php?id=<?= $linha["id_produto"] ?>" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                    Excluir
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>