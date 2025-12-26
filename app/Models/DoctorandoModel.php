<?php

namespace App\Models;

use CodeIgniter\Model;

class DoctorandoModel extends Model
{
    protected $table      = 'doctorando';
    protected $primaryKey = 'id_doctorando';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_apellidos', 'ci', 'direccion','telefono','correo','orcid',
                                'provincia','municipio','centro_trabajo','edad','cargo','grado_cientifico',
                                'categoria','tema_investigacion','resumen','id_institucion','id_grupo','id_prematricula','delete'];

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
        'edad'=>'required',
        'cargo'=>'required',
        'grado_cientifico'=>'required',
        'categoria'=>'required',
        'tema_investigacion'=>'required',
        'resumen'=>'required',
        'id_institucion'=>'required',
        'id_grupo'=>'required',
        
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
        'edad'=>[
            'required'=>'Es obligatorio la edad'           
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
        'tema_investigacion'=>[
            'required'=>'Es obligatorio el tema de investigación'           
        ], 
        'resumen'=>[
            'required'=>'Es obligatorio el resumen bibliográfico'           
        ], 
        'id_institucion'=>[
            'required'=>'Es obligatorio seleccionar la institución formadora'           
        ], 
        'id_grupo'=>[
            'required'=>'Es obligatorio seleccionar el grupo'           
        ],
        
    ];
    protected $skipValidation     = false;

    
}