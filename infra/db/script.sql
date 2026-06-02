-- criei o banco
CREATE DATABASE sistema_simples;

-- usado o nome do banco
USE sistema_simples;

-- tabela do banco foi usada
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- inserir novos registros no banco
INSERT INTO users (username, password) VALUES ('admin', '123');