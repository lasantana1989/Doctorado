<?php

namespace App\Controllers;

use App\Models\SeguridadRolModel;
use Config\Database;
use App\Models\SeguridadUserModel;
use App\Models\SeguridadUsuarioModel;

class SeguridadRolController extends BaseController
{
    protected $userModel;
    protected $rolModel;
	protected $reglas;
	public function __construct()
    {
        $this->userModel = new SeguridadUsuarioModel($db);
        $this->rolModel = new SeguridadRolModel($db);

    }
	public function index($delete = 0)
    {
        $roles = $this->rolModel->where('delete', $delete)->findAll();
		$rolesList['rolesList']= $roles;
		$rolesList['titulo']= 'Listado de roles';
        
        return view('SeguridadRolViews', $rolesList);
    }
	public function eliminados($delete = 1)
    {
        
		$roles = $this->rolModel->where('delete', $delete)->findAll();
		$rolesList['rolesList']= $roles;
        $rolesList['titulo']= 'Roles eliminados';

        return view('SeguridadRolEliminadosViews', $rolesList);
    }
    public function addFormulario()
	{
		$datos = ['titulo'=>'Adicionar un nuevo rol'];
		return view('Seguridad_rol_add_form', $datos);
	}	
	
	public function adicionarRol()
	{
		$request = \Config\Services::request();
		$datos = array (
			'nombre' => $request->getPostGet('nombre'),
			'nivel_gestion' => $request->getPostGet('nivel_gestion'),
		);
		if ($this->rolModel->save($datos)===false){
			$data = ['titulo'=>'Adicionar un nuevo rol tuvo errores', 'errores' => $this->rolModel->errors()];
			return view('Seguridad_rol_add_form', $data);
		}	
			  
        return redirect()->to(base_url().'/Seguridad/Rol');	
	}

	public function editarFormulario()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_rol');
		$rol = $this->rolModel->find($id);
		$datos = ['titulo'=>'Editar rol','rolesList' => $rol];

		return view('Seguridad_rol_edt_form',$datos);
	}
	
	public function editarRol()
	{
		$request = \Config\Services::request();
		$rol = $this->rolModel->find($request->getPostGet('id_rol'));
		//var_dump($rol);die;
		if ($rol['nombre']!=$request->getPostGet('nombre')) {
			$this->rolModel->update($request->getPostGet('id_rol'),[
                'nombre' => $request->getPostGet('nombre')]);
		}
		if ($rol['nivel_gestion']!=$request->getPostGet('nivel_gestion')) {
			$this->rolModel->update($request->getPostGet('id_rol'),[
                'nivel_gestion' => $request->getPostGet('nivel_gestion')]);
		}
		
		if($this->rolModel->errors()){
			$rol = $this->rolModel->find($request->getPostGet('id_rol'));
			$data = ['titulo'=>'Editar rol tuvo errores', 'rolesList' => $rol, 'errores' => $this->rolModel->errors()];
			return view('Seguridad_rol_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Seguridad/Rol');	
	}

	public function borrar()
	{
		$rolModel = new SeguridadRolModel($db);
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_rol');
		$rolModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Seguridad/Rol');
	}
	public function reingresar()
	{
		$rolModel = new SeguridadRolModel($db);
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_rol');
		$rolModel->update($id,['delete'=>0]);

		return redirect()->to(base_url().'/Seguridad/Rol');
	}


    
}