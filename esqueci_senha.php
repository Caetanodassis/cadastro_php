<?php
if ($_POST) {
    echo "<script>alert('Instruções enviadas para o seu e-mail!'); window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card p-4 shadow-sm" style="width: 400px;">
        <h5 class="text-center mb-3">Recuperar Senha</h5>
        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Digite seu e-mail" required>
            <button class="btn btn-primary w-100">Enviar Link de Recuperação</button>
            <div class="text-center mt-3"><a href="index.php">Voltar ao Login</a></div>
        </form>
    </div>
</body>
</html>