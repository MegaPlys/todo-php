<?php

    require_once 'connDB.php';

    // criação da tarefa
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['descricao'])) {

        $sqlInsert = "INSERT INTO tarefas (descricao) VALUES (?)";

        $stmt = $pdo->prepare($sqlInsert);

        if ($stmt->execute([$_POST['descricao']])) {
            
            header("Location: index.php");
            exit;
        }
    }

    // exclusão

    if (isset($_GET['delete'])) {
    
    $id = intval($_GET['delete']);
    
    $sqlDelete = "DELETE FROM tarefas WHERE id = ?";
    
    $stmt = $pdo->prepare($sqlDelete);
    
    if ($stmt->execute([$id])) {
        
        header("Location: index.php");
        exit; 
    }
}

    $tarefas = [];

    // resgate das tarefas
    $sqlSelet = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
    $result = $pdo->query($sqlSelet);

    $tarefas = $result->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h1 class="text-center mb-4">📝 Todo List</h1>

                <form action="index.php" method="POST" class="d-flex gap-2 mb-4" autocomplete="off">
                    <input 
                        type="text" 
                        class="form-control" 
                        placeholder="Descrição da Tarefa" 
                        name="descricao" 
                        required
                    >
                    <button type="submit" class="btn btn-primary">
                        Adicionar
                    </button>
                </form>

                <h2 class="h5 mb-3">Suas tarefas</h2>

                <?php if (!empty($tarefas)): ?>
                    <ul class="list-group">
                        <?php foreach($tarefas as $tarefa): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?php echo htmlspecialchars($tarefa['descricao']); ?></span>
                                <a 
                                    href="index.php?delete=<?php echo $tarefa['id']?>" 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Deseja realmente excluir esta tarefa?')"
                                >
                                    Excluir
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="alert alert-info mt-3" role="alert">
                        Não há tarefas no momento.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script 
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>
