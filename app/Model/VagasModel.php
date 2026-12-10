<?php

namespace App\Model;

use Core\Library\ModelMain;

class VagasModel extends ModelMain
{
    protected $table = "vaga";
    protected $primaryKey = "vaga_id";
    protected $campos = [
        "vaga_id",
        "cargo_id",
        "descricao",
        "sobreaVaga",
        "modalidade",
        "vinculo",
        "dtInicio",
        "dtFim",
        "estabelecimento_id",
        "statusVaga",
    ];

    public $validationRules = [
        "dtFim"  => [
            "label" => 'Data Final',
            "rules" => 'required|date'
        ],
        "dtInicio"  => [
            "label" => 'Data de Início',
            "rules" => 'required|date'
        ],
        "modalidade"  => [
            "label" => 'Modalidade',
            "rules" => 'required'
        ],
        "vinculo"  => [
            "label" => 'Vínculo',
            "rules" => 'required'
        ],
        "sobreaVaga"  => [
            "label" => 'Sobre a vaga',
            "rules" => 'required'
        ],
        "cargo_id"  => [
            "label" => 'Cargo',
            "rules" => 'required'
        ]
    ];

    /**
     * atualizaStatus - Ajusta o status conforme as datas (1 - Pendente, 2 - Ativa, 3 - Fechada)
     *
     * @return void
     */
    public function atualizaStatus()
    {
        $hoje = date('Y-m-d');

        $this->db->dbUpdate(
            "UPDATE vaga SET statusVaga = CASE WHEN dtInicio > ? THEN 1 WHEN dtFim < ? THEN 3 ELSE 2 END",
            [$hoje, $hoje]
        );
    }

    public function getByEstabelecimentoId($estabelecimentoId)
    {
        $this->atualizaStatus();

        return $this->db->where('estabelecimento_id', $estabelecimentoId)->findAll();
    }

    public function getVagaById($vagaId)
    {
        $this->atualizaStatus();

        return $this->db->where('vaga_id', $vagaId)->prepareSelect();
    }

    public function listaVagasFiltradas($pesquisa = null, $filtros = [])
    {
        $this->atualizaStatus();

        $query = $this->db->where('statusVaga', 2);

        if (!empty($pesquisa)) {
            $query->whereLike('descricao', $pesquisa);
        }

        if (!empty($filtros['vinculo'])) {
            $query->whereIn('vinculo', $filtros['vinculo']);
        }

        if (!empty($filtros['modalidade'])) {
            $query->whereIn('modalidade', $filtros['modalidade']);
        }

        return $query->orderBy('dtInicio', 'ASC')->prepareSelect();
    }
}
