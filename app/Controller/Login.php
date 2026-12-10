<?php

namespace App\Controller;

use App\Model\UsuarioModel;
use Core\Library\ControllerMain;
use Core\Library\Redirect;
use Core\Library\Session;

class Login extends ControllerMain
{
    /**
     * construct
     */
    public function __construct()
    {
        $this->auxiliarConstruct();
        $this->model = new UsuarioModel();
        $this->loadHelper("formHelper");
    }

    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        return $this->loadView("login/login", []);
    }

    /**
     * signIn
     *
     * @return void
     */
    public function signIn()
    {
        $post   = $this->request->getPost();
        $aUser  = $this->model->getUserEmail($post['email']);

        if (count($aUser) > 0) {

            // validar a senha
            if (!password_verify(trim($post["senha"]), trim($aUser['senha'] ?? ''))) {
                return Redirect::page("login", [
                    "toast" => ["mensagem" => "Login ou senha inválido", "tipo" => "error"],
                    'inputs' => ["email" => $post['email']]
                ]);
            }

            session_regenerate_id(true);

            //  Criar flag's de usuário logado no sistema
            Session::set("userId", $aUser['usuario_id']);
            Session::set("userNome", $aUser['nome']);
            Session::set("userEmail", $aUser['login']);
            Session::set("userTipo", $aUser['tipo']);
            if ($aUser['tipo'] == "PJ") {
                Session::set("estabelecimento_id", $aUser['estabelecimento_id']);
            } else {
                Session::set("pessoa_fisica_id", $aUser['pessoa_fisica_id']);
            }


            // Direcionar o usuário para página home
            return Redirect::page("home", [
                "toast" => ["tipo" => "success", "mensagem" => "Usuário logado com sucesso"]
            ]);
        } else {
            return Redirect::page("login", [
                "toast" => ["mensagem" => "Login ou senha inválido", "tipo" => "error"],
                'inputs' => ["email" => $post['email']]
            ]);
        }
    }

    /**
     * signOut
     *
     * @return void
     */
    public function signOut()
    {
        Session::destroy('userId');
        Session::destroy('userNome');
        Session::destroy('userEmail');
        Session::destroy('userTipo');
        Session::destroy('estabelecimento_id');
        Session::destroy('pessoa_fisica_id');

        return Redirect::Page("home");
    }
}
