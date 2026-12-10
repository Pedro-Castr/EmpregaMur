<?php

namespace Core\Library;

class Ambiente
{
    // Chaves que podem vir das variáveis de ambiente do servidor
    private const CHAVES = [
        'BASEURL',
        'DB_CONNECTION',
        'DB_HOST',
        'DB_PORT',
        'DB_DATABASE',
        'DB_USER',
        'DB_PASSWORD',
        'DB_SSL_CA',
    ];

    /**
     * load - Carrega o arquivo .env (se existir) e depois as variáveis de ambiente, que têm prioridade
     *
     * @return void
     */
    public function load()
    {
        $arquivo = PATHAPP . '.env';

        if (file_exists($arquivo)) {
            $confAmbiente = parse_ini_file($arquivo, true);

            foreach ($confAmbiente as $key => $value) {
                if (!is_array($value)) {
                    $_ENV[$key] = $value;
                }
            }

            // Pegar as configurações do ambiente
            if (isset($_ENV['ENVIRONMENT'], $confAmbiente[$_ENV['ENVIRONMENT']])) {
                foreach ($confAmbiente[$_ENV['ENVIRONMENT']] as $key => $value) {
                    $_ENV[$key] = $value;
                }
            }
        }

        foreach (self::CHAVES as $key) {
            $value = getenv($key);

            if ($value !== false) {
                $_ENV[$key] = $value;
            }
        }

        $_ENV['DB_CONNECTION'] ??= 'mysql';

        // O Render informa o endereço público do site nesta variável
        if (empty($_ENV['BASEURL']) && getenv('RENDER_EXTERNAL_URL')) {
            $_ENV['BASEURL'] = rtrim(getenv('RENDER_EXTERNAL_URL'), '/') . '/';
        }
    }
}
