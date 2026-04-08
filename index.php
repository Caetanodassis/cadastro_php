<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Cadastro de Funcionários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f0f2f5; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card { 
            width: 380px; 
            padding: 40px 30px; 
            border-radius: 10px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            background: #fff; 
        }
        .icon-header { 
            text-align: center; 
            color: #2c4a85; 
            margin-bottom: 30px; 
        }
        .icon-header i { 
            font-size: 70px; 
        }
        .btn-entrar { 
            background-color: #4a76c5; 
            border: none; 
            color: white; 
            width: 100%; 
            padding: 12px; 
            font-weight: bold;
            border-radius: 5px; 
            transition: 0.3s;
        }
        .btn-entrar:hover { 
            background-color: #3b5da3; 
        }
        .footer-links { 
            text-align: center; 
            margin-top: 25px; 
            padding-top: 15px; 
            border-top: 1px solid #eee; 
        }
        .footer-links a { 
            color: #4a76c5; 
            text-decoration: none; 
            font-size: 14px; 
        }
        .footer-links a:hover { 
            text-decoration: underline; 
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="icon-header">
            <i class="bi bi-person-circle"></i>
            <h4 class="mt-3">Cadastro de Funcionários</h4>
        </div>

        <form action="login_auth.php" method="POST">
            <div class="input-group mb-3">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                <input type="text" name="usuario" class="form-control border-start-0 ps-0" placeholder="Usuário" required>
            </div>
            
            <div class="input-group mb-4">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                <input type="password" name="senha" class="form-control border-start-0 ps-0" placeholder="Senha" required>
            </div>

            <button type="submit" class="btn-entrar">ENTRAR</button>
        </form>

        <div class="footer-links">
            <a href="esqueci_senha.php">Esqueci minha senha</a>
        </div>
    </div>

</body>
</html>