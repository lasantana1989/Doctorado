<?php

namespace App\Models;

use CodeIgniter\Model;

class SeguridadRolModel extends Model
{
    protected $table      = 'rol';
    protected $primaryKey = 'id_rol';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre', 'nivel_gestion', 'delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre'=>'required|alpha_numeric|min_length[3]|is_unique[rol.nombre]',
        'nivel_gestion'=>'required|alpha_numeric'
    ];
    protected $validationMessages = [
        'nombre'=>[
            'required'=>'Es obligatorio el nombre',
            'alpha_numeric'=>'El nombre solo puede contener caracteres alfanumericos',
            'min_length'=>'El nombre del rol debe tener mas de 3 caracteres',
            'is_unique' => 'El nombre del rol ya existe'
        ],
        'nivel_gestion'=>[
            'required'=>'Es obligatorio el nivel de gestion del rol',
            'alpha_numeric'=>'El nombre solo puede contener caracteres alfanumericos'
        ]
    ];
    protected $skipValidation     = false;

    
}
