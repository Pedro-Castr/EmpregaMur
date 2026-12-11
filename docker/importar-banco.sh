#!/usr/bin/env bash
# Importa arquivos SQL no TiDB Cloud.
# Uso: bash docker/importar-banco.sh                      (cria o banco do zero, com os dados de demonstração)
#      bash docker/importar-banco.sh app/Config/x.sql     (roda só os arquivos informados)
set -euo pipefail
cd "$(dirname "$0")/.."

if [ $# -eq 0 ]; then
  set -- app/Config/{empregamur,inserts,demo,demo_extra,demo_fotos}.sql
fi

read -rp "Host do TiDB: " HOST
read -rp "Usuário: " USUARIO
read -rsp "Senha: " MYSQL_PWD
echo
export MYSQL_PWD

cat "$@" |
  docker run -i --rm -e MYSQL_PWD mysql:8.0 mysql \
    -h "$HOST" -P 4000 -u "$USUARIO" \
    --ssl-mode=VERIFY_IDENTITY --ssl-ca=/etc/pki/tls/certs/ca-bundle.crt \
    --default-character-set=utf8mb4

echo "Banco importado com sucesso."
