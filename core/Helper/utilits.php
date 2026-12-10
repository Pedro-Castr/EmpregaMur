<?php

    if (! function_exists('validateDate')) {
        /**
         * baseUrl
         *
         * @return string
         */
        function baseUrl()
        {
            return $_ENV['BASEURL'];
        }
    }
    
    if (! function_exists('e')) {
        /**
         * e - Escapa um texto antes de exibir no HTML
         *
         * @param mixed $valor
         * @return string
         */
        function e($valor)
        {
            return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
        }
    }

    if (! function_exists('lerImagemEnviada')) {
        /**
         * lerImagemEnviada
         *
         * @param string $campo
         * @return string|false|null conteúdo da imagem, false se for inválida, null se nada foi enviado
         */
        function lerImagemEnviada($campo)
        {
            $arquivo = $_FILES[$campo] ?? null;

            if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
                return null;
            }

            if ($arquivo['error'] !== UPLOAD_ERR_OK || $arquivo['size'] > 2 * 1024 * 1024) {
                return false;
            }

            // Confere o conteúdo do arquivo, não o tipo informado pelo navegador
            $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);

            if (!in_array($tipo, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
                return false;
            }

            return file_get_contents($arquivo['tmp_name']);
        }
    }

    if (! function_exists('validateDate')) {
        /**
         * validateDate
         *
         * @param mixed $date 
         * @param string $format 
         * @return bool
         */
        function validateDate($date, $format = 'Y-m-d H:i:s')
        {
            $d = DateTime::createFromFormat($format, $date);
            return $d && $d->format($format) == $date;
        }
    }