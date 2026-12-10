<?php

namespace App\Controller;

use App\Model\CidadeModel;
use App\Model\EscolaridadeModel;
use App\Model\NivelEscolaridadeModel;
use App\Model\ExperienciasModel;
use App\Model\CargoModel;
use App\Model\QualificacaoModel;
use App\Model\PessoaFisicaModel;
use Core\Library\ControllerMain;
use App\Model\CandidaturaModel;
use Core\Library\Redirect;
use Core\Library\Session;
use Core\Library\Validator;

class Curriculo extends ControllerMain
{
    protected $files;

    public function __construct()
    {
        $this->auxiliarconstruct();
        $this->loadHelper('formHelper');
    }

    public function form($action, $id)
    {
        $this->exigeLogin("PF");

        if ($action == "update") {
            $this->exigeDono($this->model->getById($id), 'pessoa_fisica_id', Session::get("pessoa_fisica_id"));
        }

        $CidadeModel = new CidadeModel();

        $dados = [
            'data' => $this->model->getById($id),
            'aCidades' => $CidadeModel->lista("cidade")
        ];

        return $this->loadView("sistema/formCurriculo", $dados);
    }

    public function view($id)
    {
        // Currículo
        $curriculo = $this->model->getById($id);

        // Visível para o próprio candidato e para empresas em que ele se candidatou
        $this->exigeLogin();

        if (Session::get("userTipo") == "PJ") {
            if (empty($curriculo) || !(new CandidaturaModel())->candidatouNaEmpresa($id, Session::get("estabelecimento_id"))) {
                $this->negaAcesso();
            }
        } else {
            $this->exigeDono($curriculo, 'pessoa_fisica_id', Session::get("pessoa_fisica_id"));
        }

        // Cidade
        $CidadeModel = new CidadeModel();
        $cidade = $CidadeModel->getById($curriculo['cidade_id']);

        $PessoaFisicaModel = new PessoaFisicaModel();
        $pessoa = $PessoaFisicaModel->getById($curriculo['pessoa_fisica_id']);

        $dadosUsuario = [
            'nome'  => $pessoa['nome'] ?? 'Não informado',
        ];

        // Escolaridades
        $nivelEscolaridadeModel = new NivelEscolaridadeModel();
        $escolaridadeModel = new EscolaridadeModel();

        $listaEscolaridades = [];
        $escolaridades = $escolaridadeModel->getByCurriculumId($curriculo['curriculum_id']);
        foreach ($escolaridades as $escolaridade) {
            $detalheEscolaridade = $nivelEscolaridadeModel->getById($escolaridade['escolaridade_id']);
            $escolaridade['nome_escolaridade'] = $detalheEscolaridade['descricao'] ?? 'Não informado';
            $listaEscolaridades[] = $escolaridade;
        }

        // Experiências
        $experienciaModel = new ExperienciasModel();
        $cargoModel = new CargoModel();

        $listaExperiencias = [];
        $experiencias = $experienciaModel->getByCurriculumId($curriculo['curriculum_id']);
        foreach ($experiencias as $experiencia) {
            $cargo = $cargoModel->getById($experiencia['cargo_id']);
            $experiencia['nome_cargo'] = $cargo['descricao'] ?? 'Não informado';
            $listaExperiencias[] = $experiencia;
        }

        // Qualificações
        $QualificacoesModel = new QualificacaoModel();
        $listaQualificacoes = $QualificacoesModel->getByCurriculumId($curriculo['curriculum_id']);

        $dados = [
            'curriculo' => $curriculo,
            'cidade' => $cidade,
            'perfil' => $dadosUsuario,
            'escolaridades' => $listaEscolaridades,
            'experiencias' => $listaExperiencias,
            'qualificacoes' => $listaQualificacoes
        ];

        return $this->loadView("sistema/viewCurriculo", $dados);
    }

    /**
     * insert
     *
     * @return void
     */
    public function insert()
    {
        $this->exigeLogin("PF");

        $post = $this->request->getPost();
        $post['pessoa_fisica_id'] = Session::get("pessoa_fisica_id");
        unset($post['curriculum_id'], $post['foto']);

        if (Validator::make($post, $this->model->validationRules)) {
            return Redirect::page($this->controller . "/form/insert/0");
        }

        $foto = lerImagemEnviada('foto');

        if ($foto === false) {
            return Redirect::page($this->controller . "/form/insert/0", [
                "toast" => ["tipo" => "error", "mensagem" => "Envie uma imagem JPG, PNG, GIF ou WEBP de até 2 MB"]
            ]);
        }

        $post['foto'] = $foto;

        if ($this->model->insert($post)) {
            return Redirect::page("perfil", [
                "toast" => ["tipo" => "success", "mensagem" => "Currículo cadastrado com sucesso"]
            ]);
        } else {
            return Redirect::page($this->controller . "/form/insert/0");
        }
    }

    /**
     * update
     *
     * @return void
     */
    public function update()
    {
        $this->exigeLogin("PF");

        $post = $this->request->getPost();
        $this->exigeDono($this->model->getById($post['curriculum_id'] ?? 0), 'pessoa_fisica_id', Session::get("pessoa_fisica_id"));
        $post['pessoa_fisica_id'] = Session::get("pessoa_fisica_id");
        unset($post['foto']);

        $foto = lerImagemEnviada('foto');

        if ($foto === false) {
            return Redirect::page($this->controller . "/form/update/" . $post['curriculum_id'], [
                "toast" => ["tipo" => "error", "mensagem" => "Envie uma imagem JPG, PNG, GIF ou WEBP de até 2 MB"]
            ]);
        }

        // Só altera a foto se uma nova foi enviada
        if ($foto !== null) {
            $post['foto'] = $foto;
        }

        if ($this->model->update($post)) {
            return Redirect::page("perfil", [
                "toast" => ["tipo" => "success", "mensagem" => "Currículo alterado com sucesso"]
            ]);
        } else {
            return Redirect::page($this->controller . "/form/update/" . $post['curriculum_id']);
        }
    }

    /**
     * delete
     *
     * @return void
     */
    public function delete()
    {
        $this->exigeLogin("PF");

        $post = $this->request->getPost();
        $this->exigeDono($this->model->getById($post['curriculum_id'] ?? 0), 'pessoa_fisica_id', Session::get("pessoa_fisica_id"));

        if ($this->model->delete($post)) {
            return Redirect::page("perfil", [
                "toast" => ["tipo" => "success", "mensagem" => "Currículo excluído com sucesso"]
            ]);
        } else {
            return Redirect::page($this->controller);
        }
    }
}
