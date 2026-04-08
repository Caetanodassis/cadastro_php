<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = pg_escape_string($_POST['nome']);
    $cargo = $_POST['cargo'];
    $email = pg_escape_string($_POST['email_p']);
    $situacao = $_POST['situacao'];

    $sql = "INSERT INTO funcionarios (nome, cargo, email_principal, situacao) VALUES ('$nome', '$cargo', '$email', '$situacao')";
    
    if (pg_query($conn, $sql)) {
        header("Location: listagem.php");
    } else {
        echo "Erro ao gravar: " . pg_last_error($conn);
    }
}
?>