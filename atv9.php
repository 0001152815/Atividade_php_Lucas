<?php
// Atv 9 - Processamento do formulário
$saudacao = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']); 
    $saudacao = "Olá, " . $nome . "! Seja muito bem-vindo(a).";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Saudação</title>
    <style>
        body { font-family: sans-serif; margin: 40px; line-height: 1.6; }
        .mensagem { color: green; font-weight: bold; font-size: 1.2em; margin-bottom: 20px; }
    </style>
</head>
<body>

    <h2>Gerador de Saudação</h2>

    <?php if ($saudacao): ?>
        <div class="mensagem">
            <?php echo $saudacao; ?>
        </div>
    <?php endif; ?>

    <form action="" method="post">
        <label for="nome">Digite seu nome:</label><br><br>
        <input type="text" id="nome" name="nome" placeholder="Seu nome aqui" required>
        <br><br>
        <button type="submit">Enviar Saudação</button>
    </form>

</body>
</html>