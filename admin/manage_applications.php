<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Pedidos de Adoção</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <header>
        <h1>Gerenciar Pedidos de Adoção</h1>
        <a href="index.php">Voltar ao Painel</a>
    </header>
    <main>
        <h2>Pedidos Pendentes</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID do Pedido</th>
                    <th>Nome do Animal</th>
                    <th>Nome do Candidato</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Exemplo de pedido -->
                <tr>
                    <td>1</td>
                    <td>Rex</td>
                    <td>João da Silva</td>
                    <td>joao@example.com</td>
                    <td>pendente</td>
                    <td><a href="#">Aprovar</a> | <a href="#">Rejeitar</a> | <a href="#">Ver Detalhes</a></td>
                </tr>
            </tbody>
        </table>
    </main>
</body>
</html>