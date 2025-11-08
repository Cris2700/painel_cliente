<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'cliente') {
    header('Location: login.php');
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1:3316;dbname=clinica_1;charset=utf8mb4",
        "root", "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $usuario_id = $_SESSION['id'];

    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE id = :id");
    $stmt->execute(['id' => $usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        die("Usuário não encontrado.");
    }

} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Meus Dados</title>
    <link rel="stylesheet" href="meus_dados.css">
</head>

<body>

    <div class="container">
        <h2><span>👤</span> Meus Dados</h2>

        <div class="info-item">
            <span class="info-label">Nome da Criança</span>
            <span class="info-value"><?= htmlspecialchars($usuario['nome_crianca']); ?></span>
        </div>


        <div class="info-item">
            <span class="info-label">Data de Nascimento</span>
            <span class="info-value"><?= date('d/m/Y', strtotime($usuario['data_nascimento'])); ?></span>
        </div>

        
        <div class="info-item">
            <span class="info-label">Sexo</span>
            <span class="info-value">
                <?= htmlspecialchars($usuario['sexo'] ?? 'Não informado'); ?>
            </span>
        </div>

        <div class="info-item">
            <span class="info-label">Nome do Responsável</span>
            <span class="info-value"><?= htmlspecialchars($usuario['nome_responsavel']); ?></span>
        </div>


        <div class="info-item">
            <span class="info-label">CPF</span>
            <span class="info-value"><?= htmlspecialchars($usuario['cpf']); ?></span>
        </div>



        <div class="info-item">
            <span class="info-label">Telefone</span>
            <span class="info-value"><?= htmlspecialchars($usuario['telefone']); ?></span>
        </div>

        <div class="info-item">
            <span class="info-label">E-mail</span>
            <span class="info-value"><?= htmlspecialchars($usuario['email']); ?></span>
        </div>

        <div class="info-item">
            <span class="info-label">Endereço</span>
            <span class="info-value">
                <?= htmlspecialchars($usuario['rua']); ?>, <?= htmlspecialchars($usuario['bairro']); ?><br>
                <?= htmlspecialchars($usuario['cidade']); ?> - <?= htmlspecialchars($usuario['estado']); ?>,
                <?= htmlspecialchars($usuario['cep']); ?>
            </span>
        </div>

       

        <div class="info-item">
            <div class="info-label">Cadastrado em</div>
            <div class="info-value"><?= date('d/m/Y H:i', strtotime($usuario['criado_em'])) ?></div>
        </div>

        <a href="painel_cliente.php" class="back-btn">⬅ Voltar à Carteirinha</a>
    </div>

</body>

</html>