<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animais para Adoção</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Animais para Adoção</h1>
        <a href="index.php">Voltar para a Home</a>
    </header>
    <main>
        <div class="pet-list">
            <!-- Exemplo de animal 1 -->
            <div class="pet-card">
                <img src="uploads/dog1.jpg" alt="Rex">
                <h3>Rex</h3>
                <p><strong>Espécie:</strong> Cachorro</p>
                <p><strong>Raça:</strong> Vira-lata</p>
                <p><strong>Idade:</strong> 2 anos</p>
                <a href="pet_profile.php?id=1">Ver Perfil</a>
            </div>

            <!-- Exemplo de animal 2 -->
            <div class="pet-card">
                <img src="uploads/cat1.jpg" alt="Mimi">
                <h3>Mimi</h3>
                <p><strong>Espécie:</strong> Gato</p>
                <p><strong>Raça:</strong> Siamês</p>
                <p><strong>Idade:</strong> 1 ano</p>
                <a href="pet_profile.php?id=2">Ver Perfil</a>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2024 Sistema de Adoção de Animais</p>
    </footer>
</body>
</html>