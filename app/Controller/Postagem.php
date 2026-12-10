<?php

namespace App\Controller;

use Core\Library\ControllerMain;
use Core\Library\Redirect;
use Core\Library\Session;

class Postagem extends ControllerMain
{
    protected $files;

    public function __construct()
    {
        $this->auxiliarconstruct();
        $this->loadHelper('formHelper');
    }

    public function form($action, $id)
    {
        $this->exigeLogin();

        if ($action == "update") {
            $this->exigeDono($this->model->getById($id), 'usuario_id', Session::get("userId"));
        }

        $dados = $this->model->getById($id);

        return $this->loadView("sistema/formPostagem", $dados);
    }

    /**
     * insert
     *
     * @return void
     */
    public function insert()
    {
        $this->exigeLogin();

        $post = $this->request->getPost();
        $post['usuario_id'] = Session::get("userId");
        unset($post['postagem_id']);

        $imagem = lerImagemEnviada('imagem');

        if ($imagem === false) {
            return Redirect::page($this->controller . "/form/insert/0", [
                "toast" => ["tipo" => "error", "mensagem" => "Envie uma imagem JPG, PNG, GIF ou WEBP de até 2 MB"]
            ]);
        }

        $post['imagem'] = $imagem;

        if ($this->model->insert($post)) {
            return Redirect::page("Home", [
                "toast" => ["tipo" => "success", "mensagem" => "Postagem feita com sucesso"]
            ]);
        } else {
            unset($post['imagem']);
            Session::set('inputs', $post);
            return Redirect::page($this->controller . "/form/insert/0", [
                "toast" => ["tipo" => "error", "mensagem" => "Erro ao criar postagem"]
            ]);
        }
    }

    /**
     * update
     *
     * @return void
     */
    public function update()
    {
        $this->exigeLogin();

        $post = $this->request->getPost();
        $this->exigeDono($this->model->getById($post['postagem_id'] ?? 0), 'usuario_id', Session::get("userId"));
        $post['usuario_id'] = Session::get("userId");
        unset($post['imagem']);

        $imagem = lerImagemEnviada('imagem');

        if ($imagem === false) {
            return Redirect::page($this->controller . "/form/update/" . $post['postagem_id'], [
                "toast" => ["tipo" => "error", "mensagem" => "Envie uma imagem JPG, PNG, GIF ou WEBP de até 2 MB"]
            ]);
        }

        // Só altera a imagem se uma nova foi enviada
        if ($imagem !== null) {
            $post['imagem'] = $imagem;
        }

        if ($this->model->update($post)) {
            return Redirect::page("Perfil", [
                "toast" => ["tipo" => "success", "mensagem" => "Postagem alterada com sucesso"]
            ]);
        } else {
            return Redirect::page($this->controller . "/form/update/" . $post['postagem_id']);
        }
    }

    /**
     * delete
     *
     * @return void
     */
    public function delete()
    {
        $this->exigeLogin();

        $post = $this->request->getPost();
        $this->exigeDono($this->model->getById($post['postagem_id'] ?? 0), 'usuario_id', Session::get("userId"));

        if ($this->model->delete($post)) {
            return Redirect::page("perfil", [
                "toast" => ["tipo" => "success", "mensagem" => "Postagem excluída com sucesso"]
            ]);
        } else {
            return Redirect::page($this->controller);
        }
    }
}
