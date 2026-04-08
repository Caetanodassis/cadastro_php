<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Funcionário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-custom { background-color: #2c4a85; color: white; padding: 10px; }
        .card-custom { border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-top: 30px; }
    </style>
</head>
<body>
    <nav class="navbar-custom"><strong>Cadastro de Funcionários</strong></nav>
    <div class="container">
        <div class="card card-custom p-4">
            <h5 style="color: #2c4a85;"><i class="bi bi-person"></i> Cadastro de Funcionários</h5>
            <hr>
            <form action="salvar.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ID: <strong>Automático</strong></label>
                        <input type="text" name="nome" class="form-control" placeholder="Nome Completo" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cargo</label>
                        <select name="cargo" class="form-select">
                            <option value="Administrador">Administrador</option>
                            <option value="Gerente">Gerente</option>
                            <option value="Assistente">Assistente</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">E-mail Principal</label>
                        <input type="email" name="email_p" class="form-control" placeholder="email@empresa.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Situação</label><br>
                        <input type="radio" name="situacao" value="t" checked> Ativo 
                        <input type="radio" name="situacao" value="f" class="ms-3"> Inativo
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #4a76c5;">Salvar</button>
                    <a href="listagem.php" class="btn btn-light border ms-2">Voltar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>