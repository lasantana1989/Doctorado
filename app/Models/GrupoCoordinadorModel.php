<?php

namespace App\Models;

use CodeIgniter\Model;

class GrupoCoordinadorModel extends Model
{
    protected $table      = 'grupo_coordinador';
    protected $primaryKey = 'id';

    //protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['id_grupo', 'id_coordinador', 'delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'id_grupo'=>'required',
        'id_coordinador'=>'required'
    ];
    protected $validationMessages = [
        'id_grupo'=>[
            'required'=>'Es obligatorio el id_grupo'            
        ],
        'id_coordinador'=>[
            'required'=>'Es obligatorio el id_coordinador'            
        ],
        
    ];
    protected $skipValidation     = false;

    
}