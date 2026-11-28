<?php
$host = 'db';
$db = 'helpdesk_db';
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar no banco Docker: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['titulo'])) {
    $titulo = trim($_POST['titulo']);
    $setor = trim($_POST['setor'] ?? '');
    $prioridade = $_POST['prioridade'] ?? 'Baixa';

    if ($titulo !== '' && $setor !== '') {
        $stmt = $pdo->prepare(
            "INSERT INTO chamados (titulo, setor, prioridade) VALUES (?, ?, ?)"
        );
        $stmt->execute([$titulo, $setor, $prioridade]);
        header("Location: index.php?sucesso=1");
        exit;
    }
}

$chamados = $pdo->query(
    "SELECT * FROM chamados ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk TI</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: #f9fafb;
            color: #222;
        }
        .card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        input, select, button {
            padding: 10px;
            margin: 6px 0;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #0056b3;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
        }
        button:hover { background: #004494; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
        }
        th, td {
            border: 1px solid #e0e0e0;
            padding: 10px;
            text-align: left;
        }
        th { background: #0056b3; color: white; }
        .badge {
            background: #e3f2fd;
            color: #0d47a1;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 13px;
        }
        .sucesso {
            color: #155724;
            background: #d4edda;
            padding: 10px;
            border-radius: 4px;
        }
        @media (max-width: 650px) {
            body { margin: 10px auto; }
            table { font-size: 12px; }
            th, td { padding: 6px; }
        }
    </style>
</head>
<body>
<div class="card">
    <h2>🖥️ HelpDesk TI <span class="badge">Rodando via Docker</span></h2>
    <p>Sistema de abertura de chamados técnicos utilizando PHP 8.2 + MySQL 8.0 em contêineres.</p>

    <?php if (isset($_GET['sucesso'])): ?>
        <p class="sucesso">Chamado técnico registrado com sucesso no banco MySQL do Docker!</p>
    <?php endif; ?>

    <h3>Abrir novo chamado</h3>
    <form method="POST">
        <input type="text" name="titulo" placeholder="Descreva o problema técnico" required>
        <input type="text" name="setor" placeholder="Local / Laboratório" required>
        <select name="prioridade">
            <option value="Baixa">Prioridade Baixa</option>
            <option value="Média">Prioridade Média</option>
            <option value="Alta">Prioridade Alta</option>
        </select>
        <button type="submit">Registrar Chamado</button>
    </form>

    <h3>Chamados cadastrados</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Problema Relatado</th>
                <th>Setor</th>
                <th>Prioridade</th>
                <th>Data de Abertura</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chamados as $c): ?>
            <tr>
                <td><?= htmlspecialchars((string)$c['id']) ?></td>
                <td><?= htmlspecialchars($c['titulo']) ?></td>
                <td><?= htmlspecialchars($c['setor']) ?></td>
                <td><?= htmlspecialchars($c['prioridade']) ?></td>
                <td><?= htmlspecialchars($c['data_abertura']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
