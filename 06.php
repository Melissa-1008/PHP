<?php
$usuario_correto = 'admin';
$senha_correta = '1234';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];
    
 
    if ($usuario == $usuario_correto && $senha == $senha_correta) {
        $mensagem = "Acesso permitido";
        $classe = "sucesso";
    } else {
        $mensagem = "Acesso negado";
        $classe = "erro";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Login</title>
</head>
<body>
    <div class="login-form">
        <h2>Login do Sistema</h2>
        
        <form method="post">
            <div class="form-group">
                <label for="usuario">Usuário:</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>
            
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            
            <button type="submit">Entrar</button>
        </form>
         
        <0?php if (isset($mensagem)): ?>
            <div class="<?php echo $classe; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>
        
            <strong>Credenciais de teste:</strong><br>
            Usuário: admin<br>
            Senha: 1234
        </div>
    </div>
</body>
</html>