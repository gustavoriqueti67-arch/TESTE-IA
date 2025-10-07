<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Animais</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <header>
        <h1>Gerenciar Animais</h1>
        <a href="index.php">Voltar ao Painel</a>
    </header>
    <main>
        <h2>Adicionar Novo Animal</h2>
        <form action="add_pet.php" method="post" enctype="multipart/form-data" class="admin-form">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="especie">Espécie:</label>
            <input type="text" id="especie" name="especie" required>

            <label for="raca">Raça:</label>
            <input type="text" id="raca" name="raca">

            <label for="idade">Idade:</label>
            <input type="number" id="idade" name="idade">

            <label for="sexo">Sexo:</label>
            <select id="sexo" name="sexo">
                <option value="Macho">Macho</option>
                <option value="Fêmea">Fêmea</option>
            </select>

            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="4"></textarea>

            <label for="imagem">Foto:</label>
            <input type="file" id="imagem" name="imagem">

            <button type="submit">Adicionar Animal</button>
        </form>

        <h2>Animais Cadastrados</h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Espécie</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Exemplo de animal -->
                <tr>
                    <td>1</td>
                    <td>Rex</td>
                    <td>Cachorro</td>
                    <td>disponivel</td>
                    <td><a href="#">Editar</a> | <a href="#">Excluir</a></td>
                </tr>
                 <tr>
                    <td>2</td>
                    <td>Mimi</td>
                    <td>Gato</td>
                    <td>adotado</td>
                    <td><a href="#">Editar</a> | <a href="#">Excluir</a></td>
                </tr>
            </tbody>
        </table>
    </main>
</body>
</html>