<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nota = (float) $_POST["nota"];

    if ($nota >= 7) {
        $resultado = "Aprovado";
        $classe = "aprovado";
    } else {
        $resultado = "Reprovado";
        $classe = "reprovado";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resultado do Aluno</title>
    <style>
        .aprovado { color: green; font-weight: bold; }
        .reprovado { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Sistema de Avaliação</h1>
    
    <form method="post">
        <label for="nota">Digite a nota do aluno (0 a 10):</label>
        <input type="number" id="nota" name="nota" min="0" max="10" step="0.1" required>
        <button type="submit">Verificar</button>
    </form>
    
    <?php if (isset($resultado)): ?>
        <h2 class="<?php echo $classe; ?>">
            Nota: <?php echo number_format($nota, 1); ?> - <?php echo $resultado; ?>
        </h2>
    <?php endif; ?>
</body>
</html>