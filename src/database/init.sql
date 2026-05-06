SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS viacoes_table (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  logo VARCHAR(255),
  url VARCHAR(255),
  cidade VARCHAR(255) DEFAULT NULL,
  status TINYINT  NOT NULL DEFAULT 0,
  data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_alteracao DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO viacoes_table (nome, logo, url,cidade,status,data_criacao,data_alteracao)
VALUES
 ('Viacao de teste', null, 'https://google.com.br','Curitibinhas',1),
 ( 'Viacao de teste2', null, 'https://google.com.br','Curitibinhas',1),
 ('Viacao de teste3', null, 'https://google.com.br','Curitibinhas',1);

CREATE TABLE IF NOT EXISTS historico (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255),
    acao VARCHAR(255),
    data DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP

)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO historico (nome,acao,data)
    VALUES
('progresso','Editado'),
('antiprogresso','Cadastrado'),
('tobias','Deletado')
;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL ,
    senha VARCHAR(255) NOT NULL,
    data_criacao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
)ENGINE=InnoDB;
