<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = (int) $_POST["numero"];
    
    if ($numero % 2 == 0) {
        $resultado = "Par";
    } else {
        $resultado = "Ímpar";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Par ou Ímpar</title>
</head>
<body>
    <h1>Verificar Número Par ou Ímpar</h1>
    
    <form method="post">
        <label for="numero">Digite um número inteiro:</label>
        <input type="number" id="numero" name="numero" required>
        <button type="submit">Verificar</button>
    </form>
    
    <?php if (isset($resultado)): ?>
        <h2>Resultado: <?php echo $numero . " é " . $resultado; ?></h2>
    <?php endif; ?>
</body>
</html>