-- Cervejaria Online - esquema da base de dados (MySQL / MariaDB)
-- Importar com: mysql -u USER -p NOME_BD < schema.sql

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `user` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `username`      VARCHAR(100) NOT NULL UNIQUE,
  `email`         VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,          -- bcrypt (Yii security), nunca texto simples
  `access_token`  VARCHAR(64)  NULL UNIQUE,       -- token devolvido no login
  `nome`          VARCHAR(100) NOT NULL,
  `telefone`      VARCHAR(30)  NULL,
  `morada`        VARCHAR(255) NULL,
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `cerveja` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `nome`           VARCHAR(120) NOT NULL,
  `marca`          VARCHAR(100) NOT NULL,
  `estilo`         VARCHAR(60)  NOT NULL,
  `origem`         VARCHAR(60)  NOT NULL,
  `formato`        VARCHAR(40)  NOT NULL,
  `teor_alcoolico` DECIMAL(4,1) NOT NULL,
  `descricao`      TEXT NULL,
  `preco`          DECIMAL(8,2) NOT NULL,
  `imagem_url`     VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `carrinho_item` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `cerveja_id` INT NOT NULL,
  `quantidade` INT NOT NULL DEFAULT 1,
  UNIQUE KEY `uq_carrinho` (`user_id`,`cerveja_id`),
  FOREIGN KEY (`user_id`)    REFERENCES `user`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`cerveja_id`) REFERENCES `cerveja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `favorito` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `cerveja_id` INT NOT NULL,
  UNIQUE KEY `uq_favorito` (`user_id`,`cerveja_id`),
  FOREIGN KEY (`user_id`)    REFERENCES `user`(`id`)    ON DELETE CASCADE,
  FOREIGN KEY (`cerveja_id`) REFERENCES `cerveja`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `encomenda` (
  `id`             INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`        INT NOT NULL,
  `total`          DECIMAL(10,2) NOT NULL DEFAULT 0,
  `estado`         VARCHAR(20)  NOT NULL DEFAULT 'pendente',
  `morada_entrega` VARCHAR(255) NOT NULL,
  `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `encomenda_linha` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `encomenda_id` INT NOT NULL,
  `cerveja_id`   INT NOT NULL,
  `quantidade`   INT NOT NULL,
  `preco_unit`   DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (`encomenda_id`) REFERENCES `encomenda`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`cerveja_id`)   REFERENCES `cerveja`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados de exemplo (trocar imagens/preços à vontade)
INSERT INTO `cerveja` (`nome`,`marca`,`estilo`,`origem`,`formato`,`teor_alcoolico`,`descricao`,`preco`,`imagem_url`) VALUES
('Super Bock Original','Super Bock','Lager','Portugal','Garrafa 33cl',5.2,'Lager portuguesa, suave e equilibrada.',1.20,'https://placehold.co/400x600/png?text=Super+Bock'),
('Sagres Branca','Sagres','Lager','Portugal','Garrafa 33cl',5.0,'Lager clara, leve e refrescante.',1.15,'https://placehold.co/400x600/png?text=Sagres'),
('Guinness Draught','Guinness','Stout','Irlanda','Lata 44cl',4.2,'Stout escura com notas de café e cevada torrada.',2.40,'https://placehold.co/400x600/png?text=Guinness'),
('Heineken','Heineken','Lager','Países Baixos','Garrafa 33cl',5.0,'Lager premium de sabor limpo.',1.50,'https://placehold.co/400x600/png?text=Heineken'),
('Leffe Blonde','Leffe','Belgian Blonde','Bélgica','Garrafa 33cl',6.6,'Cerveja de abadia, frutada e ligeiramente adocicada.',2.30,'https://placehold.co/400x600/png?text=Leffe'),
('Duvel','Duvel Moortgat','Belgian Strong Ale','Bélgica','Garrafa 33cl',8.5,'Forte e complexa, final seco.',3.10,'https://placehold.co/400x600/png?text=Duvel'),
('Paulaner Hefe-Weissbier','Paulaner','Weissbier','Alemanha','Garrafa 50cl',5.5,'Cerveja de trigo turva, notas de banana e cravo.',2.60,'https://placehold.co/400x600/png?text=Paulaner'),
('Erdinger Weissbier','Erdinger','Weissbier','Alemanha','Garrafa 50cl',5.3,'Cerveja de trigo suave e aromática.',2.50,'https://placehold.co/400x600/png?text=Erdinger'),
('Corona Extra','Corona','Lager','México','Garrafa 35cl',4.5,'Lager leve, típica para servir com lima.',1.80,'https://placehold.co/400x600/png?text=Corona'),
('Stella Artois','Stella Artois','Lager','Bélgica','Garrafa 33cl',5.0,'Pilsner belga, amargor discreto.',1.55,'https://placehold.co/400x600/png?text=Stella');
