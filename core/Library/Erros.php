<?php

namespace Core\Library;

class Erros
{
    /**
     * controllerNotFound
     *
     * @return void
     */
    public static function controllerNotFound()
    {
        http_response_code(404);
        echo "Página não localizada.";
    }

    /**
     * methodNotFound
     *
     * @return void
     */
    public static function methodNotFound()
    {
        http_response_code(404);
        echo "Página não localizada.";
    }
}