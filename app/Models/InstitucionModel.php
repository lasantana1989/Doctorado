<?php

namespace App\Models;

use CodeIgniter\Model;

class InstitucionModel extends Model
{
    protected $table      = 'institucion';
    protected $primaryKey = 'id_institucion';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre', 'presidente', 'delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre'=>'required',
        'presidente'=>'required',        
    ];
    protected $validationMessages = [
        'nombre'=>[
            'required'=>'Es obligatorio el nombre de la institución',
            //'alpha_numeric_space'=>'El nombre solo puede contener carácteres alfanumericos',                                               
        ],
        'presidente'=>[
            'required'=>'Debe introducir el nombre del presidente del programa',
            //'alpha_numeric_space'=>'Solo puede contener carácteres alfanumericos'           
        ],
               
    ];
    protected $skipValidation     = false;

    
}