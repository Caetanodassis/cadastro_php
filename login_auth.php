<?php
session_start();
include('config.php');

if (php_sapi_name() === 'cli' || !isset($_SERVER['REQUEST_METHOD'])) {
    die("Este script deve ser acessado via navegador web com o formulário de login.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = pg_escape_string($_POST['usuario']);
    $senha = $_POST['senha'];

    $result = pg_query($conn, "SELECT * FROM funcionarios WHERE usuario = '$usuario'");
    $user = pg_fetch_assoc($result);

    // Nota: Em produção, use password_verify($senha, $user['senha'])
    if ($user && $senha === $user['senha']) {
        $_SESSION['admin'] = $user['nome'];
        header("Location: listagem.php");
        exit;
    } else {
        echo "<script>alert('Usuário ou senha inválidos!'); window.location='index.php';</script>";
        exit;
    }
}
?>