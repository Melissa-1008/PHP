<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idade = (int) $_POST["idade"];
    
   
    if ($idade >= 18) {
        $resultado = "Maior de idade";
    } else {
        $resultado = "Menor de idade";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verificação de Idade</title>
</head>
<body>
    <h1>Verificação de Idade</h1>
    
    <form method="post">
        <label for="idade">Digite sua idade:</label>
        <input type="number" id="idade" name="idade" required>
        <button type="submit">Verificar</button>
    </form>
    
    <?php if (isset($resultado)): ?>
        <h2>Resultado: <?php echo $resultado; ?></h2>
    <?php endif; ?>
</body>
</html>

