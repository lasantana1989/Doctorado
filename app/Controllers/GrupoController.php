<?php

namespace App\Controllers;


use Config\Database;
use App\Models\GrupoModel;
use App\Models\CoordinadorModel;
use App\Models\GrupoCoordinadorModel;
use App\Models\InstitucionModel;
use App\Models\DoctorandoModel;


class GrupoController extends BaseController
{
    protected $grupoModel;
    protected $coordinadorModel;
    protected $institucionModel;
	protected $grupocoordModel;
	protected $doctorandoModel;
	
	

    public function __construct()
    {
        $this->grupoModel = new GrupoModel($db);
		$this->coordinadorModel = new CoordinadorModel($db);
        $this->institucionModel = new InstitucionModel($db);
        $this->grupocoordModel = new GrupoCoordinadorModel($db);
		$this->doctorandoModel = new DoctorandoModel($db);		
		$this->sessionLogin = session();
    }
    public function index($delete = 0)
    {
        //var_dump($this->sessionLogin->nivel_gestion);die;
		if ($this->sessionLogin->nivel_gestion=='Coordinador') {
			# code...
		}
		$gruops = $this->grupoModel->where('delete', $delete)->findAll();
		$grupos = array();
		foreach ($gruops as $grupo){
			$institucion = $this->institucionModel->find($grupo['id_institucion']);
			$datos = $grupo;
			$datos['nombre_institucion'] = $institucion['nombre'];
			array_push($grupos, $datos);
		}
        $data = ['titulo'=>'Listado de grupos', 'gruposList'=>$grupos];
		        
        return view('GrupoViews', $data);
    }
	
    public function eliminados($delete = 1)
    {        
		$gruops = $this->grupoModel->where('delete', $delete)->findAll();
		$grupos = array();
		foreach ($gruops as $grupo){
			$institucion = $this->institucionModel->find($grupo['id_institucion']);
			$datos = $grupo;
			$datos['nombre_institucion'] = $institucion['nombre'];
			array_push($grupos, $datos);
		}
		$data = ['titulo'=>'Grupos eliminados', 'gruposList'=>$grupos];

        return view('GrupoEliminadosViews', $data);
    }
    public function borrar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_grupo');
		$this->grupoModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Grupo');
	}
	public function reingresar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_grupo');
		$this->grupoModel->update($id,['delete'=>0]);

		return redirect()->to(base_url().'/Grupo');
	}
    public function addFormulario()
	{
		$instituciones = $this->institucionModel->where('delete', 0)->findAll();
		$datos = ['titulo'=>'Adicionar un nuevo grupo', 'institucionesList'=>$instituciones];
		return view('Grupo_add_form', $datos);        
	}
    public function adicionarGrupo()
	{
		$request = \Config\Services::request();
		$datos = array (
			'nombre_grupo' => $request->getPostGet('nombre_grupo'),
			'cant_doctorandos' => $request->getPostGet('cant_doctorandos'),
            'id_institucion' => $request->getPostGet('id_institucion'),            
		);
		if ($this->grupoModel->save($datos)===false){
			$instituciones = $this->institucionModel->where('delete', 0)->findAll();
			$data = ['titulo'=>'Adicionar un nuevo grupo tuvo errores', 'errores' => $this->grupoModel->errors(), 'institucionesList'=>$instituciones];
			return view('Grupo_add_form', $data);
		}	
			  
        return redirect()->to(base_url().'/Grupo');	
	}
    public function editarFormulario()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_grupo');
		$grupo = $this->grupoModel->find($id);
		$instituciones = $this->institucionModel->where('delete', 0)->findAll();
		$datos = ['titulo'=>'Editar grupo','grupoList' => $grupo, 'institucionesList'=>$instituciones];

		return view('Grupo_edt_form',$datos);
	}
    public function editarGrupo()
	{
		$request = \Config\Services::request();
		$grupo = $this->grupoModel->find($request->getPostGet('id_grupo'));
		//var_dump($request->getPostGet('id_grupo'));die;
		if ($grupo['nombre_grupo']!=$request->getPostGet('nombre_grupo')) {
			
			$this->grupoModel->update($request->getPostGet('id_grupo'),[
                'nombre_grupo' => $request->getPostGet('nombre_grupo')]);
		}
		if ($grupo['cant_doctorandos']!=$request->getPostGet('cant_doctorandos')) {
			$this->grupoModel->update($request->getPostGet('id_grupo'),[
                'cant_doctorandos' => $request->getPostGet('cant_doctorandos')]);
		}
        if ($grupo['id_institucion']!=$request->getPostGet('id_institucion')) {
			$this->grupoModel->update($request->getPostGet('id_grupo'),[
                'id_institucion' => $request->getPostGet('id_institucion')]);
		}
        
		
		if($this->grupoModel->errors()){
			$grupo = $this->grupoModel->find($request->getPostGet('id_grupo'));
			$instituciones = $this->institucionModel->where('delete', 0)->findAll();
			$data = ['titulo'=>'Editar grupo tuvo errores', 'grupoList' => $grupo, 'errores' => $this->grupoModel->errors(), 'instituciones'=>$instituciones];
			return view('Grupo_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Grupo');	
	}
	public function mostrar()
	{
		$request = \Config\Services::request();
		$grupo = $this->grupoModel->find($request->getPostGet('id_grupo'));
		$institucion = $this->institucionModel->find($grupo['id_institucion']);
		$coodinadoresGrupo = $this->grupocoordModel->where('delete', 0)->where('id_grupo', $grupo['id_grupo'])->findAll();
		$coordinadores = array ();
		$coords = $this->coordinadorModel->where('delete', 0)->findAll();
		foreach ($coords as $row){
			foreach ($coodinadoresGrupo as $coord){
				if($row['id_coordinador']===$coord['id_coordinador']){
					$data = $row;
					$data['id_grupo'] = $coord['id_grupo'];
					array_push($coordinadores, $data);					
				}
			}
		}
		$doctorandos = $this->doctorandoModel->where('delete', 0)->where('id_grupo', $request->getPostGet('id_grupo'))->findAll();
		//var_dump($coordinadores);die;
		$datos = ['titulo'=>'Informacion del ','grupoList' => $grupo, 
				  'institucionList'=>$institucion, 'coordinadoresGrupoList'=>$coordinadores,
				  'coordinadoresList'=>$coords, 'doctorandosList'=>$doctorandos];
		
		return view('GrupoMostrarViews',$datos);
	}
	public function asignarCoodinador()
	{
		$request = \Config\Services::request();
		$datos = array (
			'id_grupo' => $request->getPostGet('id_grupo'),
			'id_coordinador' => $request->getPostGet('id_coordinador'),                       
		);
		if ($this->grupocoordModel->save($datos)===false){
			$grupo = $this->grupoModel->find($request->getPostGet('id_grupo'));
			$institucion = $this->institucionModel->find($grupo['id_institucion']);
			$coodinadoresGrupo = $this->grupocoordModel->where('delete', 0)->where('id_grupo', $grupo['id_grupo'])->findAll();
			$coordinadores = array ();
			$coords = $this->coordinadorModel->where('delete', 0)->findAll();
			foreach ($coords as $row){
				foreach ($coodinadoresGrupo as $coord){
					if($row['id_coordinador']===$coord['id_coordinador']){
						$data = $row;
						$data['id_grupo'] = $coord['id_grupo'];
						array_push($coordinadores, $data);
					}
				}
			}
			$doctorandos = $this->doctorandoModel->where('delete', 0)->findAll();

			$datos = ['titulo'=>'Informacion del ','grupoList' => $grupo, 
					'institucionList'=>$institucion, 'coordinadoresGrupoList'=>$coordinadores,
					'coordinadoresList'=>$coords, 'doctorandosList'=>$doctorandos];
			
			return view('GrupoMostrarViews',$datos);
		}	
			  
        return redirect()->to(base_url().'/Grupo/Mostrar?id_grupo='.$request->getPostGet('id_grupo'));	
	}
	public function eliminarAsignacion()
	{
		$request = \Config\Services::request();
		$id_grupo = $request->getPostGet('id_grupo');
		$id_coordinador = $request->getPostGet('id_coordinador');
		$coordinadorGrupo = $this->grupocoordModel->where('id_grupo', $id_grupo)->where('id_coordinador', $id_coordinador)->first();
		$this->grupocoordModel->delete($coordinadorGrupo['id']);
		
		return redirect()->to(base_url().'/Grupo/Mostrar?id_grupo='.$request->getPostGet('id_grupo'));			
	}
}
