-- =============================================================
-- Schema: Registro de Gastos
-- Banco: MySQL / MariaDB | Charset: utf8mb4
-- =============================================================

CREATE DATABASE IF NOT EXISTS registro_gastos
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE registro_gastos;

-- -------------------------------------------------------------
-- Contas a Pagar
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contas_pagar (
    id              INT UNSIGNED                            AUTO_INCREMENT PRIMARY KEY,
    descricao       VARCHAR(255)                            NOT NULL,
    valor           DECIMAL(10, 2)                          NOT NULL,
    categoria       VARCHAR(100)                            NOT NULL DEFAULT 'Outros',
    data_vencimento DATE                                    NOT NULL,
    data_pagamento  DATE                                    NULL,
    status          ENUM('pendente', 'pago', 'cancelado')   NOT NULL DEFAULT 'pendente',
    observacao      TEXT                                    NULL,
    created_at      TIMESTAMP                               NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP                               NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_status            (status),
    INDEX idx_vencimento        (data_vencimento),
    INDEX idx_status_vencimento (status, data_vencimento)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- Contas a Receber
-- -------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contas_receber (
    id               INT UNSIGNED                                AUTO_INCREMENT PRIMARY KEY,
    descricao        VARCHAR(255)                                NOT NULL,
    valor            DECIMAL(10, 2)                              NOT NULL,
    categoria        VARCHAR(100)                                NOT NULL DEFAULT 'Outros',
    data_vencimento  DATE                                        NOT NULL,
    data_recebimento DATE                                        NULL,
    status           ENUM('pendente', 'recebido', 'cancelado')   NOT NULL DEFAULT 'pendente',
    observacao       TEXT                                        NULL,
    created_at       TIMESTAMP                                   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP                                   NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_status            (status),
    INDEX idx_vencimento        (data_vencimento),
    INDEX idx_status_vencimento (status, data_vencimento)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;
