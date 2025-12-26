<?php

namespace App\Models;

use CodeIgniter\Model;

class TutorDoctorandoModel extends Model
{
    protected $table      = 'tutor_doctorando';
    protected $primaryKey = 'id';

    //protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['id_doctorando', 'id_tutor', 'delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'id_doctorando'=>'required',
        'id_tutor'=>'required'
    ];
    protected $validationMessages = [
        'id_doctorando'=>[
            'required'=>'Es obligatorio el id_grupo'            
        ],
        'id_tutor'=>[
            'required'=>'Es obligatorio el id_coordinador'            
        ],
        
    ];
    protected $skipValidation     = false;

    
}