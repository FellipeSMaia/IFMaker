# IFMaker — Sistema de Gestão e Controle de Inventário

Sistema web desenvolvido para auxiliar na gestão e no controle dos equipamentos e materiais do laboratório IFMaker do Instituto Federal de Goiás (IFG) – Câmpus Uruaçu.

O projeto tem como objetivo centralizar as informações do inventário, facilitar o acompanhamento dos empréstimos e registrar as movimentações dos itens, contribuindo para a organização, a rastreabilidade e a preservação do histórico de utilização dos recursos do laboratório.

## Objetivos do projeto

- Centralizar o cadastro e o gerenciamento dos itens do inventário.
- Facilitar a consulta e a localização dos equipamentos e materiais.
- Controlar os empréstimos e acompanhar sua situação.
- Registrar o histórico de movimentações do inventário.
- Organizar as informações de notas fiscais e documentos relacionados aos itens.
- Disponibilizar relatórios para auxiliar no acompanhamento e na gestão do laboratório.
- Divulgar atividades, eventos e projetos relacionados ao IFMaker.

## Funcionalidades

- **Inventário:** cadastro, consulta, pesquisa, edição e exclusão de itens.
- **Empréstimos:** gerenciamento e acompanhamento dos empréstimos de materiais e equipamentos.
- **Histórico de movimentações:** registro e consulta das operações relacionadas aos itens e aos empréstimos.
- **Relatórios em PDF:** geração de relatórios do histórico com opções de filtragem.
- **Notas fiscais:** cadastro e consulta de informações e documentos fiscais associados ao inventário.
- **Eventos:** página destinada à divulgação de eventos, atividades, projetos e registros relacionados ao IFMaker.
- **Autenticação e controle de acesso:** acesso ao sistema com permissões conforme o perfil do usuário.

## Tecnologias utilizadas

- **PHP** — linguagem de programação do backend.
- **Laravel** — framework para desenvolvimento da aplicação web.
- **Livewire 4** — construção de interfaces dinâmicas utilizando componentes integrados ao Laravel.
- **Blade** — mecanismo de templates para as páginas da aplicação.
- **JavaScript** — funcionalidades e interações no frontend.
- **Tailwind CSS** — estilização e construção da interface.
- **MySQL** — sistema gerenciador de banco de dados.
- **Vite e npm** — gerenciamento e compilação dos recursos do frontend.
- **Composer** — gerenciamento das dependências PHP.

## Requisitos para execução

Antes de iniciar, certifique-se de ter instalado:

- PHP em versão compatível com o projeto.
- Composer.
- Node.js e npm.
- MySQL.
- Git.

## Instalação e configuração

### 1. Clone o repositório

```bash
git clone https://github.com/FellipeSMaia/IFMaker.git
```

Entre na pasta do projeto:

```bash
cd IFMaker
```

### 2. Instale as dependências

Instale as dependências do PHP:

```bash
composer install
```

Instale as dependências do frontend:

```bash
npm install
```

### 3. Configure as variáveis de ambiente

Crie o arquivo `.env` a partir do arquivo de exemplo:

```bash
copy .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

### 4. Configure o banco de dados

Crie um banco de dados MySQL para o projeto e configure as variáveis correspondentes no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventario
DB_USERNAME=root
DB_PASSWORD=
```

Ajuste o nome do banco, o usuário e a senha conforme seu ambiente.

### 5. Execute as migrações

```bash
php artisan migrate
```

Esse comando cria as tabelas definidas nas migrações do projeto.

Se a aplicação exigir dados iniciais, execute os seeders disponíveis conforme a configuração do projeto.

### 6. Inicie a aplicação

Em um terminal, inicie o servidor Laravel:

```bash
php artisan serve
```

Em outro terminal, inicie o Vite:

```bash
npm run dev
```

Acesse o endereço local apresentado pelo Laravel, normalmente:

http://127.0.0.1:8000

## Estrutura geral do projeto

A aplicação segue a estrutura de diretórios do Laravel, com componentes Livewire responsáveis pelas interações da interface.

- `app/` — modelos, componentes, controladores e regras da aplicação.
- `resources/views/` — páginas Blade e elementos visuais.
- `resources/js/` — recursos JavaScript.
- `resources/css/` — estilos da aplicação.
- `routes/` — definição das rotas.
- `database/migrations/` — estrutura e evolução do banco de dados.
- `database/seeders/` — configuração de dados iniciais, quando disponíveis.
- `tests/` — testes automatizados existentes no projeto.

## Testes

O sistema pode ser avaliado por meio de testes funcionais das principais operações, incluindo cadastro, edição, exclusão e pesquisa de itens, gerenciamento de empréstimos, consulta do histórico, geração de relatórios e controle de acesso.

Os testes devem verificar se as funcionalidades atendem aos comportamentos esperados e se as operações realizadas são refletidas corretamente no sistema.

## Contexto acadêmico

Este projeto está relacionado ao Trabalho de Conclusão de Curso (TCC) em Análise e Desenvolvimento de Sistemas, com foco no desenvolvimento de uma solução web para apoiar a gestão do inventário do laboratório IFMaker do IFG – Câmpus Uruaçu.

A proposta busca substituir controles dispersos por uma aplicação centralizada, contribuindo para a organização das informações, o acompanhamento da utilização dos recursos e a transparência das movimentações do laboratório.

## Repositório

Código-fonte: https://github.com/FellipeSMaia/IFMaker

---

Desenvolvido como projeto acadêmico para o IFG – Câmpus Uruaçu.