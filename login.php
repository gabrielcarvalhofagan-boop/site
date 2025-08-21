<?php
session_start();
require __DIR__ . "/conexao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 300px;
            text-align: center;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px;
            border: none;
            background: #28a745;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #1e7e34;
        }
        .msg {
            margin-top: 15px;
            color: green;
        }
        .error {
            color: red;
        }
        a {
            display: block;
            margin-top: 10px;
            color: #007BFF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="senha" placeholder="Senha" required><br>
            <button type="submit" name="entrar">Entrar</button>
        </form>
        <a href="cadastro.php">Não tem conta? Cadastre-se</a>

        <?php
        if (isset($_POST['entrar'])) {
            $email = $_POST['email'];
            $senha_digitada = $_POST['senha'];

            $sql = "SELECT * FROM usuarios WHERE email='$email'";
            $result = mysqli_query($conect, $sql);

            if (mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);

                if (password_verify($senha_digitada, $user['senha'])) {
                    $_SESSION['usuario'] = $user['email'];
                    echo "<p class='msg'>Bem-vindo, " . $user['email'] . "!</p>";
                   header("Location: home.php"); 
                } else {
                    echo "<p class='error'>Senha incorreta!</p>";
                }
            } else {
                echo "<p class='error'>Usuário não encontrado!</p>";
            }
        }
        ?>
    </div>
</body>
</html>