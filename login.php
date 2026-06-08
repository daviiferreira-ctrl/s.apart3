<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de login</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Estilos adicionais para garantir que o layout fique perfeito e centralizado */
        .login-body {
            background: linear-gradient(135deg, #a7d7c5 0%, #f6f5ef 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .login-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
            text-align: center;
        }

        .login-container h2 {
            color: #9bc4b6;
            margin-bottom: 25px;
            font-size: 24px;
        }

        .login-container label {
            display: block;
            text-align: left;
            color: #4a5568;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .login-container input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            background-color: #f8fafc;
            box-sizing: border-box;
        }

        .login-container button {
            background-color: #e3a7cb;
            color: white;
            border: none;
            padding: 14px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-container button:hover {
            background-color: #d294ba;
        }

        .conta {
            margin-top: 20px;
            font-size: 14px;
        }

        .conta a {
            color: #e3a7cb;
            text-decoration: none;
            font-weight: bold;
        }

        .conta a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="login-body">
    <div class="login-container">
        <h2>Login do Vetket</h2>        

        <form method="POST" action="verificalogin.php">
            <label for="usuario">Usuário:</label>
            <input type="text" name="usuario" id="usuario" required placeholder="Digite seu usuário">

            <label for="senha">Senha:</label>
            <input type="password" name="senha" id="senha" required placeholder="Digite sua senha">

            <button href="base.html"type="submit">Entrar</button>
            
            <div class="conta">
                <span class="mensagem">Não tem conta?</span> 
                <a href="cadastro.php">cadastre-se</a>   
            </div>
        </form>
    </div>
</body>
</html>