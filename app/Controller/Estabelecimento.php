<?php

namespace App\Controller;

use Core\Library\ControllerMain;
use Core\Library\Redirect;
use Core\Library\Session;

class Estabelecimento extends ControllerMain
{
    protected $files;

    public function __construct()
    {
        $this->auxiliarconstruct();
        $this->loadHelper('formHelper');
    }

    public function form($action, $id)
    {
        $this->exigeLogin("PJ");

        // Cada empresa só edita o próprio cadastro
        $id = Session::get("estabelecimento_id");

        $dados = [
            'data' => $this->model->getById($id),
        ];

        return $this->loadView("sistema/formEstabelecimento", $dados);
    }

    /**
     * update
     *
     * @return void
     */
    public function update()
    {
        $this->exigeLogin("PJ");

        $post = $this->request->getPost();
        $post['estabelecimento_id'] = Session::get("estabelecimento_id");
        unset($post['foto']);

        $foto = lerImagemEnviada('foto');

        if ($foto === false) {
            return Redirect::page($this->controller . "/form/update/" . $post['estabelecimento_id'], [
                "toast" => ["tipo" => "error", "mensagem" => "Envie uma imagem JPG, PNG, GIF ou WEBP de até 2 MB"]
            ]);
        }

        // Só altera a foto se uma nova foi enviada
        if ($foto !== null) {
            $post['foto'] = $foto;
        }

        // Agora atualiza com o $post (com ou sem campo 'foto' novo)
        if ($this->model->update($post)) {
            return Redirect::page("perfil", [
                "toast" => ["tipo" => "success", "mensagem" => "Perfil alterado com sucesso"]
            ]);
        } else {
            return Redirect::page($this->controller . "/form/update/" . $post['estabelecimento_id']);
        }
    }
}
