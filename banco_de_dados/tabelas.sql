SET NAMES utf8mb4;

-- =====================================================
-- 1. EXCLUSAO DAS TABELAS
-- =====================================================
-- ATENCAO: isso apaga todos os dados existentes!

DROP TABLE IF EXISTS locacao;
DROP TABLE IF EXISTS exemplar;
DROP TABLE IF EXISTS livro;
DROP TABLE IF EXISTS usuario;
DROP TABLE IF EXISTS status_locacao;
DROP TABLE IF EXISTS autor;
DROP TABLE IF EXISTS editora;
DROP TABLE IF EXISTS categoria;
DROP TABLE IF EXISTS controle_rotinas;


-- =====================================================
-- 2. CRIACAO DAS TABELAS
-- =====================================================

CREATE TABLE editora (
    id_editora INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE autor (
    id_autor INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE categoria (
    id_categoria INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE livro (
    id_livro INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao VARCHAR(1000) NOT NULL,
    id_autor INT NOT NULL,
    id_editora INT NULL,
    id_categoria INT NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    ISBN VARCHAR(20) UNIQUE,
    status INT NOT NULL,
    ano_publicacao SMALLINT,
    imagem VARCHAR(200),

    CONSTRAINT fk_livro_autor
        FOREIGN KEY (id_autor)
        REFERENCES autor(id_autor)
        ON DELETE CASCADE,

    CONSTRAINT fk_livro_editora
        FOREIGN KEY (id_editora)
        REFERENCES editora(id_editora)
        ON DELETE SET NULL,

    CONSTRAINT fk_livro_categoria
        FOREIGN KEY (id_categoria)
        REFERENCES categoria(id_categoria)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE exemplar (
    id_exemplar INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_livro INT NOT NULL,

    CONSTRAINT fk_exemplar_livro
        FOREIGN KEY (id_livro)
        REFERENCES livro(id_livro)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(11) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
    telefone VARCHAR(20) NOT NULL,
    endereco VARCHAR(1000),
    status INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE status_locacao (
    id_status_locacao INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE locacao (
    id_locacao INT AUTO_INCREMENT PRIMARY KEY,
    id_exemplar INT NOT NULL,
    id_usuario INT NOT NULL,
    data_locacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_devolucao_prevista DATETIME NOT NULL,
    data_devolucao DATETIME NULL,
    id_status_locacao INT NOT NULL DEFAULT 1,

    CONSTRAINT fk_locacao_exemplar
        FOREIGN KEY (id_exemplar)
        REFERENCES exemplar(id_exemplar)
        ON DELETE CASCADE,

    CONSTRAINT fk_locacao_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuario(id_usuario)
        ON DELETE CASCADE,

    CONSTRAINT fk_locacao_status
        FOREIGN KEY (id_status_locacao)
        REFERENCES status_locacao(id_status_locacao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE controle_rotinas (
    rotina VARCHAR(100) PRIMARY KEY,
    ultima_execucao DATE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 3. DADOS BASICOS
-- =====================================================

-- EDITORAS
INSERT INTO editora (nome) VALUES
('Companhia das Letras'),
('Editora Rocco'),
('Intrínseca'),
('HarperCollins Brasil'),
('Editora Record'),
('Aleph'),
('DarkSide Books');


-- AUTORES
INSERT INTO autor (nome) VALUES
('Machado de Assis'),
('J. K. Rowling'),
('George Orwell'),
('J. R. R. Tolkien'),
('Clarice Lispector'),
('Stephen King'),
('Rick Riordan'),
('Agatha Christie'),
('Franz Kafka'),
('Yuval Noah Harari');


-- CATEGORIAS
INSERT INTO categoria (descricao) VALUES
('Romance'),
('Fantasia'),
('Ficção Científica'),
('Terror'),
('Suspense'),
('História'),
('Filosofia'),
('Aventura'),
('Distopia'),
('Biografia');


-- STATUS DAS LOCACOES
INSERT INTO status_locacao (id_status_locacao, descricao) VALUES
(1, 'Alugado'),
(2, 'Atrasado'),
(3, 'Devolvido');


-- =====================================================
-- 4. LIVROS
-- Status: 1 = Ativo | 0 = Inativo
-- =====================================================

INSERT INTO livro (
    titulo,
    descricao,
    id_autor,
    id_editora,
    id_categoria,
    ISBN,
    status,
    ano_publicacao,
    imagem
) VALUES

(
    'Dom Casmurro',
    'Romance clássico da literatura brasileira que narra a história de Bentinho e Capitu.',
    1, 1, 1, '9788535910663', 1, 1899, 'dom-casmurro.jpg'
),

(
    'Harry Potter e a Pedra Filosofal',
    'Primeiro livro da saga Harry Potter, apresentando o mundo da magia.',
    2, 2, 2, '9788532530783', 1, 1997, 'harry-potter.jpg'
),

(
    '1984',
    'Uma distopia sobre vigilância, manipulação da informação e regimes totalitários.',
    3, 1, 9, '9788535914849', 1, 1949, '1984.jpg'
),

(
    'O Senhor dos Anéis: A Sociedade do Anel',
    'Uma jornada épica pela Terra-média para destruir o Um Anel.',
    4, 6, 2, '9788595084759', 1, 1954, 'senhor-dos-aneis.jpg'
),

(
    'A Hora da Estrela',
    'Romance que acompanha a trajetória de Macabéa, uma jovem nordestina no Rio de Janeiro.',
    5, 1, 1, '9786555320357', 1, 1977, 'hora-da-estrela.jpg'
),

(
    'O Iluminado',
    'Uma família enfrenta acontecimentos sobrenaturais em um hotel isolado.',
    6, 3, 4, '9788581050486', 1, 1977, 'o-iluminado.jpg'
),

(
    'Percy Jackson e o Ladrão de Raios',
    'Um jovem descobre ser filho de um deus grego e embarca em uma grande aventura.',
    7, 3, 8, '9788580575397', 1, 2005, 'percy-jackson.jpg'
),

(
    'Assassinato no Expresso do Oriente',
    'Hercule Poirot investiga um assassinato ocorrido durante uma viagem de trem.',
    8, 4, 5, '9788595081512', 1, 1934, 'expresso-oriente.jpg'
),

(
    'A Metamorfose',
    'Uma narrativa sobre alienação e transformação, protagonizada por Gregor Samsa.',
    9, 5, 7, '9788501017556', 1, 1915, 'metamorfose.jpg'
),

(
    'Sapiens: Uma Breve História da Humanidade',
    'Uma análise da evolução histórica e cultural da humanidade.',
    10, 3, 6, '9788525432186', 1, 2011, 'sapiens.jpg'
);


-- =====================================================
-- 5. EXEMPLARES
-- =====================================================

INSERT INTO exemplar (codigo, id_livro) VALUES
('EX-0001', 1),
('EX-0002', 1),
('EX-0003', 2),
('EX-0004', 2),
('EX-0005', 2),
('EX-0006', 3),
('EX-0007', 3),
('EX-0008', 4),
('EX-0009', 5),
('EX-0010', 5),
('EX-0011', 6),
('EX-0012', 7),
('EX-0013', 7),
('EX-0014', 8),
('EX-0015', 9),
('EX-0016', 10);


-- =====================================================
-- 6. USUARIOS
-- Status: 1 = Ativo | 0 = Inativo
-- =====================================================

INSERT INTO usuario (
    nome,
    cpf,
    email,
    telefone,
    endereco,
    status
) VALUES

(
    'Gustavo Santana',
    '12345678901',
    'gustavo@email.com',
    '11987654321',
    'São Paulo - SP',
    1
),

(
    'Mariana Oliveira',
    '23456789012',
    'mariana@email.com',
    '11987654322',
    'Santo André - SP',
    1
),

(
    'Lucas Ferreira',
    '34567890123',
    'lucas@email.com',
    '11987654323',
    'São Bernardo do Campo - SP',
    1
),

(
    'Ana Beatriz Costa',
    '45678901234',
    'ana@email.com',
    '11987654324',
    'São Paulo - SP',
    1
),

(
    'Rafael Almeida',
    '56789012345',
    'rafael@email.com',
    '11987654325',
    'Diadema - SP',
    1
),

(
    'Camila Santos',
    '67890123456',
    'camila@email.com',
    '11987654326',
    'São Paulo - SP',
    1
),

(
    'Pedro Henrique Lima',
    '78901234567',
    'pedro@email.com',
    '11987654327',
    'Santo André - SP',
    0
);


-- =====================================================
-- 7. LOCACOES
-- =====================================================

INSERT INTO locacao (
    id_exemplar,
    id_usuario,
    data_locacao,
    data_devolucao_prevista,
    data_devolucao,
    id_status_locacao
) VALUES

-- LOCACOES ATIVAS
(1, 1, NOW() - INTERVAL 2 DAY,
 NOW() + INTERVAL 5 DAY, NULL, 1),

(3, 2, NOW() - INTERVAL 1 DAY,
 NOW() + INTERVAL 6 DAY, NULL, 1),

(6, 3, NOW() - INTERVAL 3 DAY,
 NOW() + INTERVAL 4 DAY, NULL, 1),

-- LOCACOES ATRASADAS
(8, 4, NOW() - INTERVAL 20 DAY,
 NOW() - INTERVAL 6 DAY, NULL, 2),

(11, 5, NOW() - INTERVAL 15 DAY,
 NOW() - INTERVAL 5 DAY, NULL, 2),

-- LOCACOES DEVOLVIDAS
(9, 6, NOW() - INTERVAL 20 DAY,
 NOW() - INTERVAL 10 DAY,
 NOW() - INTERVAL 11 DAY, 3),

(12, 1, NOW() - INTERVAL 15 DAY,
 NOW() - INTERVAL 5 DAY,
 NOW() - INTERVAL 6 DAY, 3);


-- =====================================================
-- 8. CONTROLE DE ROTINAS
-- =====================================================

INSERT INTO controle_rotinas (rotina)
VALUES ('atualizacao_atrasos');


-- =====================================================
-- 9. CONSULTAS PARA VALIDACAO
-- =====================================================

SELECT * FROM editora;
SELECT * FROM autor;
SELECT * FROM categoria;
SELECT * FROM livro;
SELECT * FROM exemplar;
SELECT * FROM usuario;
SELECT * FROM status_locacao;
SELECT * FROM locacao;
SELECT * FROM controle_rotinas;
