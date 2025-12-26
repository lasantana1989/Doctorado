<?php

namespace App\Models;

use CodeIgniter\Model;

class TutorModel extends Model
{
    protected $table      = 'tutor';
    protected $primaryKey = 'id_tutor';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_apellidos', 'ci', 'direccion','telefono','correo', 'orcid',
                                'provincia','municipio','centro_trabajo','cargo','grado_cientifico',
                                'categoria','delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre_apellidos'=>'required|alpha_numeric_space',
        'ci'=>'required|numeric',
        'direccion'=>'required',
        'telefono'=>'required|numeric',
        'correo'=>'required',
        'orcid'=>'required',
        'provincia'=>'required',
        'municipio'=>'required',
        'centro_trabajo'=>'required',
        'cargo'=>'required',
        'grado_cientifico'=>'required',
        'categoria'=>'required'
    ];
    protected $validationMessages = [
        'nombre_apellidos'=>[
            'required'=>'Es obligatorio el titulo',
            'alpha_numeric_space'=>'El nombre solo puede contener carácteres alfanumericos'                                               
        ],
        'ci'=>[
            'required'=>'La categoría es obligatoria',
            'numeric'=>'El ci solo puede contener carácteres numericos'           
        ],
        'direccion'=>[
            'required'=>'Es obligatoria la dirección'           
        ],
        'telefono'=>[
            'required'=>'Es obligatorio el telefono',
            'numeric'=>'El telefono solo puede contener carácteres numericos'          
        ],
        'correo'=>[
            'required'=>'Es obligatorio el correo'           
        ],
        'orcid'=>[
            'required'=>'Es obligatorio el código ORCID'                     
        ],  
        'provincia'=>[
            'required'=>'Es obligatoria la provincia'           
        ],
        'municipio'=>[
            'required'=>'Es obligatorio el municipio'           
        ],  
        'centro_trabajo'=>[
            'required'=>'Es obligatorio el centro de trabajo'           
        ],
        'cargo'=>[
            'required'=>'Es obligatorio el cargo que ocupa'           
        ],
        'grado_cientifico'=>[
            'required'=>'Es obligatorio el grado científico'           
        ],
        'categoria'=>[
            'required'=>'Es obligatorio la categoría docente'           
        ],    
    ];
    protected $skipValidation     = false;

    
}