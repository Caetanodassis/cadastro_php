<?php 
include('config.php'); 

// Lógica de Busca
$busca = isset($_GET['busca']) ? pg_escape_string($_GET['busca']) : '';
$where = $busca ? "WHERE nome ILIKE '%$busca%'" : "";

// Lógica de Paginação
$itens_por_pagina = 5; 
$pagina_atual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_atual - 1) * $itens_por_pagina;

$total_query = pg_query($conn, "SELECT COUNT(*) as total FROM funcionarios $where");
$total_registro = pg_fetch_assoc($total_query)['total'];
$total_paginas = ceil($total_registro / $itens_por_pagina);

$sql = "SELECT * FROM funcionarios $where ORDER BY id ASC LIMIT $itens_por_pagina OFFSET $offset";
$result = pg_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema RH - Listagem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .navbar-custom { background: linear-gradient(to right, #2c4a85, #4a76c5); color: white; padding: 12px; }
        .main-container { background: white; margin: 20px auto; padding: 25px; border-radius: 8px; max-width: 95%; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .badge-ativo { background-color: #78b87c; color: white; padding: 4px 8px; border-radius: 4px; }
        .badge-inativo { background-color: #95a5a6; color: white; padding: 4px 8px; border-radius: 4px; }
        .pagination-box { display: flex; border: 1px solid #dee2e6; border-radius: 4px; width: fit-content; margin: 20px auto; overflow: hidden; }
        .pagination-box a { padding: 8px 15px; text-decoration: none; color: #007bff; border-right: 1px solid #dee2e6; }
        .pagination-box a.active { background-color: #007bff; color: white; }
    </style>
</head>
<body>
<nav class="navbar-custom d-flex justify-content-between">
    <span><strong>Cadastro de Funcionários</strong></span>
    <div>Início | Listagem | Olá, Admin</div>
</nav>

<div class="main-container">
    <h4 style="color: #2c4a85;">Listagem de Funcionários</h4>
    
    <div class="d-flex justify-content-between mb-4">
        <form method="GET" class="input-group" style="width: 60%;">
            <input type="text" name="busca" class="form-control" placeholder="Buscar por nome..." value="<?= $busca ?>">
            <button class="btn btn-primary" style="background-color: #4a76c5;">Pesquisar</button>
        </form>
        <a href="cadastro.php" class="btn btn-primary" style="background-color: #4a76c5;">Novo Funcionário</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Cargo</th>
                <th>E-mail</th>
                <th class="text-center">Situação</th>
                <th class="text-center">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = pg_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['id'] ?>.</td>
                <td style="color: #4a76c5; font-weight: bold;"><?= $row['nome'] ?></td>
                <td><?= $row['cargo'] ?></td>
                <td class="text-muted fst-italic"><?= $row['email_principal'] ?></td>
                <td class="text-center">
                    <span class="<?= $row['situacao'] == 't' ? 'badge-ativo' : 'badge-inativo' ?>">
                        <?= $row['situacao'] == 't' ? 'Ativo' : 'Inativo' ?>
                    </span>
                </td>
                <td class="text-center">
                    <button class="btn btn-sm border"><i class="bi bi-pencil text-primary"></i></button>
                    <button class="btn btn-sm border mx-1"><i class="bi bi-envelope text-dark"></i></button>
                    <button class="btn btn-sm border"><i class="bi bi-trash text-danger"></i></button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="pagination-box">
        <?php for($i = 1; $i <= $total_paginas; $i++): ?>
            <a href="?pagina=<?= $i ?>&busca=<?= $busca ?>" class="<?= ($pagina_atual == $i) ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
</div>
</body>
</html>