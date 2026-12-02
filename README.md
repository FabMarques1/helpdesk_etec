<p align="center">
  <img alt="Help Desk" src="assets/icon/favicon.svg" width="96">
</p>

<h1 align="center">Help Desk</h1>

**Sistema de gerenciamento de empréstimos de equipamentos de TI do laboratório de informática da escola.**

Projeto desenvolvido com **PHP**, **MySQL**, **HTML**, **Tailwind CSS** e **JavaScript**.

## Sumário

- [Sobre o projeto](#sobre-o-projeto)
- [Funcionalidades](#funcionalidades)
- [Status do desenvolvimento](#status-do-desenvolvimento)
- [Tecnologias](#tecnologias)
- [Instalação](#instalação)
- [Início rápido](#início-rápido)
- [Estrutura do projeto](#estrutura-do-projeto)
- [Banco de dados](#banco-de-dados)
- [Identidade visual](#identidade-visual)
- [Filosofia](#filosofia)
- [Contribuindo](#contribuindo)
- [Equipe](#equipe)
- [Licença](#licença)

```php
<?php
// php/cadastro.php — a matrícula é gerada automaticamente e a senha nunca é salva em texto puro
$senha     = password_hash($_POST["senha"], PASSWORD_DEFAULT);
$matricula = geraMatricula($pdo);
```

## Sobre o projeto

O Help Desk nasceu da necessidade de substituir os registros feitos manualmente em cadernos por um sistema digital. Ele permite controlar o **empréstimo e a devolução** de notebooks, projetores, cabos e outros equipamentos utilizados por alunos e professores, trazendo mais **organização, segurança e eficiência** para o laboratório.

## Funcionalidades

- Cadastro e login de contas, com validação dos campos no navegador (JavaScript)
- Senhas protegidas com `password_hash` (PHP)
- Geração automática de matrícula única de 5 caracteres para cada usuário
- Registro de empréstimos com verificação de regras de negócio (usuário bloqueado ou equipamento indisponível) por meio de *stored procedure*
- Atualização automática da disponibilidade do equipamento via *triggers* (emprestado ao registrar o empréstimo, disponível ao registrar a devolução)
- Cálculo de dias de atraso por meio de função SQL
- Visão com a lista de equipamentos disponíveis, que pode ser consultada com permissões reduzidas
- Perfis de acesso: Aluno, Professor, Estagiário e Administrador
- Usuário de banco de dados com permissões mínimas para o perfil de estagiário
- Interface escura, minimalista e responsiva, com ilustração animada de um notebook em *Point Art* (Canvas)

## Status do desenvolvimento

O projeto está em desenvolvimento. Situação atual:

| Item | Situação |
| --- | --- |
| Modelagem e criação do banco de dados (tabelas, triggers, procedure, função, view) | Concluído |
| Conexão com o banco via PDO | Concluído |
| Tela de cadastro integrada ao banco (`php/cadastro.php`) | Concluído |
| Tela de login (interface) | Concluído — autenticação no servidor ainda não implementada |
| Painel principal (`index.html`) | Página inicial provisória, com links para login e cadastro |
| Validação de e-mail institucional (`@aluno.cps.sp.gov.br` ou `@cps.sp.gov.br`) | Planejado |
| Telas de equipamentos, empréstimos, usuários, categorias e importação CSV | Planejado |
| Controle de permissões por perfil na aplicação | Planejado |
| Rotina de *upsert* para importação de patrimônios | Planejado |

## Tecnologias

| Tecnologia | Finalidade |
| --- | --- |
| HTML5 | Estruturação das páginas e formulários |
| CSS3 | Estilização e personalização das interfaces |
| Tailwind CSS | Organização dos componentes e responsividade |
| JavaScript | Validações, animações e interações |
| Canvas API | Ilustração animada do notebook |
| PHP 8 (PDO) | Back-end e acesso ao banco de dados |
| MySQL 8 | Banco de dados relacional |

## Instalação

Antes de começar, tenha instalado:

- [PHP](https://www.php.net/downloads) 8 ou superior, com a extensão `pdo_mysql`
- [MySQL](https://dev.mysql.com/downloads/) 8 ou superior
- Um servidor local, como [XAMPP](https://www.apachefriends.org/), WAMP ou o servidor embutido do PHP

Clone o repositório:

```bash
git clone https://github.com/<seu-usuario>/helpdesk_etec.git
cd helpdesk_etec
```

### 1. Configure o banco de dados

Importe os scripts da pasta `database/` **nesta ordem**:

```bash
# 1. Estrutura, dados iniciais, triggers e função de cálculo de atraso
mysql -u root -p < database/dump_db_26-11-2026_18-20.sql

# 2. Stored procedure de empréstimo
mysql -u root -p helpdesk_etec_db < database/procedures.sql

# 3. View de equipamentos disponíveis
mysql -u root -p helpdesk_etec_db < database/views.sql

# 4. Usuário de banco com permissões restritas (estagiário)
mysql -u root -p < database/users.sql
```

> O dump já inclui as *triggers* (`trg_emprestimo_after_insert_1` e `trg_emprestimo_after_update_1`) e a função `fn_calcular_dias_atraso`. Não é necessário executar `triggers.sql` novamente, pois isso causaria erro de duplicidade. O arquivo `triggers.sql` serve como referência do código.

> O dump contém registros de teste (usuário, equipamento e empréstimo). Remova-os antes de colocar o sistema em uso.

### 2. Configure a conexão

Edite o arquivo `config/conexao.php` com as credenciais do seu ambiente:

```php
$host    = "localhost";
$banco   = "helpdesk_etec_db";
$usuario = "seu_usuario";
$senha   = "sua_senha";
```

> **Atenção:** nunca publique senhas reais no repositório. Prefira usar variáveis de ambiente ou um arquivo de configuração fora do controle de versão (adicione-o ao `.gitignore`). Se alguma credencial já foi enviada ao GitHub, troque-a.

## Início rápido

Com o banco configurado, inicie o servidor embutido do PHP na raiz do projeto:

```bash
php -S localhost:8000
```

Acesse no navegador:

- Página inicial: http://localhost:8000/index.html
- Cadastro: http://localhost:8000/php/cadastro.php
- Login: http://localhost:8000/php/login.php

Se estiver usando XAMPP ou WAMP, copie a pasta do projeto para `htdocs` (ou `www`) e acesse `http://localhost/helpdesk_etec/`.

## Estrutura do projeto

```
helpdesk_etec/
├── assets/
│   ├── css/
│   │   ├── style.css        # Estilização do login e cadastro
│   │   └── tailwind.css     # Estilos do Tailwind CSS
│   ├── icon/
│   │   └── favicon.svg      # Ícone do sistema
│   └── js/
│       └── script.js        # Validações e animações das telas de autenticação
├── config/
│   └── conexao.php          # Conexão com o MySQL via PDO
├── database/
│   ├── dump_db_*.sql        # Estrutura, dados, triggers e função
│   ├── procedures.sql       # sp_registrar_emprestimo
│   ├── triggers.sql         # Triggers de empréstimo/devolução (referência)
│   ├── views.sql            # vw_equipamentos_disponiveis
│   └── users.sql            # Usuário "estagiario" e permissões
├── php/
│   ├── cadastro.php         # Criação de contas
│   └── login.php            # Tela de autenticação
├── index.html               # Página inicial
└── README.md
```

## Banco de dados

O banco `helpdesk_etec_db` é composto pelas seguintes tabelas:

| Tabela | Descrição |
| --- | --- |
| `tbl_usuarios` | Usuários do sistema (nome, sobrenome, matrícula, e-mail, senha, bloqueio e tipo) |
| `tbl_tipo_usuario` | Perfis: Aluno, Professor, Estagiário e Administrador |
| `tbl_equipamentos` | Equipamentos, identificados pelo número de patrimônio único |
| `tbl_categoria` | Categorias dos equipamentos (notebooks, projetores, cabos etc.) |
| `tbl_estado_equipamento` | Estados: Disponível, Empréstimo e Manutenção |
| `tbl_emprestimos` | Movimentações, com datas de retirada, prevista e de devolução |

Objetos de programação:

| Objeto | Tipo | Função |
| --- | --- | --- |
| `sp_registrar_emprestimo(p_id_usuario, p_id_equipamento)` | Procedure | Valida se o usuário não está bloqueado e se o equipamento está disponível antes de registrar o empréstimo, dentro de uma transação |
| `trg_emprestimo_after_insert_1` | Trigger | Marca o equipamento como emprestado após o registro do empréstimo |
| `trg_emprestimo_after_update_1` | Trigger | Marca o equipamento como disponível quando a data de devolução é preenchida |
| `fn_calcular_dias_atraso(data_prevista, data_devolucao)` | Função | Retorna a diferença em dias entre a data prevista e a devolução |
| `vw_equipamentos_disponiveis` | View | Lista patrimônio, descrição e categoria dos equipamentos disponíveis |

### Permissões

O script `database/users.sql` cria o usuário `estagiario`, sem privilégios por padrão, com apenas estas permissões:

- `SELECT` na view `vw_equipamentos_disponiveis`
- `SELECT`, `INSERT` e `UPDATE` na tabela `tbl_emprestimos`

> Altere a senha desse usuário em `users.sql` antes de usá-lo em um ambiente real.

## Identidade visual

O Help Desk utiliza um tema escuro e minimalista, com as seguintes cores:

| Cor | Hexadecimal | Aplicação |
| --- | --- | --- |
| Roxo | `#4D21FD` | Botões e destaques |
| Azul-claro | `#DDEDFD` | Textos e elementos complementares |
| Roxo-escuro | `#140D36` | Fundo do sistema |

## Filosofia

A proposta é manter o projeto simples, organizado e fácil de evoluir: estrutura, estilo e comportamento separados em arquivos próprios, nomes padronizados, regras de negócio protegidas no banco de dados e interfaces preparadas para receber dados reais, sem dados fictícios na aplicação.

## Contribuindo

Contribuições são bem-vindas, seja com código, correções, melhorias de documentação ou testes.

1. Faça um *fork* do projeto
2. Crie uma branch para a sua alteração (`git checkout -b minha-alteracao`)
3. Faça o commit (`git commit -m "Descreve a alteração"`)
4. Envie para o repositório (`git push origin minha-alteracao`)
5. Abra um *Pull Request*

### Segurança

Se encontrar uma vulnerabilidade, avise a equipe diretamente, sem abrir uma *issue* pública.

## Equipe

<!-- Substitua pelos nomes e perfis dos integrantes -->

- **Nome do integrante** — [@usuario](https://github.com/usuario)
- **Nome do integrante** — [@usuario](https://github.com/usuario)

Projeto desenvolvido na **Etec**, no curso de Informática.

## Licença

<!-- Defina a licença do projeto, por exemplo MIT, e adicione o arquivo LICENSE -->

[MIT](LICENSE)
