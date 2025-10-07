<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Adoção</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Formulário de Adoção</h1>
        <a href="pets.php">Cancelar e voltar para a lista</a>
    </header>
    <main>
        <form action="submit_adoption.php" method="post" class="adoption-form">
            <input type="hidden" name="pet_id" value="1"> <!-- O ID do pet será dinâmico -->
            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="telefone">Telefone:</label>
            <input type="tel" id="telefone" name="telefone" required>

            <label for="mensagem">Mensagem (fale um pouco sobre você e por que quer adotar):</label>
            <textarea id="mensagem" name="mensagem" rows="5" required></textarea>

            <button type="submit">Enviar Pedido de Adoção</button>
        </form>
    </main>
    <footer>
        <p>&copy; 2024 Sistema de Adoção de Animais</p>
    </footer>
</body>
</html>