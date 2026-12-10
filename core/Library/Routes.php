<?php

namespace Core\Library;

class Routes
{
    use RequestTrait;

    /**
     * metodoAcessivel - Só permite chamar pela URL os métodos públicos do próprio controller
     *
     * @param string $controller
     * @param string $metodo
     * @return bool
     */
    private static function metodoAcessivel($controller, $metodo)
    {
        if (!method_exists($controller, $metodo) || str_starts_with($metodo, '__')) {
            return false;
        }

        $reflexao = new \ReflectionMethod($controller, $metodo);

        return $reflexao->isPublic()
            && !$reflexao->isStatic()
            && strcasecmp($reflexao->getDeclaringClass()->getName(), $controller) === 0;
    }

    /**
     * rota
     *
     * @return void
     */
    public static function rota()
    {
        $pathContr      = "App\Controller\\";
        $aParametros    = Self::getRotaParametros();
        $controller     = $pathContr . $aParametros['controller'];

        if (!class_exists($controller)) {
            Erros::controllerNotFound();
        } else {
            if (!self::metodoAcessivel($controller, $aParametros['method'])) {
                Erros::methodNotFound();
            } else {
                $instance = new $controller();
                call_user_func_array([$instance, $aParametros['method']], array_merge([$aParametros['action'], $aParametros["id"]], $aParametros['outrosPar']));
                return;
            }
        }
    }
}