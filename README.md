# 🦕 DinoCRUD – Cadastro de Dinossauros em PHP

Sistema CRUD completo para cadastro e gerenciamento de dinossauros, com preenchimento automático via Wikipedia.

---

## 📁 Estrutura de Arquivos

```
dinocrud/
├── db.php           → Conexão com o banco de dados (configuração aqui)
├── buscar_dino.php  → Endpoint AJAX que busca dados na Wikipedia API
├── index.php        → Listagem / Dashboard principal
├── cadastrar.php    → Formulário de cadastro (com auto-preenchimento)
├── editar.php       → Formulário de edição
├── deletar.php      → Confirmação e exclusão
├── ver.php          → Visualização detalhada de um dinossauro
├── style.css        → Estilos globais (tema fóssil/pré-histórico)
└── README.md        → Este arquivo
```

---

## ⚙️ Requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior (ou MariaDB)
- Extensões PHP: `pdo`, `pdo_mysql`, `allow_url_fopen` ativo

---

## 🚀 Como configurar

### 1. Configure o banco de dados

Abra o arquivo **`db.php`** e altere as credenciais:

```php
$host    = 'localhost';   // servidor do MySQL
$db      = 'dinossauros_db';  // nome do banco (criado automaticamente)
$user    = 'root';        // usuário do MySQL
$pass    = '';            // senha do MySQL
```

> ✅ O banco de dados e a tabela são criados **automaticamente** na primeira execução.

### 2. Coloque os arquivos no servidor

- **XAMPP/WAMP**: pasta `htdocs/dinocrud/`
- **LAMP**: `/var/www/html/dinocrud/`

### 3. Acesse no navegador

```
http://localhost/dinocrud/index.php
```

---

## 🗄️ Estrutura da Tabela

```sql
CREATE TABLE dinossauros (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nome          VARCHAR(255)  NOT NULL,
    periodo       VARCHAR(150),   -- Triássico, Jurássico, Cretáceo…
    dieta         VARCHAR(100),   -- Carnívoro, Herbívoro, Onívoro, Piscívoro
    comprimento   VARCHAR(100),   -- Ex: "12 metros"
    peso          VARCHAR(100),   -- Ex: "7 toneladas"
    descricao     TEXT,
    imagem_url    VARCHAR(1000),
    tipo_cadastro ENUM('manual','automatico') DEFAULT 'manual',
    criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## 🤖 Preenchimento Automático (Wikipedia)

O sistema usa a **Wikipedia REST API** para buscar dados automaticamente:

1. Na tela de **Cadastrar** ou **Editar**, digite o nome do dinossauro no campo de busca
2. Clique em **🔍 Buscar**
3. Os campos são preenchidos automaticamente:
   - Nome
   - Descrição (resumo da Wikipedia)
   - URL da imagem (thumbnail ou imagem original)
   - Período geológico (extraído do texto via heurística)
   - Dieta (extraída do texto via heurística)

> 💡 Dica: Use o nome científico em inglês para melhores resultados.  
> Exemplos: `Tyrannosaurus rex`, `Triceratops`, `Brachiosaurus`, `Velociraptor`

---

## 📄 Funcionalidades do CRUD

| Operação | Arquivo | Descrição |
|----------|---------|-----------|
| **Listar**   | `index.php`     | Grid de cards com busca e filtros |
| **Criar**    | `cadastrar.php` | Formulário + auto-preenchimento Wikipedia |
| **Ler**      | `ver.php`       | Página de detalhe do dinossauro |
| **Editar**   | `editar.php`    | Formulário pré-preenchido + recarregar Wikipedia |
| **Deletar**  | `deletar.php`   | Confirmação antes de excluir |

---

## 🛠️ Possíveis problemas

**"allow_url_fopen disabled"**: Ative no `php.ini`:
```
allow_url_fopen = On
```

**Imagens não carregam**: Verifique se a URL da imagem é pública e acessível.

**Banco de dados não conecta**: Verifique se o MySQL está rodando e as credenciais em `db.php`.

---

## 🎨 Design

Tema **Fóssil / Pré-histórico** com:
- Paleta escura em âmbar e dourado
- Tipografia Playfair Display + DM Sans (Google Fonts)
- Cards com hover animado
- Badges de tipo (Manual / Wikipedia)
- Preview de imagem em tempo real
