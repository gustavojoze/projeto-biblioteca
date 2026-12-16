# 📚 Biblioteca Digital

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![Sem framework](https://img.shields.io/badge/framework-nenhum-lightgrey)

Sistema web de gerenciamento de biblioteca: cadastro de livros, autores, categorias, editoras e usuários, controle de exemplares e empréstimos (locações), com devolução e histórico por usuário.

O projeto foi construído em **PHP puro (sem framework e sem Composer)**, com **MySQL** e **Docker**, e refatorado para uma arquitetura **MVC simples** e didática: um front controller com `switch`, autoload com namespaces, Models com PDO, Controllers e Views em PHP.


---

## 📑 Índice

- [Funcionalidades](#-funcionalidades)
- [Tecnologias](#-tecnologias)
- [Arquitetura](#-arquitetura)
- [Rotas](#-rotas)
- [Banco de dados](#-banco-de-dados)
- [Regras de negócio](#-regras-de-negócio)
- [Como rodar](#-como-rodar)
- [Dados de exemplo](#-dados-de-exemplo)
- [Upload de imagens](#-upload-de-imagens)
- [Limitações conhecidas](#-limitações-conhecidas)
- [Roadmap](#-roadmap)
- [Licença](#-licença)

---

## ✨ Funcionalidades

### Dashboard
- Totais de livros, autores, categorias e usuários.
- Atalhos para todos os módulos.
- Executa, no máximo uma vez por dia, a rotina que marca locações atrasadas.

### Livros
- CRUD completo (listar, cadastrar, ver ficha, alterar, excluir).
- Filtros de listagem por título, autor, editora e categoria (via `POST`).
- Upload, troca e remoção de capa.
- Ficha do livro com dados, disponibilidade e lista de exemplares.
- CRUD de exemplares (código único por exemplar).
- Indicador **Disponível / Indisponível** calculado a partir dos empréstimos em aberto.
- Validação de ISBN-10/ISBN-13 (dígito verificador) e unicidade.

### Locações
- Listagem com filtros por usuário, título e status.
- Registro de novo aluguel (usuário + livro + data prevista de devolução).
- O sistema escolhe automaticamente um exemplar disponível do livro.
- Devolução de aluguel.
- Exclusão de locação **somente quando já devolvida** (remove apenas o registro, nunca o livro).
- Histórico de locações na ficha do usuário.

### Usuários
- CRUD completo.
- Validação de CPF (dígitos verificadores), unicidade de CPF, e-mail e telefone.
- Normalização de nome, e-mail e endereço.
- Ficha do usuário com o histórico de locações.

### Autores, Categorias e Editoras
- CRUD completo de cada entidade.
- Editoras exibem a quantidade de livros vinculados.

### Interface
- Tema escuro com **Tailwind CSS** (via CDN, sem etapa de build).
- Menu de navegação com Home, Locações, Usuários e Livros.
- Layout responsivo.

---

## 🛠 Tecnologias

| Camada | Tecnologia |
|---|---|
| Linguagem | PHP 8.2 (CLI, servidor embutido `php -S`) |
| Banco de dados | MySQL 8.0 |
| Acesso a dados | PDO com prepared statements |
| Front-end | HTML5, Tailwind CSS (CDN) |
| Infraestrutura | Docker + Docker Compose |
| Versionamento | Git |
| Frameworks / bibliotecas | **Nenhum** (sem Laravel, sem Composer) |

---

## 🏗 Arquitetura

### Visão geral

O projeto segue um **MVC simples**, sem framework:

```
Requisição HTTP
      │
      ▼
 index.php  ── front controller (switch por $_GET['pagina'] e $_GET['acao'])
      │
      ▼
 app/Controllers/*Controller.php  ── orquestra o fluxo, valida entrada, escolhe a view
      │
      ▼
 app/Models/*.php  ── SQL com PDO (prepared statements)
      │
      ▼
 views/**/*.php  ── HTML + Tailwind, recebem variáveis já prontas do Controller
```

- **Core**: `Conexao` (singleton do PDO) e `Rotinas` (rotinas internas, como atualização de atrasos).
- **Models**: acesso ao banco. Nenhum HTML.
- **Controllers**: instanciam Models, tratam `$_GET`/`$_POST`, redirecionam e renderizam Views.
- **Views**: só apresentação. Não acessam banco nem `$_POST`/`$_GET`.

### Estrutura de diretórios

```
projeto-biblioteca/
├── index.php                  # Front controller / roteador (switch)
├── autoload.php               # Autoload PSR-4 simplificado para o namespace App\
├── .env.example               # Exemplo de variáveis da aplicação
├── .dockerignore
├── .gitignore
├── docker-compose.yml         # Serviços web (PHP) e db (MySQL)
├── Dockerfile                 # Imagem PHP 8.2 + pdo_mysql
│
├── app/
│   ├── Core/
│   │   ├── Conexao.php        # Conexão PDO (singleton)
│   │   └── Rotinas.php        # Rotinas de manutenção (atrasos)
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── LivroController.php
│   │   ├── LocacaoController.php
│   │   ├── UsuarioController.php
│   │   ├── AutorController.php
│   │   ├── CategoriaController.php
│   │   └── EditoraController.php
│   └── Models/
│       ├── Livro.php
│       ├── Exemplar.php
│       ├── Locacao.php
│       ├── Usuario.php
│       ├── Autor.php
│       ├── Categoria.php
│       ├── Editora.php
│       └── Imagem.php
│
├── views/
│   ├── dashboard.php
│   ├── menu.php
│   ├── livros/    (index, form, show, exemplar_form)
│   ├── locacoes/  (index, form)
│   ├── usuarios/  (index, form, show)
│   ├── autores/   (index, form)
│   ├── categorias/(index, form)
│   └── editoras/  (index, form)
│
├── config/
│   └── env.php                # Carrega o .env para getenv()/$_ENV
│
├── banco_de_dados/
│   └── tabelas.sql            # Schema + dados de exemplo (seed)
│
├── docker/
│   ├── db.env.exemple         # Exemplo das variáveis do MySQL
│   └── php/uploads.ini        # Limites de upload, timezone e logs
│
└── imagens/                   # Capas enviadas (bind mount no Docker)
```

## 🛣 Rotas

Todas as rotas passam por `index.php`. O formato é:

```
/index.php?pagina=<modulo>&acao=<acao>[&id=<id>]
```

Ações inexistentes retornam **HTTP 404** com a mensagem `Ação não encontrada.` (ou `Página não encontrada.`).

### Dashboard

| Método | Rota | Descrição |
|---|---|---|
| GET | `/index.php` | Dashboard (página inicial) |
| GET | `/index.php?pagina=dashboard` | Dashboard |

### Livros

| Método | Rota | Descrição |
|---|---|---|
| GET | `?pagina=livros&acao=index` | Listagem (filtros chegam por POST no mesmo endpoint) |
| GET | `?pagina=livros&acao=create` | Formulário de cadastro |
| POST | `?pagina=livros&acao=store` | Salvar novo livro |
| GET | `?pagina=livros&acao=show&id=<id>` | Ficha do livro + exemplares |
| GET | `?pagina=livros&acao=edit&id=<id>` | Formulário de edição |
| POST | `?pagina=livros&acao=update&id=<id>` | Salvar alteração |
| GET | `?pagina=livros&acao=destroy&id=<id>` | Excluir livro (e capa física) |
| GET | `?pagina=livros&acao=exemplar&id_livro=<id>` | Formulário de novo exemplar |
| POST | `?pagina=livros&acao=exemplar_store&id_livro=<id>` | Salvar exemplar |
| GET | `?pagina=livros&acao=exemplar_destroy&id=<id>` | Excluir exemplar |

### Locações

| Método | Rota | Descrição |
|---|---|---|
| GET | `?pagina=locacoes&acao=index` | Listagem (filtros por POST; `&id_usuario=` filtra por usuário) |
| GET | `?pagina=locacoes&acao=create` | Formulário de novo aluguel |
| POST | `?pagina=locacoes&acao=store` | Salvar aluguel |
| GET | `?pagina=locacoes&acao=show&id=<id>` | Ficha da locação |
| POST | `?pagina=locacoes&acao=devolver&id=<id>` | Registrar devolução |
| POST | `?pagina=locacoes&acao=deletar&id=<id>` | Excluir locação **devolvida** |

### Usuários

| Método | Rota | Descrição |
|---|---|---|
| GET | `?pagina=usuarios&acao=index` | Listagem (filtros por POST) |
| GET | `?pagina=usuarios&acao=create` | Formulário de cadastro |
| POST | `?pagina=usuarios&acao=store` | Salvar usuário |
| GET | `?pagina=usuarios&acao=show&id=<id>` | Ficha + histórico de locações |
| GET | `?pagina=usuarios&acao=edit&id=<id>` | Formulário de edição |
| POST | `?pagina=usuarios&acao=update&id=<id>` | Salvar alteração |
| GET | `?pagina=usuarios&acao=destroy&id=<id>` | Excluir usuário |

### Autores

| Método | Rota | Descrição |
|---|---|---|
| GET | `?pagina=autores&acao=index` | Listagem (filtro por POST) |
| GET | `?pagina=autores&acao=create` | Formulário |
| POST | `?pagina=autores&acao=store` | Salvar |
| GET | `?pagina=autores&acao=edit&id=<id>` | Formulário de edição |
| POST | `?pagina=autores&acao=update&id=<id>` | Salvar alteração |
| GET | `?pagina=autores&acao=destroy&id=<id>` | Excluir |

### Categorias

| Método | Rota | Descrição |
|---|---|---|
| GET | `?pagina=categorias&acao=index` | Listagem |
| GET | `?pagina=categorias&acao=create` | Formulário |
| POST | `?pagina=categorias&acao=store` | Salvar |
| GET | `?pagina=categorias&acao=edit&id=<id>` | Formulário de edição |
| POST | `?pagina=categorias&acao=update&id=<id>` | Salvar alteração |
| GET | `?pagina=categorias&acao=destroy&id=<id>` | Excluir |

### Editoras

| Método | Rota | Descrição |
|---|---|---|
| GET | `?pagina=editoras&acao=index` | Listagem (com total de livros) |
| GET | `?pagina=editoras&acao=create` | Formulário |
| POST | `?pagina=editoras&acao=store` | Salvar |
| GET | `?pagina=editoras&acao=edit&id=<id>` | Formulário de edição |
| POST | `?pagina=editoras&acao=update&id=<id>` | Salvar alteração |
| GET | `?pagina=editoras&acao=destroy&id=<id>` | Excluir (com cascata manual) |

> Exclusões usam **GET** por herança do sistema original. Não há CSRF nem confirmação — veja [Limitações conhecidas](#-limitações-conhecidas).

---

## 📏 Regras de negócio

### Livros
- `titulo` até 200 caracteres; `descricao` até 1000.
- `ano_publicacao` entre 1000 e o ano atual.
- `status` deve ser `0` ou `1`.
- Autor, editora e categoria precisam ser numéricos (IDs existentes).
- **ISBN**: aceita ISBN-10 e ISBN-13, valida o dígito verificador e remove hífens/espaços.
  - Na edição, o checksum só é revalidado se o ISBN mudou (permite corrigir registros antigos inválidos).
  - ISBN duplicado é recusado: *"ISBN já cadastrado para outro livro."*
- Livro é considerado **disponível** quando possui ao menos um exemplar sem locação em aberto (status 1 ou 2).

### Exemplares
- `codigo` é obrigatório e único; duplicado exibe *"Código exemplar já cadastrado."*

### Locações
- Data prevista de devolução deve ser **maior ou igual a hoje**.
- O sistema escolhe automaticamente o primeiro exemplar disponível do livro.
- **Rotina de atrasos**: ao abrir o dashboard, locações com status `1` e `data_devolucao_prevista < CURDATE()` passam para `2`. Executa no máximo uma vez por dia (tabela `controle_rotinas`).
- Devolução grava `data_devolucao = NOW()` e status `3`.
- Exclusão de locação só é permitida para status `3` (devolvida). Excluir a locação **não** afeta livro nem exemplar.

### Usuários
- CPF com 11 dígitos, dígitos verificadores válidos e sem sequências repetidas.
- CPF e e-mail únicos.
- Telefone apenas numérico (após remover máscara).
- `status` 0 ou 1; nome até 100 e endereço até 1000 caracteres.

### Editoras
- Exclusão executa, em transação: locações → exemplares → livros → editora.

---

## 🚀 Como rodar

### Pré-requisitos

- [Docker](https://www.docker.com/) e Docker Compose instalados.

### 1. Configurar variáveis de ambiente

```bash
# Variáveis da aplicação (lidas por config/env.php)
cp .env.example .env

# Variáveis do MySQL (lidas pelo docker-compose)
cp docker/db.env.exemple docker/db.env
```

> No Windows (PowerShell): `Copy-Item .env.example .env` e `Copy-Item docker\db.env.exemple docker\db.env`.
> Os dois arquivos são **gitignored** — nunca comite credenciais.

Variáveis esperadas:

| Variável | Descrição | Padrão do exemplo |
|---|---|---|
| `DB_HOST` | Host do MySQL | `db` |
| `DB_PORT` | Porta | `3306` |
| `DB_NAME` | Nome do banco | `projeto_biblioteca` |
| `DB_USER` | Usuário da aplicação | `BibliotecaUser` |
| `DB_PASS` | Senha da aplicação | `BibliotecaPass` |
| `MYSQL_DATABASE` | Banco criado pelo container | `projeto_biblioteca` |
| `MYSQL_USER` / `MYSQL_PASSWORD` | Usuário criado pelo MySQL | `BibliotecaUser` / `BibliotecaPass` |
| `MYSQL_ROOT_PASSWORD` | Senha do root | `root` |
| `TZ` | Timezone | `America/Sao_Paulo` |

### 2. Subir os containers

```bash
docker compose up --build
```

Serviços:

| Serviço | Descrição | Porta |
|---|---|---|
| `web` | PHP 8.2 + servidor embutido | `8080` |
| `db` | MySQL 8.0 (com healthcheck) | interna |

### 3. Acessar

```
http://localhost:8080
```

### 4. Rebuild após alterações no PHP

O código é copiado para a imagem no build. Depois de editar arquivos PHP:

```bash
docker compose up --build
```

A pasta `imagens/` é um **bind mount** (`./imagens:/var/www/html/imagens`), então uploads persistem entre rebuilds.

---

## 📄 Licença

Projeto de estudo, sem licença definida. Uso livre para fins educacionais.
