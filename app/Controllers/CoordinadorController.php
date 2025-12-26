<?php

namespace App\Controllers;


use Config\Database;
use App\Models\GrupoModel;
use App\Models\CoordinadorModel;
use App\Models\GrupoCoordinadorModel;
use App\Models\InstitucionModel;


class CoordinadorController extends BaseController
{
    protected $grupoModel;
    protected $coordinadorModel;
    protected $institucionModel;
	protected $grupocoordModel;
	
	

    public function __construct()
    {
        $this->grupoModel = new GrupoModel($db);
		$this->coordinadorModel = new CoordinadorModel($db);
        $this->institucionModel = new InstitucionModel($db);
        $this->grupocoordModel = new GrupoCoordinadorModel($db);		
		$this->sessionLogin = session();
    }
    public function index($delete = 0)
    {
        $coord = $this->coordinadorModel->where('delete', $delete)->findAll();
		$coordinadores = array();
		foreach ($coord as $row){
			$institucion = $this->institucionModel->find($row['id_institucion']);
			$datos = $row;
			$datos['nombre_institucion'] = $institucion['nombre'];
			array_push($coordinadores, $datos);
		}
        $data = ['titulo'=>'Listado de coordinadores', 'coordinadoresList'=>$coordinadores];
		        
        return view('CoordinadoresViews', $data);
    }
	
    public function eliminados($delete = 1)
    {        
		$coord = $this->coordinadorModel->where('delete', $delete)->findAll();
		$coordinadores = array();
		foreach ($coord as $row){
			$institucion = $this->institucionModel->find($row['id_institucion']);
			$datos = $row;
			$datos['nombre_institucion'] = $institucion['nombre'];
			array_push($coordinadores, $datos);
		}
		$data = ['titulo'=>'Coordinadores eliminados', 'coordinadoresList'=>$coordinadores];

        return view('CoordinadorEliminadosViews', $data);
    }
    public function borrar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_coordinador');
		$this->coordinadorModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Coordinador');
	}
	public function reingresar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_coordinador');
		$this->coordinadorModel->update($id,['delete'=>0]);

		return redirect()->to(base_url().'/Coordinador');
	}
    public function addFormulario()
	{
		$instituciones = $this->institucionModel->where('delete', 0)->findAll();
		$datos = ['titulo'=>'Adicionar un nuevo coordinador', 'institucionesList'=>$instituciones];
		return view('Coordinador_add_form', $datos);        
	}
    public function adicionarCoordinador()
	{
		$request = \Config\Services::request();
		$datos = array (
			'nombre_apellidos' => $request->getPostGet('nombre_apellidos'),
			'ci' => $request->getPostGet('ci'),
			'direccion' => $request->getPostGet('direccion'),
			'telefono' => $request->getPostGet('telefono'),
			'correo' => $request->getPostGet('correo'),
			'orcid' => $request->getPostGet('orcid'),
			'provincia' => $request->getPostGet('provincia'),
			'municipio' => $request->getPostGet('municipio'),
			'centro_trabajo' => $request->getPostGet('centro_trabajo'),
			'cargo' => $request->getPostGet('cargo'),
			'grado_cientifico' => $request->getPostGet('grado_cientifico'),
			'categoria' => $request->getPostGet('categoria'),
            'id_institucion' => $request->getPostGet('id_institucion'),            
		);
		if ($this->coordinadorModel->save($datos)===false){
			$instituciones = $this->institucionModel->where('delete', 0)->findAll();
			$data = ['titulo'=>'Adicionar un nuevo coordinador tuvo errores', 'errores' => $this->coordinadorModel->errors(), 'institucionesList'=>$instituciones];
			return view('Coordinador_add_form', $data);
		}	
			  
        return redirect()->to(base_url().'/Coordinador');	
	}
    public function editarFormulario()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_coordinador');
		$coordinador = $this->coordinadorModel->find($id);
		$instituciones = $this->institucionModel->where('delete', 0)->findAll();
		$datos = ['titulo'=>'Editar coordinador','coordinadorList' => $coordinador, 'institucionesList'=>$instituciones];

		return view('Coordinador_edt_form',$datos);
	}
    public function editarCoordinador()
	{
		$request = \Config\Services::request();
		$coordinador = $this->coordinadorModel->find($request->getPostGet('id_coordinador'));
		//var_dump($request->getPostGet('id_grupo'));die;
		if ($coordinador['nombre_apellidos']!=$request->getPostGet('nombre_apellidos')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'nombre_apellidos' => $request->getPostGet('nombre_apellidos')]);
		}
		if ($coordinador['ci']!=$request->getPostGet('ci')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'ci' => $request->getPostGet('ci')]);
		}
		if ($coordinador['direccion']!=$request->getPostGet('direccion')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'direccion' => $request->getPostGet('direccion')]);
		}
		if ($coordinador['telefono']!=$request->getPostGet('telefono')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'telefono' => $request->getPostGet('telefono')]);
		}
		if ($coordinador['correo']!=$request->getPostGet('correo')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'correo' => $request->getPostGet('correo')]);
		}
		if ($coordinador['orcid']!=$request->getPostGet('orcid')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'orcid' => $request->getPostGet('orcid')]);
		}
		if ($coordinador['provincia']!=$request->getPostGet('provincia')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'provincia' => $request->getPostGet('provincia')]);
		}
		if ($coordinador['municipio']!=$request->getPostGet('municipio')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'municipio' => $request->getPostGet('municipio')]);
		}
		if ($coordinador['centro_trabajo']!=$request->getPostGet('centro_trabajo')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'centro_trabajo' => $request->getPostGet('centro_trabajo')]);
		}
		if ($coordinador['cargo']!=$request->getPostGet('cargo')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'cargo' => $request->getPostGet('cargo')]);
		}
		if ($coordinador['grado_cientifico']!=$request->getPostGet('grado_cientifico')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'grado_cientifico' => $request->getPostGet('grado_cientifico')]);
		}
		if ($coordinador['categoria']!=$request->getPostGet('categoria')) {			
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'categoria' => $request->getPostGet('categoria')]);
		}
        if ($coordinador['id_institucion']!=$request->getPostGet('id_institucion')) {
			$this->coordinadorModel->update($request->getPostGet('id_coordinador'),[
                'id_institucion' => $request->getPostGet('id_institucion')]);
		}
        
		
		if($this->coordinadorModel->errors()){
			$coordinador = $this->coordinadorModel->find($request->getPostGet('id_coordinador'));
			$instituciones = $this->institucionModel->where('delete', 0)->findAll();
			$data = ['titulo'=>'Editar grupo tuvo errores', 'coordinadorList' => $coordinador, 'errores' => $this->coordinadorModel->errors(), 'institucionesList'=>$instituciones];
			return view('Coordinador_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Coordinador');	
	}
	
}
