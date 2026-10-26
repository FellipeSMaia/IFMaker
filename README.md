# IFMaker — Sistema de Gestão e Controle de Inventário

Sistema web desenvolvido para a gestão, o controle de inventário e o acompanhamento de empréstimos de equipamentos e materiais do laboratório **IFMaker** do **Instituto Federal de Goiás (IFG) – Câmpus Uruaçu**.

O projeto centraliza o inventário do laboratório, automatiza o fluxo de empréstimos e devoluções para a comunidade acadêmica, registra a rastreabilidade patrimonial com histórico detalhado e oferece um portal público para divulgação de eventos, conquistas, serviços e equipamentos disponíveis.

---

## Objetivos do Projeto

- **Centralização Patrimonial:** Cadastrar, organizar e controlar máquinas, insumos, componentes e ferramentas do laboratório.
- **Controle de Empréstimos:** Acompanhar o ciclo de vida dos empréstimos (pendente, aprovado, devolvido, atrasado, avaria ou troca).
- **Rastreabilidade e Auditoria:** Registrar alterações de estoque e dados patrimoniais com histórico de movimentações e emissão de relatórios em PDF.
- **Gestão de Documentos Fiscais:** Vincular notas fiscais de aquisição diretamente aos itens cadastrados.
- **Portal Aberto à Comunidade:** Divulgar eventos, treinamentos, serviços e vitrine de equipamentos para alunos, servidores e comunidade externa.
- **Segurança e Perfis de Acesso:** Separação entre acessos administrativos, monitores do laboratório e visualização pública.

---

## Funcionalidades Principais

- **Inventário:** Cadastro, consulta com busca reativa, filtros por categoria/status, edição e desativação lógica de itens.
- **Controle de Empréstimos:**
  - Solicitação de empréstimos por monitores ou administradores para alunos cadastrados.
  - Aprovação, baixa por devolução total/parcial, troca de item avariado por substituto e registro de perdas.
  - Alertas visuais para empréstimos vencidos ou pendentes de aprovação.
- **Relatórios em PDF:** Geração de relatórios com paginação, filtros de período, categoria de movimentação e item específico via DomPDF.
- **Gestão de Monitores:** Módulo exclusivo para administradores criarem e gerenciarem as contas dos monitores do laboratório.
- **Notas Fiscais:** Cadastro de notas fiscais com anexos digitais, controle de garantia e vínculo N:N com itens do inventário.
- **Mural & Vitrine do Laboratório (Público):**
  - Vitrine com especificações técnicas e fotos dos equipamentos.
  - Catálogo de serviços ofertados (prototipagem 3D, corte a laser, bancadas de eletrônica).
  - Mural de eventos com calendário, status de inscrições e galeria de conquistas do laboratório.
- **Auditoria com Soft Deletes:** Exclusão lógica em todas as tabelas operacionais, preservando o histórico e a integridade de dados para fins patrimoniais.

---

## Perfis e Controle de Acesso

O sistema utiliza arquitetura multi-guard para garantir isolamento de permissões:

| Perfil | Guard / Acesso | Permissões |
| :--- | :--- | :--- |
| **Visitante / Público** | Não autenticado | Acesso à Home, Sobre, Mural de Eventos, Vitrine do Laboratório e Contatos. |
| **Monitor** | Guard `monitor` | Acesso ao Inventário, solicitação de empréstimos para alunos e consulta aos serviços. Não pode aprovar seus próprios empréstimos nem gerenciar outros monitores. |
| **Administrador** | Guard `web` | Acesso irrestrito: aprovação de empréstimos, gestão de monitores, relatórios em PDF, notas fiscais, perfil e configurações. |

> **Nota de Segurança:** O cadastro público de novos usuários (`/register`) foi desativado. A criação e o provisionamento de contas de administradores são realizados exclusivamente via Seeders ou console.

---

## Tecnologias Utilizadas

- **Backend:** [PHP 8.3+](https://www.php.net/) com [Laravel 11](https://laravel.com/)
- **Frontend Reativo:** [Livewire 4](https://livewire.laravel.com/) e [Blade Templates](https://laravel.com/docs/blade)
- **Estilização:** [Tailwind CSS 3](https://tailwindcss.com/)
- **Banco de Dados:** [MySQL 8.0+](https://www.mysql.com/)
- **Geração de Documentos:** [Barryvdh Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf)
- **Compilação de Assets:** [Vite](https://vitejs.dev/) e [npm](https://www.npmjs.com/)
- **Gerenciador de Dependências:** [Composer](https://getcomposer.org/)

---

## Requisitos de Sistema

Certifique-se de ter instalado em seu ambiente:

- **PHP >= 8.3** (com extensões `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `curl`, `gd`)
- **Composer >= 2.x**
- **Node.js >= 18.x** e **npm**
- **MySQL >= 8.0**
- **Git**

---

## Instalação e Configuração

### 1. Clonar o Repositório

```bash
git clone https://github.com/FellipeSMaia/IFMaker.git
cd IFMaker
```

### 2. Instalar Dependências

Instale as dependências do PHP:
```bash
composer install
```

Instale as dependências do frontend:
```bash
npm install
```

### 3. Configurar Variáveis de Ambiente

Copie o arquivo de exemplo para criar seu `.env`:
```bash
# No Windows (PowerShell/CMD):
copy .env.example .env

# No Linux/macOS:
cp .env.example .env
```

Gere a chave de criptografia da aplicação:
```bash
php artisan key:generate
```

### 4. Configurar o Banco de Dados

Crie um banco de dados MySQL chamado `inventario` (ou com o nome de sua preferência) e configure as variáveis no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventario
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

### 5. Executar Migrações e Seeders

Execute as migrações para criar as tabelas no banco de dados:
```bash
php artisan migrate
```

Crie o link simbólico para acesso público aos arquivos e imagens de upload (`storage`):
```bash
php artisan storage:link
```

Popule o banco com os usuários administradores, monitores e massa de testes:
```bash
php artisan db:seed
```

> Caso queira popular apenas os usuários administradores:
> ```bash
> php artisan db:seed --class=UserSeeder
> ```

---

## Credenciais de Acesso Padrão (Ambiente de Testes / Avaliação)

Após executar as seeders, utilize as credenciais abaixo na tela de login (`/login`):

### Administradores (Guard `web`):
- **Email:** `admin@ifmaker.com` | **Senha:** `password`
- **Email:** `professor@ifmaker.com` | **Senha:** `password`
- **Email:** `test@example.com` | **Senha:** `password`

### Monitores (Guard `monitor`):
- **Email:** `joao.monitor@example.com` | **Senha:** `password123` *(Matrícula: MON-001)*
- **Email:** `ana.monitor@example.com` | **Senha:** `password123` *(Matrícula: MON-002)*

---

## Execução da Aplicação

Para iniciar o ambiente local de desenvolvimento, utilize dois terminais:

**Terminal 1 — Servidor Laravel:**
```bash
php artisan serve
```

**Terminal 2 — Compilação e Hot Reload do Vite:**
```bash
npm run dev
```

Acesse a aplicação no navegador em:
**http://127.0.0.1:8000**

---

## Testes Automatizados

O projeto conta com uma suíte de testes de integração e regras de negócio com **100 testes automatizados** (Feature Tests) utilizando SQLite em memória:

```bash
php artisan test
```

### Principais Módulos Testados:
- **Autenticação:** Fluxos de login multi-guard (`web` e `monitor`), bloqueio de auto-registro e logout.
- **Inventário:** Criação, edição, validação de patrimônio, busca e soft delete de itens.
- **Empréstimos:** Aprovação, devolução, controle de estoque e integridade com itens substitutos.
- **Relatórios em PDF:** Validação de filtros, autorização e geração do binário PDF via DomPDF.
- **Gestão de Monitores:** Restrição exclusiva para administradores e isolamento de rotas.
- **Segurança & Soft Deletes:** Garantia de persistência lógica em 12 tabelas do sistema.

---

## Estrutura de Diretórios

```text
ifmaker/
├── app/
│   ├── Http/Controllers/     # Controladores HTTP (Auth, Relatórios, Monitores, Usuários)
│   ├── Http/Middleware/      # Middlewares (EnsureUserIsAdmin, Autenticação)
│   ├── Livewire/             # Componentes reativos (Inventário, Empréstimos, Laboratório, Mural, etc.)
│   ├── Models/               # Models Eloquent com SoftDeletes
│   └── Observers/            # Observers para auditoria e log automático de movimentações
├── database/
│   ├── migrations/           # Migrações do banco de dados (29 migrações estruturais)
│   └── seeders/              # Seeders com restauração e idempotência (UserSeeder, DadosTesteSeeder)
├── resources/
│   ├── views/
│   │   ├── components/       # Componentes Blade reutilizáveis
│   │   ├── layouts/          # Layouts base (app, guest, navbar pública, topbar)
│   │   ├── livewire/         # Views associadas aos componentes Livewire
│   │   ├── pages/            # Wrappers de páginas organizadas por módulo
│   │   └── pdf/              # Templates de impressão e relatórios em PDF
├── routes/
│   ├── modules/              # Rotas modularizadas (mural, inventario, emprestimos, relatorios, etc.)
│   ├── auth.php              # Rotas de autenticação (Breeze multi-guard)
│   └── web.php               # Rota raiz e inclusão dos módulos
└── tests/
    └── Feature/              # Suíte completa de testes funcionais e de integração
```

---

## Contexto Acadêmico

Este projeto integra o **Trabalho de Conclusão de Curso (TCC)** no curso de **Tecnologia em Análise e Desenvolvimento de Sistemas** pelo **Instituto Federal de Educação, Ciência e Tecnologia de Goiás (IFG) – Câmpus Uruaçu**.

A proposta substitui formulários e planilhas dispersas por uma solução web centralizada, ágil e auditável, garantindo conformidade patrimonial, suporte às aulas práticas e transparência no uso dos recursos públicos do laboratório.

---

## Licença e Autoria

- **Autor:** Fellipe Souza Maia
- **Instituição:** Instituto Federal de Goiás — Câmpus Uruaçu
- **Repositório:** [https://github.com/FellipeSMaia/IFMaker](https://github.com/FellipeSMaia/IFMaker)
