<?php

namespace Core\Library;

use Core\Library\Request;

class ControllerMain
{
    protected $controller;
    protected $method;
    protected $action;
    protected $request;
    public $model;

    use RequestTrait;

    /**
     * construct
     */
    public function __construct()
    {
        $this->auxiliarConstruct();
    }

    /**
     * auxiliarconstruct
     *
     * @return void
     */
    public function auxiliarconstruct()
    {
        $aParametros        = Self::getRotaParametros();
        $this->controller   = $aParametros['controller'];
        $this->method       = $aParametros['method'];
        $this->action       = $aParametros['action'];
        $this->model        = $this->loadModel($this->controller);
        $this->request      = new Request();

        // carregar helper padrão
        $this->loadHelper(["formulario", "utilits"]);
    }

    /**
     * validaNivelAcesso
     *
     * @param int $nivelMinino
     * @return void
     */
    public function validaNivelAcesso(int $nivelMinino = 20)
    {
        if (!((int)Session::get("userNivel") <= $nivelMinino)) {
            return Redirect::page("sistema", ["msgError" => "Você não possui permissão neste programa"]);
        }
    }

    /**
     * exigeLogin - Interrompe a requisição se não houver usuário logado (do tipo informado)
     *
     * @param string|null $tipo PF ou PJ
     * @return void
     */
    protected function exigeLogin($tipo = null)
    {
        if (!Session::get("userId")) {
            Redirect::page("login", ["toast" => ["tipo" => "error", "mensagem" => "Faça login para continuar"]]);
            exit;
        }

        if ($tipo !== null && Session::get("userTipo") !== $tipo) {
            $this->negaAcesso();
        }
    }

    /**
     * exigeDono - Interrompe a requisição se o registro não pertencer ao usuário logado
     *
     * @param array $registro
     * @param string $campo
     * @param mixed $idDono
     * @return void
     */
    protected function exigeDono($registro, $campo, $idDono)
    {
        if (empty($registro) || empty($idDono) || (string)($registro[$campo] ?? '') !== (string)$idDono) {
            $this->negaAcesso();
        }
    }

    /**
     * exigeCurriculo - Exige um candidato logado com currículo e retorna o currículo
     *
     * @return array
     */
    protected function exigeCurriculo()
    {
        $this->exigeLogin("PF");

        $curriculo = (new \App\Model\CurriculoModel())->getByPessoaFisicaId(Session::get("pessoa_fisica_id"));

        if (empty($curriculo)) {
            Redirect::page("perfil", ["toast" => ["tipo" => "error", "mensagem" => "Cadastre seu currículo primeiro"]]);
            exit;
        }

        return $curriculo;
    }

    /**
     * negaAcesso
     *
     * @return never
     */
    protected function negaAcesso()
    {
        Redirect::page("home", ["toast" => ["tipo" => "error", "mensagem" => "Você não tem permissão para isso"]]);
        exit;
    }

    /**
     * loadModel
     *
     * @param string $nomeModel
     * @return void|object
     */
    public function loadModel($nomeModel)
    {
        $pathModel = "App\Model\\" . $nomeModel . "Model";

        if (class_exists($pathModel)) {
            return new $pathModel();
        }
    }

    /**
     * loadHelper
     *
     * @param string|array $nomeHelper
     * @return void
     */
    public function loadHelper($nomeHelper)
    {
        if (gettype($nomeHelper) == "string") {
            $nomeHelper = [$nomeHelper];
        }

        foreach ($nomeHelper as $value) {
            $pathHelperAtom = PATHAPP . "core" . DIRECTORY_SEPARATOR . "Helper" . DIRECTORY_SEPARATOR . "{$value}.php";

            if (file_exists($pathHelperAtom)) {
                require_once $pathHelperAtom;
            } else {
                $pathHelperUser = PATHAPP . "app" . DIRECTORY_SEPARATOR . "Helper" . DIRECTORY_SEPARATOR . "{$value}.php";

                if (file_exists($pathHelperUser)) {
                    require_once $pathHelperUser;
                }
            }
        }
    }

    /**
     * loadView
     *
     * @param string $nome
     * @param array $dados
     * @param bool $exibeCabRodape
     * @return void
     */
    public function loadView($nome, $dados = [], $exibeCabRodape = true)
    {
        $aDados = $dados;
        $pathView = PATHAPP . "app" . DIRECTORY_SEPARATOR . "View" . DIRECTORY_SEPARATOR;

        // carrega cabeçalho
        if ($exibeCabRodape) {
            require_once $pathView . "comuns" . DIRECTORY_SEPARATOR . "cabecalho.php";
        }

        // erros na validação do formulário
        if (Session::get("inputs") != false) {
            $dados['data'] = Session::getDestroy("inputs");
        }

        // Será utilizado para recuperar valores e preencher o formulário
        if (isset($dados['data'])) {
            $_POST = $dados['data'];
        } else {
            if (count($dados) > 0) {
                $_POST = $dados;
            }
        }

        // Será utilizado futuramente para recuperar valores quando idenficado
        if (Session::get("errors") != false) {
            $_POST['formErrors'] = Session::getDestroy('errors');
        }

        // carrega a página
        if (file_exists($pathView . $nome . ".php")) {
            require_once $pathView . $nome . ".php";
        } else {
            require_once $pathView . "comuns" . DIRECTORY_SEPARATOR . "erros.php";
        }

        // carrega rodapé
        if ($exibeCabRodape) {
            require_once $pathView . "comuns" . DIRECTORY_SEPARATOR . "rodape.php";
        }
    }
}
