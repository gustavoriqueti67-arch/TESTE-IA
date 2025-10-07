CREATE DATABASE IF NOT EXISTS adocao_animais;
USE adocao_animais;

CREATE TABLE IF NOT EXISTS pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    especie VARCHAR(255) NOT NULL,
    raca VARCHAR(255),
    idade INT,
    sexo VARCHAR(10),
    descricao TEXT,
    imagem VARCHAR(255),
    status ENUM('disponivel', 'adotado') DEFAULT 'disponivel'
);

CREATE TABLE IF NOT 'disponivel'lications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    nome_candidato VARCHAR(255) NOT NULL,
    email_candidato VARCHAR(255) NOT NULL,
    telefone_candidato VARCHAR(20),
    mensagem TEXT,
    status ENUM('pendente', 'aprovado', 'rejeitado') DEFAULT 'pendente',
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);