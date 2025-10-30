-- Banco de dados exemplo para Camisa 10
CREATE DATABASE IF NOT EXISTS camisa10 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE camisa10;

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS produto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  tamanho VARCHAR(10) NOT NULL,
  descricao TEXT,
  preco DECIMAL(10,2) NOT NULL,
  estoque INT NOT NULL DEFAULT 0,
  imagem VARCHAR(255) DEFAULT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserindo um admin de exemplo (senha: senha123)
INSERT INTO admin (nome, email, senha) VALUES ('Admin', 'admin@admin.com', MD5('senha123'));

-- Inserir alguns produtos de exemplo
INSERT INTO produto (nome, tamanho, descricao, preco, estoque) VALUES
('Camisa Time A - Oficial', 'M', 'Camisa oficial do Time A', 199.90, 10),
('Camisa Time B - Torcedor', 'G', 'Camisa de torcedor do Time B', 149.50, 5);
