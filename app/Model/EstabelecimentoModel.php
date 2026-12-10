<?php

namespace App\Model;

use Core\Library\ModelMain;

class EstabelecimentoModel extends ModelMain
{
    protected $table = "estabelecimento";
    protected $primaryKey = "estabelecimento_id";
    protected $campos = [
        "estabelecimento_id",
        "nome",
        "endereco",
        "latitude",
        "longitude",
        "email",
        "foto",
    ];

    public $validationRules = [
        "nome" => [
            "label" => 'Nome',
            "rules" => 'required|min:3|max:50'
        ],
        "endereco" => [
            "label" => 'Endereço',
            "rules" => 'required|min:10|max:200'
        ],
        "latitude" => [
            "label" => "Latitude",
            "rules" => "required|float"
        ],
        "longitude" => [
            "label" => "Longitude",
            "rules" => "required|float"
        ],
        "email" => [
            "label" => 'Email',
            "rules" => 'required|email|max:50'
        ]
    ];

    /**
     * update - Mantém nome e foto do usuário iguais aos do estabelecimento
     */
    public function update($dados)
    {
        $resultado = parent::update($dados);

        if ($resultado) {
            $this->db->dbUpdate(
                "UPDATE usuario u
                   JOIN estabelecimento e ON e.estabelecimento_id = u.estabelecimento_id
                    SET u.nome = e.nome, u.foto_perfil = e.foto
                  WHERE e.estabelecimento_id = ?",
                [$dados['estabelecimento_id']]
            );
        }

        return $resultado;
    }

    public function getByEstabelecimentoId($estabelecimentoId)
    {
        return $this->db->where('estabelecimento_id', $estabelecimentoId)->first();
    }
}
