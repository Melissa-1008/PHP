<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = (int) $_POST["numero"];
    
    if ($numero >= 0) {
        $resultado = "Número positivo";
    } else {
        $resultado = "Número negativo";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Positivo ou Negativo</title>
</head>
<body>
    <h1>Verificar Número Positivo ou Negativo</h1>
    
    <form method="post">
        <label for="numero">Digite um número inteiro:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit">Verificar</button>
    </form>
    
    <?php if (isset($resultado)): ?>
        <h2>Resultado: <?php echo $resultado; ?></h2>
    <?php endif; ?>
</body>
</html>