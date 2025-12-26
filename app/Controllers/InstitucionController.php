<?php

namespace App\Controllers;

use Config\Database;
use App\Models\InstitucionModel;

class InstitucionController extends BaseController
{     
	protected $institucionModel;
	protected $rolesAcceso;
	

    public function __construct()
    {
        $this->institucionModel = new institucionModel($db);        
		$this->sessionLogin = session();		
    }
    public function index($delete = 0)
    {
        $intituciones = $this->institucionModel->where('delete', $delete)->findAll();
        $data = ['titulo'=>'Listado de instituciones formadoras', 'institucionesList'=>$intituciones];
		        
        return view('InstitucionesViews', $data);
    }
	
    public function eliminados($delete = 1)
    {
        
		$intituciones = $this->institucionModel->where('delete', $delete)->findAll();
		$data = ['titulo'=>'Instituciones Eliminadss', 'institucionesList'=>$intituciones];

        return view('InstitucionesEliminadosViews', $data);
    }
    public function borrar()
	{
		$this->rolesAcceso = ['Administrador','Gestor', 'Secretario'];
		if($this->validarNivelGestion($this->sessionLogin->nivel_gestion, $this->rolesAcceso)===false){
			return redirect()->to(base_url().'/Perfil');
		}
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_institucion');
		$this->institucionModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Institucion');
	}
	public function reingresar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_institucion');
		$this->institucionModel->update($id,['delete'=>0]);

		return redirect()->to(base_url().'/Institucion');
	}
    public function addFormulario()
	{
		$datos = ['titulo'=>'Adicionar una nueva institucion formadora'];
		return view('Institucion_add_form', $datos);        
	}
    public function adicionarInstitucion()
	{
		$request = \Config\Services::request();
		$datos = array (
			'nombre' => $request->getPostGet('nombre'),
			'presidente' => $request->getPostGet('presidente'),            
		);
		//var_dump($datos);die;
		if ($this->institucionModel->save($datos)===false){
			$data = ['titulo'=>'Adicionar una nueva institucion tuvo errores', 
					'errores' => $this->institucionModel->errors()];
			return view('Institucion_add_form', $data);
		}	
			  
        return redirect()->to(base_url().'/Institucion');	
	}
    public function editarFormulario()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_institucion');
		$institucion = $this->institucionModel->find($id);
		$datos = ['titulo'=>'Editar institucion','institucionList' => $institucion];

		return view('Institucion_edt_form',$datos);
	}
    public function editarInstitucion()
	{
		$request = \Config\Services::request();
		$institucion = $this->institucionModel->find($request->getPostGet('id_institucion'));
		//var_dump($request->getPostGet('nombre'));die;
		if ($institucion['nombre']!=$request->getPostGet('nombre')) {
			$this->institucionModel->update($request->getPostGet('id_institucion'),[
                'nombre' => $request->getPostGet('nombre')]);
		}
		if ($institucion['presidente']!=$request->getPostGet('presidente')) {
			$this->institucionModel->update($request->getPostGet('id_institucion'),[
                'presidente' => $request->getPostGet('presidente')]);
		}
        		
		if($this->institucionModel->errors()){
			$institucion = $this->institucionModel->find($request->getPostGet('id_institucion'));
			$data = ['titulo'=>'Editar institucion tuvo errores', 'institucionList' => $institucion, 'errores' => $this->institucionModel->errors()];
			return view('Institucion_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Institucion');	
	}
	
}
