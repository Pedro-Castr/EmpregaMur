<?php

namespace App\Model;

use Core\Library\ModelMain;

class CandidaturaModel extends ModelMain
{
    protected $table = "vaga_curriculum";

    public function getCandidatosComUsuario($vagaId)
    {
        return $this->db->table($this->table)
            ->select('vaga_curriculum.curriculum_id, usuario.usuario_id, usuario.nome, usuario.login, vaga_curriculum.dateCandidatura, curriculum.celular, curriculum.email, curriculum.foto')
            ->join('curriculum', 'curriculum.curriculum_id = vaga_curriculum.curriculum_id')
            ->join('usuario', 'usuario.pessoa_fisica_id = curriculum.pessoa_fisica_id')
            ->where('vaga_curriculum.vaga_id', $vagaId)
            ->findAll();
    }

    public function candidatouNaEmpresa($curriculumId, $estabelecimentoId)
    {
        return $this->db
            ->select('vaga_curriculum.vaga_id')
            ->join('vaga', 'vaga.vaga_id = vaga_curriculum.vaga_id')
            ->where('vaga_curriculum.curriculum_id', $curriculumId)
            ->where('vaga.estabelecimento_id', $estabelecimentoId)
            ->first() ? true : false;
    }

    public function jaCandidatado($curriculumId, $vagaId)
    {
        return $this->db
            ->where('curriculum_id', $curriculumId)
            ->where('vaga_id', $vagaId)
            ->first() ? true : false;
    }
}
