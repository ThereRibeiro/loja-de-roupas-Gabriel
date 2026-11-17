CREATE DATABASE IF NOT EXISTS loja_roupas;

USE loja_roupas;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    imagem VARCHAR(255) DEFAULT 'https://placehold.co'
);


INSERT INTO
    produtos (
        nome,
        preco,
        categoria,
        imagem
    )
VALUES (
        'Jaqueta Jeans Oversized',
        199.90,
        'Vitrine de Destaques',
        'img/jaqueta-jeans-oversized.jfif'
    ),
    (
        'Calça Chino Slim',
        129.90,
        'Vitrine de Destaques',
        'img/calca-chino-slim.webp'
    ),
    (
        'Vestido Midi Casual',
        149.90,
        'Vitrine de Destaques',
        'img/vestido-midi-casual.webp'
    );