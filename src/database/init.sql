SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- =========================================================
-- TABELA DE USUÁRIOS
-- =========================================================

CREATE TABLE IF NOT EXISTS usuarios
(
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome           VARCHAR(100) NOT NULL,
  email          VARCHAR(100) UNIQUE NOT NULL,
  admin          TINYINT NOT NULL DEFAULT 0,
  senha          VARCHAR(255) NOT NULL,
  data_criacao   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at     DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABELA DE VIAÇÕES
-- =========================================================

CREATE TABLE IF NOT EXISTS viacoes
(
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome             VARCHAR(255) NOT NULL,
  logo             VARCHAR(255) DEFAULT NULL,
  url              VARCHAR(255) DEFAULT NULL,
  cidade           VARCHAR(255) DEFAULT NULL,
  status           TINYINT NOT NULL DEFAULT 0,
  data_criacao     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  data_alteracao   DATETIME NULL DEFAULT NULL
    ON UPDATE CURRENT_TIMESTAMP,
  deleted_at       DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABELA DE HISTÓRICO / AUDITORIA
-- =========================================================

CREATE TABLE IF NOT EXISTS registro_atividades
(
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  usuario_id      INT UNSIGNED NOT NULL,
  tabela          VARCHAR(50) NOT NULL,
  registro_id     INT UNSIGNED NOT NULL,
  acao            VARCHAR(100) NOT NULL,
  detalhes        TEXT NULL,
  data_hora       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- ÍNDICES
-- =========================================================

CREATE INDEX idx_logs_composto
  ON registro_atividades (tabela, registro_id);

CREATE INDEX idx_logs_usuario
  ON registro_atividades (usuario_id);

CREATE INDEX idx_viacoes_deleted_at
  ON viacoes (deleted_at);

CREATE INDEX idx_usuarios_deleted_at
  ON usuarios (deleted_at);

-- =========================================================
-- USUÁRIOS PADRÃO
-- =========================================================

INSERT INTO usuarios
(
  nome,
  email,
  senha,
  admin
)
VALUES
  (
    'Gustavo',
    'admin@admin.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    1
  ),
  (
    'Jorginho',
    'contato@dojorginho.com',
    '$2y$12$XZsxx7PCViikRnggAttOV.tWmvVF.YVI4oyyz.gZZxzwXZ4WxyIE.',
    0
  );

-- =========================================================
-- VIAÇÕES PADRÃO
-- =========================================================

INSERT INTO viacoes
(
  nome,
  logo,
  url,
  cidade,
  status
)
VALUES
  (
    'Viacao de teste',
    NULL,
    'https://google.com.br',
    'Curitibinhas',
    1
  ),
  (
    'Viacao de teste2',
    NULL,
    'https://google.com.br',
    'Curitibinhas',
    1
  ),
  (
    'Viacao de teste3',
    NULL,
    'https://google.com.br',
    'Curitibinhas',
    1
  );

-- =========================================================
-- HISTÓRICO INICIAL
-- =========================================================

INSERT INTO registro_atividades
(
  usuario_id,
  tabela,
  registro_id,
  acao,
  detalhes,
  data_hora
)
VALUES
  (
    1,
    'viacoes',
    1,
    'CADASTRAR',
    'Nova viação inserida',
    NOW()
  ),
  (
    2,
    'viacoes',
    2,
    'EDITAR',
    '{"antes":{"nome":"Viacao de teste0"},"depois":{"nome":"Viacao de teste2"}}',
    NOW()
  ),
  (
    1,
    'viacoes',
    3,
    'EXCLUIR',
    'Viação Removida.',
    NOW()
  );
