<?php

namespace App\Models;

use CodeIgniter\Model;

class SeguridadUsuarioModel extends Model
{
    protected $table      = 'usuario';
    protected $primaryKey = 'id_usuario';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre', 'usuario', 'email','password', 'pais','institucion','delete', 'id_rol'];

    protected $useTimestamps = false;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    //protected $deletedField  = 'deleted_at';
    
    protected $validationRules    = [
        'nombre'=>'required|alpha_numeric_space|min_length[3]',
        'pais'=>'required|alpha_numeric_space',
        'institucion'=>'required|alpha_numeric_space',
        'usuario'=>'required|alpha_numeric|min_length[3]|is_unique[usuario.usuario]',
        'email'=>'required|valid_email|is_unique[usuario.email]',
        'password'=>'required|min_length[5]'
        
    ];
    protected $validationMessages = [
        'nombre'=>[
            'required'=>'Es obligatorio el nombre',
            'alpha_numeric_space'=>'El nombre solo puede contener caracteres alfanumericos',
            'min_length'=>'El nombre debe tener más de 3 carácteres'
        ],
        'pais'=>[
            'required'=>'Es obligatorio el país',
            'alpha_numeric_space'=>'El pais solo puede contener carácteres alfanumericos'            
        ],
        'institucion'=>[
            'required'=>'Es obligatorio la institución',
            'alpha_numeric_space'=>'La institución solo puede contener carácteres alfanumericos'            
        ],
        'usuario'=>[
            'required'=>'Es obligatorio el usuario',
            'alpha_numeric'=>'El nombre solo puede contener carácteres alfanumericos',
            'min_length'=>'El nombre del rol debe tener más de 3 carácteres',
            'is_unique' => 'El nombre de usuario ya está en uso por otro usuario'
        ],
        'email'=>[
            'required'=>'Es obligatorio el email',
            'valid_email'=>'El email no es valido',
            'is_unique' => 'El email ya está en uso por otro usuario'
        ],
        'password'=>[
            'required'=>'Es obligatorio la contraseña',
            'min_length'=>'La contraseña debe tener más de 5 caracteres'
        ],
    ];
    protected $skipValidation     = false;
}