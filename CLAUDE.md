# EmpregaMur

Plataforma web de vagas de emprego com um feed de publicações, feita como projeto do curso de Análise e Desenvolvimento de Sistemas na FASM. Rodava originalmente em Windows com WAMP, com o banco administrado pelo MySQL Workbench.

## Publicação

O projeto é exibido como portfólio em https://empregamur.onrender.com, sem custo: aplicação no **Render** (Docker, plano gratuito, configurado em `render.yaml`) e banco no **TiDB Cloud Starter**. Cada push na `main` publica uma nova versão. O banco na nuvem é importado com `bash docker/importar-banco.sh`.

## Stack

- PHP sobre o microframework **AtomPHP** (desenvolvido em sala de aula), em `core/`
- TiDB (compatível com MySQL), acessado via PDO
- Bootstrap 5, JavaScript puro, SweetAlert2 e Toastify
- Composer (apenas autoload PSR-4); npm é usado para o Prettier e declara o SweetAlert2
- Docker (PHP 8.2 + Apache); `docker compose up --build` sobe o app e um TiDB local em http://localhost:8080

## Estrutura

| Caminho | Conteúdo |
|---|---|
| `public/` | Raiz web: `index.php` (front controller), `assets/`, e `fotoPF.php`, `fotoPJ.php`, `post.php` (servem imagens do banco) |
| `app/Controller/` | Controllers |
| `app/Model/` | Models |
| `app/View/` | Views: `comuns/` (cabeçalho, rodapé, erros), `login/`, `sistema/` |
| `app/Config/` | `Constants.php`, `empregamur.sql` (esquema), `inserts.sql` (dados iniciais), `demo.sql`, `demo_extra.sql` e `demo_fotos.sql` (dados fictícios) |
| `docker/` | Configuração do Apache e PHP, script para importar o banco na nuvem |
| `core/Library/` | Framework: rotas, controller e model base, query builder, sessão, validação |
| `core/Helper/` | Funções auxiliares (`baseUrl()`, `setValor()` etc.) |

## Como funciona

- A URL é `/Controller/metodo/acao/id`, lida de `REQUEST_URI` em `core/Library/RequestTrait.php`. A aplicação precisa estar na **raiz do domínio**, com a raiz web em `public/` e todas as rotas reescritas para `index.php`.
- Controllers estendem `ControllerMain` e usam `loadView()`. Models estendem `ModelMain` e usam o query builder de `core/Library/Database.php`.
- Login usa sessão nativa do PHP (`$_SESSION`), gravada em arquivo.
- Imagens são armazenadas no banco (`LONGBLOB`), não em disco.

## Usuários

- **PF (candidato):** currículo com escolaridade, experiências e qualificações; busca e candidatura a vagas; publicações.
- **PJ (empresa):** perfil do estabelecimento; criação de vagas; lista de candidatos; publicações.
- **AD:** existe no banco, sem telas funcionais.

## Permissões e segurança

- O roteador só chama métodos **públicos declarados no próprio controller**.
- Toda ação que altera ou expõe dados começa com `exigeLogin()`, `exigeDono()` ou `exigeCurriculo()` (em `ControllerMain`). IDs do dono vêm da sessão, nunca do formulário.
- Cada model lista em `$campos` as colunas graváveis; coluna nova precisa entrar na lista.
- Nas views, texto vindo do banco passa por `e()`. `setValor()` já devolve escapado.
- Uploads passam por `lerImagemEnviada()` (JPG, PNG, GIF, WEBP até 2 MB).
- Contas de demonstração (`CONTAS_DEMO` em `Constants.php`) não podem trocar a senha nem ser excluídas.

## Banco de dados

Ordem: `empregamur.sql`, `inserts.sql`, `demo.sql`, `demo_extra.sql`, `demo_fotos.sql`.

O TiDB não suporta triggers, procedures nem eventos, então essa lógica está no PHP: sincronização de nome e foto nos métodos `insert`/`update` de `PerfilModel`, `CurriculoModel` e `EstabelecimentoModel`; status das vagas em `VagasModel::atualizaStatus()`.

## Configuração

Variáveis de ambiente (ou arquivo `.env` na raiz, em formato INI): `BASEURL` (com barra no final; no Render é preenchida automaticamente), `DB_CONNECTION` (padrão `mysql`), `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, `DB_SSL_CA` (obrigatória no TiDB Cloud).

## Limitações conhecidas

- Recuperação de senha por e-mail foi removida: o plano gratuito do Render bloqueia SMTP, e a versão antiga permitia tomar qualquer conta (o código está no histórico do git).
- Não há token CSRF; a proteção atual é o cookie `SameSite=Lax`.
- Não há telas de administrador.
- `ModelMain::update` trata "nenhuma linha alterada" como falha, então salvar um formulário sem mudar nada volta para o formulário.

## Convenções

- Código, comentários, mensagens de interface e commits em português
- Formatação: `.editorconfig` (PHP com 4 espaços, demais com 2) e Prettier (`npm run lint:fix`)
