<?php
// 1. Liga a "memória" do navegador (Sessão)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Cria a lista de produtos se ela não existir
if (!isset($_SESSION['produtos'])) {
    $_SESSION['produtos'] = [];
}

// 3. ADICIONAR: Se clicar no botão e o campo não estiver vazio
if (isset($_POST['bt_adicionar']) && !empty(trim($_POST['nome_produto']))) {
    // Salva na sessão e protege contra códigos maliciosos
    $_SESSION['produtos'][] = htmlspecialchars($_POST['nome_produto']);
}

// 4. EXCLUIR: Se houver um ID na URL (?excluir=...)
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    // Apaga o item da lista pelo ID
    unset($_SESSION['produtos'][$id]);
    // Recarrega a página para limpar a URL
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meu CRUD PHP</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 50px;
            margin: 0;
        }
        .container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 { color: #333; text-align: center; margin-bottom: 20px; }
        .form-group { display: flex; gap: 10px; margin-bottom: 20px; }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            outline: none;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover { background-color: #218838; }
        ul { list-style: none; padding: 0; margin: 0; }
        li {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        li:last-child { border-bottom: none; }
        .btn-delete {
            color: #dc3545;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .btn-delete:hover { background: #fff5f5; }
        .empty-msg { text-align: center; color: #888; font-style: italic; }
    </style>
</head>
<body>

    <div class="container">
        <h2>Lista de Compras</h2>

        <form method="POST" class="form-group">
            <input type="text" name="nome_produto" placeholder="O que comprar?" required>
            <button type="submit" name="bt_adicionar">Add</button>
        </form>

        <ul>
            <?php if (empty($_SESSION['produtos'])): ?>
                <p class="empty-msg">Nenhum item na lista.</p>
            <?php else: ?>
                <?php foreach ($_SESSION['produtos'] as $index => $item): ?>
                    <li>
                        <span><?php echo $item; ?></span>
                        <a href="?excluir=<?php echo $index; ?>" class="btn-delete">Excluir</a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

</body>
</html>