<?php

namespace App\Models;

use CodeIgniter\Model;

class GrupoModel extends Model
{
    protected $table      = 'grupo';
    protected $primaryKey = 'id_grupo';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_grupo', 'cant_doctorandos', 'id_institucion','delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre_grupo'=>'required|alpha_numeric_space',
        'cant_doctorandos'=>'required|numeric',
        //'email'=>'required|valid_email|is_unique[investigador.email]',
        'id_institucion'=>'required'
    ];
    protected $validationMessages = [
        'nombre_grupo'=>[
            'required'=>'Es obligatorio el nombre y apellidos',
            'alpha_numeric_space'=>'El nombre solo puede contener carácteres alfanumericos'                                  
        ],
        'cant_doctorandos'=>[
            'required'=>'Debe introducir la cantidad de doctorandos que tiene el grupo',
            'numeric'=>'Solo puede contener carácteres numericos'           
        ],
        /*'email'=>[
            'required'=>'Es obligatorio el email',
            'valid_email'=>'El email no es valido',
            'is_unique' => 'El email ya está en uso por otro investigador'           
        ],*/
        'id_institucion'=>[
            'required'=>'Es obligatorio la afiliación'          
        ],        
    ];
    protected $skipValidation     = false;

    
}