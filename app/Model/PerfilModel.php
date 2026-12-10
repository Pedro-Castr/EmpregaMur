<?php

namespace App\Model;

use Core\Library\ModelMain;

class PerfilModel extends ModelMain
{
    protected $table = "usuario";
    protected $primaryKey = "usuario_id";
    protected $campos = [
        "usuario_id",
        "nome",
        "senha",
    ];

    public $validationRules = [
        "nome"  => [
            "label" => 'Nome',
            "rules" => 'required|min:3|max:150'
        ]
    ];

    /**
     * update - Mantém o nome em pessoa_fisica igual ao do usuário
     */
    public function update($dados)
    {
        $resultado = parent::update($dados);

        if ($resultado && isset($dados['nome'])) {
            $this->db->dbUpdate(
                "UPDATE pessoa_fisica SET nome = ?
                  WHERE pessoa_fisica_id = (SELECT pessoa_fisica_id FROM usuario WHERE usuario_id = ?)",
                [$dados['nome'], $dados['usuario_id']]
            );
        }

        return $resultado;
    }

    public function getByUserId($userId)
    {
        return $this->db->where('usuario_id', $userId)->first();
    }

    public function getEmailByUsuarioId($usuarioId)
    {
        return $this->db->where('usuario_id', $usuarioId)->first();
    }
}
