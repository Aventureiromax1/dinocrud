# 🦕 DinoCRUD – Laravel Edition

Sistema de cadastro e gerenciamento de dinossauros desenvolvido em **Laravel**, espelhando o molde e a arquitetura do projeto [Arthur-Felicio2/form_laravel](https://github.com/Arthur-Felicio2/form_laravel).

---

## 📁 Estrutura do Projeto

```
dinocrud/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php
│   │       ├── Admin/
│   │       │   └── DinossauroController.php  → Controller Web (CRUD, Uploads, Filtros)
│   │       └── api/
│   │           └── apiDinossauros.php        → Controller REST API
│   ├── Models/
│   │   └── Dinossauro.php                    → Model Eloquent
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   ├── app.php                               → Configuração de rotas e middlewares
│   └── providers.php
├── config/
│   ├── app.php
│   └── database.php                          → SQLite por padrão ou MySQL
├── database/
│   ├── migrations/
│   │   └── 2026_01_01_000000_create_dinossauros_table.php
│   ├── seeders/
│   │   └── DatabaseSeeder.php                → Seed com dinossauros iniciais
│   └── database.sqlite
├── public/
│   ├── index.php                             → Ponto de entrada do Laravel
│   ├── css/style.css                         → Estilos com tema pré-histórico
│   └── img/dinossauros/                      → Uploads de fotos
├── resources/
│   └── views/
│       ├── layout/
│       │   ├── site.blade.php                → Layout mestre
│       │   ├── _cabecalho.blade.php          → Navbar Materialize
│       │   └── _rodape.blade.php             → Rodapé
│       ├── admin/
│       │   └── dinossauros/
│       │       ├── index.blade.php           → Painel de gerenciamento (Admin)
│       │       ├── adicionar.blade.php       → Cadastro com auto-preenchimento
│       │       ├── editar.blade.php          → Edição
│       │       └── _form.blade.php           → Formulário reaproveitável
│       ├── view_dinossauros.blade.php        → Galeria pública (Cards)
│       └── view_form.blade.php               → Cadastro público
├── routes/
│   ├── web.php                               → Rotas Web
│   ├── api.php                               → Rotas API REST (apiResource)
│   └── console.php
├── artisan                                   → CLI do Laravel
├── composer.json
└── .env
```

---

## 🚀 Como Executar o Projeto

### 1. Iniciar o Servidor Laravel

Execute o comando padrão do Laravel:

```bash
php artisan serve
```

Ou através do npm:
```bash
npm start
```

Acesse no navegador:
```
http://127.0.0.1:8000
```

---

## 🧭 Rotas Disponíveis

### Rotas Web (`routes/web.php`)

| Método | Rota | Nome da Rota | Descrição |
|---|---|---|---|
| `GET` | `/` ou `/dinossauros` | `home` / `dinossauro.lista_publico` | Galeria pública com cards de dinossauros e busca |
| `GET` | `/alistar` | `dinossauro.adicionar_publico` | Formulário público de cadastro |
| `POST` | `/dinossauro/salvar` | `dinossauro.salvar_publico` | Processa o cadastro público |
| `GET` | `/admin/dinossauros` | `admin.dinossauros` | Painel de controle administrativo |
| `GET` | `/admin/dinossauros/adicionar` | `admin.dinossauros.adicionar` | Formulário administrativo |
| `POST` | `/admin/dinossauros/salvar` | `admin.dinossauros.salvar` | Salva registro no painel admin |
| `GET` | `/admin/dinossauros/editar/{id}` | `admin.dinossauros.editar` | Formulário de edição |
| `PUT` | `/admin/dinossauros/atualizar/{id}` | `admin.dinossauros.atualizar` | Atualiza registro |
| `GET` | `/admin/dinossauros/excluir/{id}` | `admin.dinossauros.excluir` | Exclui registro |
| `GET` | `/api/buscar-wiki?nome={termo}` | `dinossauro.buscar_wiki` | Consulta dinâmica à API da Wikipedia |

---

### Rotas da API RESTful (`routes/api.php`)

Controladas pelo [`app/Http/Controllers/api/apiDinossauros.php`](file:///Users/aventureiromax/dinocrud/app/Http/Controllers/api/apiDinossauros.php):

| Método | Endpoint | Ação do Controller | Código HTTP |
|---|---|---|---|
| `GET` | `/api/dinossauros` | `index()` | `200 OK` (Lista todos em JSON) |
| `POST` | `/api/dinossauros` | `store(Request)` | `201 Created` (Cria novo registro) |
| `GET` | `/api/dinossauros/{id}` | `show($id)` | `200 OK` / `404 Not Found` |
| `PUT` | `/api/dinossauros/{id}` | `update(Request, $id)` | `200 OK` / `404 Not Found` |
| `DELETE` | `/api/dinossauros/{id}` | `destroy($id)` | `200 OK` / `404 Not Found` |

---

## 🤖 Preenchimento Automático via Wikipedia

Ao preencher o formulário (seja público ou no painel administrativo):
1. Digite o nome do dinossauro (ex: *Tyrannosaurus rex*, *Triceratops*, *Velociraptor*).
2. Clique em **Buscar**.
3. Os campos **Nome**, **Descrição**, **Período**, **Dieta** e **Imagem** são preenchidos automaticamente.
