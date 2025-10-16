<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero1 = (int) $_POST["numero1"];
    $numero2 = (int) $_POST["numero2"];
    
    if ($numero1 > $numero2) {
        $resultado = "O maior número é: $numero1";
    } elseif ($numero2 > $numero1) {
        $resultado = "O maior número é: $numero2";
    } else {
        $resultado = "Os números são iguais";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Maior de Dois Números</title>
</head>
<body>
    <h1>Encontrar o Maior de Dois Números</h1>
    
    <form method="post">
        <label for="numero1">Primeiro número:</label>
        <input type="number" id="numero1" name="numero1" required>
        <br><br>
        
        <label for="numero2">Segundo número:</label>
        <input type="number" id="numero2" name="numero2" required>
        <br><br>
        
        <button type="submit">Comparar</button>
    </form>
    
    <?php if (isset($resultado)): ?>
        <h2><?php echo $resultado; ?></h2>
    <?php endif; ?>
</body>
</html>