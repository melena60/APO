<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $idade = $_POST["idade"];
    $nasc = $_POST["nasc"];
    $nacionalidade = $_POST["nacionalidade"];
    $sexo = $_POST["sexo"];
    $estado = $_POST["estado"];
    $cidade = $_POST["cidade"];
    $email = $_POST["email"];
    $objetivo = $_POST["objetivo"];
    $formacoes = $_POST["formacao"] ?? [];
    $experiencias = $_POST["experiencia"] ?? [];

    $fotoCaminho = "";
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === 0) {
        // Cria a pasta uploads se não existir
        if (!file_exists("uploads")) {
            mkdir("uploads", 0777, true);
        }
        $fotoCaminho = "uploads/" . basename($_FILES["foto"]["name"]);
        move_uploaded_file($_FILES["foto"]["tmp_name"], $fotoCaminho);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Currículo de <?= htmlspecialchars($nome) ?></title>
    <link rel="stylesheet" href="curriculo.css">
</head>
<body>
<div class="card-dados">
    <h2>Currículo de <?= htmlspecialchars($nome) ?></h2>

    <?php if ($fotoCaminho): ?>
        <img src="<?= $fotoCaminho ?>" alt="Foto" style="width:100px; border-radius:50%;"><br><br>
    <?php endif; ?>

    <p><strong>Idade:</strong> <?= htmlspecialchars($idade) ?> anos</p>
    <p><strong>Data de nascimento:</strong> <?= htmlspecialchars($nasc) ?></p>
    <p><strong>Nacionalidade:</strong> <?= htmlspecialchars($nacionalidade) ?></p>
    <p><strong>Gênero:</strong> <?= htmlspecialchars($sexo) ?></p>
    <p><strong>Cidade:</strong> <?= htmlspecialchars($cidade) ?> - <?= htmlspecialchars($estado) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>

    <h3>Objetivo</h3>
    <p><?= nl2br(htmlspecialchars($objetivo)) ?></p>

    <h3>Formação Acadêmica</h3>
    <ul>
        <?php foreach ($formacoes as $f): ?>
            <li><?= htmlspecialchars($f) ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Experiência Profissional</h3>
    <ul>
        <?php foreach ($experiencias as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>

    <button onclick="window.print()" class="botao-salvar">📄 Baixar Currículo (PDF)</button>
</div>
</body>
</html>
