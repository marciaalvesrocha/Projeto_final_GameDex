# 🎮 GameDex

Sistema web para catálogo e gerenciamento pessoal de jogos e desenvolvedoras, com interface retrô inspirada em televisores CRT. Desenvolvido em **PHP**, **MySQL**, **HTML5** e **CSS3**.

---

## ✨ Funcionalidades

* **Autenticação por usuário:** Login individual com controle de sessão (`auth.php` / `logout.php`), garantindo que cada usuário visualize e gerencie apenas os seus próprios registros.
* **Gestão de Desenvolvedoras:** Cadastro, listagem, edição e exclusão de estúdios (com nome, país, porte e upload de logo).
* **Gestão de Jogos:** Cadastro, listagem, edição e exclusão de jogos vinculados às desenvolvedoras (com título, gênero, plataforma, link de trailer no YouTube, sinopse e upload de capa).
* **Consulta e Filtros:** Busca dinâmica por nome do jogo ou desenvolvedora, além de filtros combinados por estúdio e gênero em **Seus Registros**.
* **Upload Seguro de Imagens:** Armazenamento local na pasta `uploads/` com proteção contra execução de scripts via `.htaccess`.

---

## 🛠️ Tecnologias Utilizadas

* **Back-end:** PHP 8+ (com `mysqli` e Prepared Statements)
* **Banco de Dados:** MySQL / MariaDB
* **Front-end:** HTML5, CSS3 (Google Fonts - *Fredoka*)
* **Ambiente Local:** Apache / XAMPP

---

## 📂 Estrutura do Projeto

```text
gamedex/
├── assets/                        # Imagens de fundo, borda da TV e logotipo
├── uploads/                       # Capas de jogos e logos enviadas pelo usuário
│   └── .htaccess                  # Proteção do diretório de uploads
├── auth.php                       # Verificação de sessão ativa
├── conexao.php                    # Conexão com o banco de dados MySQL
├── editar-desenvolvedora.php      # Edição de desenvolvedoras
├── editar-jogo.php                # Edição de jogos
├── excluir.php                    # Exclusão de jogos e desenvolvedoras
├── funcoes.php                    # Funções auxiliares (sanitização e upload)
├── index.php                      # Tela de login
├── logout.php                     # Encerramento de sessão
├── menu.php                       # Menu principal
├── registrar-desenvolvedoras.php  # Cadastro e listagem de desenvolvedoras
├── registrar-jogos.php            # Cadastro e listagem de jogos
├── seus-registros.php             # Listagem geral com busca e filtros
└── *.css                          # Folhas de estilo de cada tela
