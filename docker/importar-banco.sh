#!/usr/bin/env bash
# Cria as tabelas e os dados de demonstração no TiDB Cloud.
# Uso: bash docker/importar-banco.sh
set -euo pipefail
cd "$(dirname "$0")/.."

read -rp "Host do TiDB: " HOST
read -rp "Usuário: " USUARIO
read -rsp "Senha: " MYSQL_PWD
echo
export MYSQL_PWD

cat app/Config/empregamur.sql app/Config/inserts.sql app/Config/demo.sql |
  docker run -i --rm -e MYSQL_PWD mysql:8.0 mysql \
    -h "$HOST" -P 4000 -u "$USUARIO" \
    --ssl-mode=VERIFY_IDENTITY --ssl-ca=/etc/pki/tls/certs/ca-bundle.crt \
    --default-character-set=utf8mb4

echo "Banco importado com sucesso."
