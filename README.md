<div align="center">

<img src="./assets/logo-grande.jpg" alt="FrameZero Gaming News" width="100%">

# 🎮 FrameZero

### Portal de notícias de games feito com PHP e MySQL

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

![Status](https://img.shields.io/badge/status-em%20desenvolvimento-00E5FF?style=flat-square&labelColor=0B0F17)
![Tipo](https://img.shields.io/badge/projeto-acad%C3%AAmico-FF2E63?style=flat-square&labelColor=0B0F17)

[Sobre](#-sobre) •
[Funcionalidades](#-funcionalidades) •
[Fluxo](#-fluxo-de-navegação) •
[Banco de dados](#️-banco-de-dados) •
[Como rodar](#-como-rodar) •
[Roadmap](#️-roadmap)

</div>

---

## 🚀 Sobre

O **FrameZero** é um portal de notícias sobre o universo dos games, com tema escuro e detalhes em ciano. Visitantes leem as notícias, e usuários cadastrados publicam, editam e excluem as próprias.

## ✨ Funcionalidades

| | Funcionalidade | Visitante | Usuário logado |
|:---:|---|:---:|:---:|
| 📰 | Ver notícias | ✅ | ✅ |
| 📝 | Criar conta e fazer login | ✅ | — |
| ➕ | Publicar notícia | ❌ | ✅ |
| ✏️ | Editar a própria notícia | ❌ | ✅ |
| 🗑️ | Excluir a própria notícia | ❌ | ✅ |
| 👤 | Atualizar o e-mail do perfil | ❌ | ✅ |
| ⚠️ | Excluir a conta e suas notícias | ❌ | ✅ |

> [!NOTE]
> Os destaques da página inicial e as preferências do perfil ainda são apenas demonstrativos.

## 🧭 Fluxo de navegação

```mermaid
flowchart LR
    A([🏠 Início]) --> B([📰 Notícias])
    A --> C([📝 Cadastro])
    A --> D([🔐 Login])
    C --> A
    D --> E([👤 Perfil])
    E --> F([➕ Nova notícia])
    F --> B
    B --> G([✏️ Editar])
    B --> H([🗑️ Excluir])
    E --> I([⚠️ Excluir conta])
    I --> A
```

## 🗄️ Banco de dados

```mermaid
erDiagram
    USUARIOS ||--o{ NOTICIAS : publica
    USUARIOS {
        int id PK
        string email
        string senha
    }
    NOTICIAS {
        int id PK
        string titulo
        string descricao
        int id_usuario FK
    }
```

## 🏗️ Estrutura do projeto

```text
Frame_Zero/
├── 🖼️ assets/                 # logos e imagens
│
├── ⚙️ conn.php                # conexão com o banco
├── ⚙️ config.php              # topo, menu, rodapé e mensagens
├── ⚙️ configUsuario.php       # funções de usuário
├── ⚙️ configPostagem.php      # funções de notícia
│
├── 🏠 index.php               # página inicial
├── 📰 posts.php               # lista de notícias
├── ➕ inserir-postagem.php    # nova notícia
├── ✏️ editar-postagem.php     # edição
├── 🗑️ deletar-postagem.php    # exclusão
│
├── 📝 cadastroFront.php       # formulário de cadastro
├── 📝 cadastroBack.php        # processa o cadastro
├── 🔐 login.php               # formulário de login
├── 🔐 loginBack.php           # processa o login
├── 👤 perfil.php              # perfil
├── 👤 atualizarPerfil.php     # atualiza o e-mail
├── ⚠️ deletarUsuario.php      # exclui a conta
├── 🚪 sairUsuario.php         # logout
│
└── 🎨 style.css               # identidade visual
```

## ⚡ Como rodar

**Pré-requisito:** [XAMPP](https://www.apachefriends.org/) instalado.

**1. Clone dentro da pasta `htdocs`**

```bash
cd C:\xampp\htdocs
git clone https://github.com/gabrielwestfal/Frame_Zero.git
```

**2. Inicie o Apache e o MySQL** pelo painel do XAMPP.

**3. Crie o banco** em `http://localhost/phpmyadmin`, na aba **SQL**:

<details>
<summary>📋 <b>Clique para ver o script SQL</b></summary>

```sql
CREATE DATABASE IF NOT EXISTS Frame_Zero;
USE Frame_Zero;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(120) NOT NULL,
    descricao VARCHAR(220) NOT NULL,
    id_usuario INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);
```

</details>

**4. Acesse** 👉 `http://localhost/Frame_Zero`

## 🎨 Identidade visual

| Cor | Hex | Uso |
|:---:|:---:|---|
| ![](https://img.shields.io/badge/%20-0B0F17?style=for-the-badge) | `#0B0F17` | Fundo |
| ![](https://img.shields.io/badge/%20-141B29?style=for-the-badge) | `#141B29` | Cards e painéis |
| ![](https://img.shields.io/badge/%20-00E5FF?style=for-the-badge) | `#00E5FF` | Destaque principal |
| ![](https://img.shields.io/badge/%20-FF2E63?style=for-the-badge) | `#FF2E63` | Urgente |
| ![](https://img.shields.io/badge/%20-F8FAFC?style=for-the-badge) | `#F8FAFC` | Texto |

**Fontes:** Space Grotesk, Inter e JetBrains Mono · **Ícones:** [Ionicons](https://ionic.io/ionicons)

## 🛣️ Roadmap

- [x] Cadastro, login e logout
- [x] CRUD de notícias
- [x] Exclusão de conta
- [ ] Senhas com `password_hash`
- [ ] Consultas preparadas contra SQL injection
- [ ] Busca e filtro por categoria
- [ ] Imagem de capa nas notícias

> [!WARNING]
> Projeto de estudo. Ainda não está pronto para produção, pois as senhas são salvas em texto puro.

---

<div align="center">

### 👨‍💻 Autor

**Gabriel Westfal**<br>
Sistemas para Internet · IFES Campus Santa Teresa

[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/gabrielwestfal)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge)](https://www.linkedin.com/in/gabrielwestfal/)

⭐ **Gostou do projeto? Deixe uma estrela!**

</div>
