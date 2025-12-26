<?php

namespace App\Models;

use CodeIgniter\Model;

class CoordinadorModel extends Model
{
    protected $table      = 'coordinador';
    protected $primaryKey = 'id_coordinador';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_apellidos', 'ci', 'direccion','telefono','correo', 'orcid',
                                'provincia','municipio','centro_trabajo','cargo','grado_cientifico',
                                'categoria','id_institucion','delete'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre_apellidos'=>'required|alpha_numeric_space',
        'ci'=>'required|numeric',
        'direccion'=>'required',
        'telefono'=>'required|numeric',
        'correo'=>'required|valid_email|is_unique[coordinador.correo]',
        'orcid'=>'required',
        'provincia'=>'required',
        'municipio'=>'required',
        'centro_trabajo'=>'required',
        'cargo'=>'required',
        'grado_cientifico'=>'required',
        'categoria'=>'required',
        'id_institucion'=>'required'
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
            'required'=>'Es obligatorio el correo',
            'valid_email'=>'El email no es valido',
            'is_unique' => 'El email ya está en uso por otro usuario'           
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
        'id_institucion'=>[
            'required'=>'Es obligatorio seleccionar la institución formadora'           
        ],   
    ];
    protected $skipValidation     = false;

    
}