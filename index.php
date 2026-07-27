<?php

$hostname = '127.0.0.1';
$database = 'tarefas';
$username = 'root';
$password = '';

try {

    $pdo = new PDO("mysql:host=$hostname;port=3306;dbname=$database", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['descricao']) && !empty($_POST['descricao']) && empty($_POST['edit_id'])) {

        $descricao = htmlspecialchars(trim($_POST['descricao']), ENT_QUOTES, 'UTF-8');

        $stmt = $pdo->prepare('INSERT INTO task (title, description, completed) VALUES (:descricao, :descricao2, 0)');

        $stmt->execute([':descricao' => $descricao, ':descricao2' => $descricao]);

        header('Location: index.php');

        exit;

    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'], $_POST['descricao'])) {

        $edit_id = intval($_POST['edit_id']);

        $descricao = htmlspecialchars(trim($_POST['descricao']), ENT_QUOTES, 'UTF-8');

        $stmt = $pdo->prepare('UPDATE task SET title = :descricao, description = :descricao2 WHERE id = :id');

        if (!$stmt->execute([':descricao' => $descricao, ':descricao2' => $descricao, ':id' => $edit_id])) {

            $errorInfo = $stmt->errorInfo();

            echo "Erro ao editar tarefa: " . $errorInfo[2];

        } else {

            header('Location: index.php');

            exit;

        }

    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_id'])) {

        $toggle_id = intval($_POST['toggle_id']);

        $stmt = $pdo->prepare('UPDATE task SET completed = NOT completed WHERE id = :id');

        $stmt->execute([':id' => $toggle_id]);

        header('Location: index.php');

        exit;

    }

    if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {

        $id = intval($_GET['delete_id']);

        $stmt = $pdo->prepare('DELETE FROM task WHERE id = :id');

        $stmt->execute([':id' => $id]);

        header('Location: index.php');

        exit;

    }

    $stmt = $pdo->prepare('SELECT * FROM task ORDER BY id DESC');

    $stmt->execute();

    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    echo "Erro de conexão: " . $e->getMessage();

    die();

}

$editando_id = isset($_GET['edit_id']) ? intval($_GET['edit_id']) : null;

?><!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8" />

<meta name="viewport" content="width=device-width, initial-scale=1" />

<link rel="stylesheet" href="style.css?v=<?= time(); ?>"/>

<title>Organizador de Tarefas</title>

</head>

<body>

<div id="organizador_tarefas">

    <h1>FAÇA O CHECKLIST DAS SUAS TAREFAS DIÁRIAS ♡ </h1>

   <form method="post" class="organizador_tarefas-form">
    <input type="text" name="descricao" placeholder="Escreva sua tarefa aqui..." required />
    <button type="submit" class="form-button">+</button>
</form>

    <div id="tasks">

        <?php foreach ($tasks as $task): ?>

            <div class="task">

                <form method="post" style="display:inline;">
                    <input type="hidden" name="toggle_id" value="<?= $task['id'] ?>" />
                    <input type="checkbox" onchange="this.form.submit()" <?= $task['completed'] ? 'checked' : '' ?>>
                </form>

                <?php if ($editando_id === intval($task['id'])): ?>

                    <form method="post" style="display:inline; flex-grow: 1;">

                        <input type="hidden" name="edit_id" value="<?= $task['id'] ?>" />

                        <input type="text" name="descricao" value="<?= htmlspecialchars($task['description']) ?>" required />

                        <button type="submit" class="form-button">Salvar</button>

                        <a href="index.php" class="atividade-button">Cancelar</a>

                    </form>

                <?php else: ?>

                    <span><?= htmlspecialchars($task['description']) ?></span>

                    <a href="index.php?edit_id=<?= $task['id'] ?>" class="atividade-button">ALTERAR</a>

                <?php endif; ?>

                <a href="index.php?delete_id=<?= $task['id'] ?>" class="atividade-button">REMOVER</a>

            </div>

        <?php endforeach; ?>

    </div>

</div>

</body>

</html>