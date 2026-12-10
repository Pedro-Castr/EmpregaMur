# Publicando o EmpregaMur (Render + TiDB Cloud, planos gratuitos)

## 1. Banco de dados no TiDB Cloud

1. Entre em https://tidbcloud.com (pode usar a conta do GitHub).
2. Crie uma instância **Starter** (gratuita), na região **N. Virginia (us-east-1)**.
3. Clique em **Connect**, gere uma senha e anote **host**, **usuário** e **senha**.
4. No terminal, na pasta do projeto, rode e informe esses três dados:

   ```bash
   bash docker/importar-banco.sh
   ```

## 2. Aplicação no Render

1. Envie o código para o GitHub.
2. Entre em https://render.com com a conta do GitHub.
3. Clique em **New > Blueprint** e escolha o repositório. O Render lê o arquivo `render.yaml`.
4. Preencha `DB_HOST`, `DB_USER` e `DB_PASSWORD` com os dados do TiDB.
5. Aguarde o deploy. O link público aparece no topo da página do serviço.

## Bom saber

- Depois de 15 minutos sem acessos o site "dorme"; o próximo acesso leva cerca de 1 minuto.
- Cada `git push` na branch principal publica uma nova versão.
- Contas de demonstração: `candidato@demo.com` e `empresa@demo.com`, senha `Demo@1234`.
- Visitantes podem editar os dados de demonstração. Para restaurar, rode `DROP DATABASE empregamur;`
  no SQL Editor do TiDB Cloud e importe o banco novamente.

## Rodando no seu computador

Só precisa do Docker:

```bash
docker compose up --build
```

Acesse http://localhost:8080. Para zerar o banco local: `docker compose down`.
