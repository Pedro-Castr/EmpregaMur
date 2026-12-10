<?php

namespace App\Model;

use Core\Library\ModelMain;

class CurriculoModel extends ModelMain
{
    protected $table = "curriculum";
    protected $primaryKey = "curriculum_id";
    protected $campos = [
        "curriculum_id",
        "pessoa_fisica_id",
        "logradouro",
        "numero",
        "complemento",
        "bairro",
        "cep",
        "cidade_id",
        "celular",
        "dataNascimento",
        "sexo",
        "foto",
        "email",
        "apresentacaoPessoal",
    ];

    public $validationRules = [
        "logradouro" => [
            "label" => 'Logradouro',
            "rules" => 'required|min:3|max:60'
        ],
        "numero" => [
            "label" => 'Número',
            "rules" => 'max:10'
        ],
        "complemento" => [
            "label" => 'Complemento',
            "rules" => 'max:20'
        ],
        "bairro" => [
            "label" => 'Bairro',
            "rules" => 'required|min:3|max:50'
        ],
        "cep" => [
            "label" => 'CEP',
            "rules" => 'required|int|cep'
        ],
        "celular" => [
            "label" => 'Celular',
            "rules" => 'required|int|telefone'
        ],
        "dataNascimento" => [
            "label" => 'Nascimento',
            "rules" => 'required|date'
        ],
        "email" => [
            "label" => 'Email',
            "rules" => 'required|min:10|max:50'
        ],
        "cidade_id" => [
            "label" => 'Cidade',
            "rules" => 'required'
        ]
    ];

    /**
     * insert - Usa a foto do currículo como foto de perfil do usuário
     */
    public function insert($dados)
    {
        $resultado = parent::insert($dados);

        if ($resultado) {
            $this->atualizaFotoPerfil($dados['pessoa_fisica_id'], $dados['foto'] ?? null);
        }

        return $resultado;
    }

    /**
     * update - Atualiza a foto de perfil quando uma nova foto é enviada
     */
    public function update($dados)
    {
        $resultado = parent::update($dados);

        if ($resultado && !empty($dados['foto'])) {
            $this->atualizaFotoPerfil($dados['pessoa_fisica_id'], $dados['foto']);
        }

        return $resultado;
    }

    private function atualizaFotoPerfil($pessoaFisicaId, $foto)
    {
        $this->db->dbUpdate("UPDATE usuario SET foto_perfil = ? WHERE pessoa_fisica_id = ?", [$foto, $pessoaFisicaId]);
    }

    /**
     * lista
     *
     * @param string $orderby
     * @return array
     */
    public function listaCidade()
    {
        return $this->db->select("curriculum.*, cidade.cidade, cidade.uf")->join("cidade", "cidade.cidade_id = curriculum.cidade_id")->orderBy("cidade.cidade")->findAll();
    }

    public function getByPessoaFisicaId($pessoaFisicaId)
    {
        return $this->db->where('pessoa_fisica_id', $pessoaFisicaId)->first();
    }
}
