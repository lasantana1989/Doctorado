<?php

namespace App\Controllers;


use Config\Database;
use App\Models\GrupoModel;
use App\Models\CoordinadorModel;
use App\Models\GrupoCoordinadorModel;
use App\Models\InstitucionModel;
use App\Models\DoctorandoModel;
use App\Models\TutorModel;
use App\Models\TutorDoctorandoModel;


class DoctorandoController extends BaseController
{
    protected $grupoModel;
    protected $coordinadorModel;
    protected $institucionModel;
	protected $grupocoordModel;
	protected $doctorandoModel;
	protected $tutorModel;
	protected $tutorDoctorandoModel;
	

    public function __construct()
    {
        $this->grupoModel = new GrupoModel($db);
		$this->coordinadorModel = new CoordinadorModel($db);
        $this->institucionModel = new InstitucionModel($db);
        $this->grupocoordModel = new GrupoCoordinadorModel($db);
		$this->doctorandoModel = new DoctorandoModel($db);	
		$this->tutorModel = new TutorModel($db);
		$this->tutorDoctorandoModel = new TutorDoctorandoModel($db);	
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
		
		$request = \Config\Services::request();
		$id_grupo = $request->getPostGet('id_grupo');
		$doc = $this->doctorandoModel->where('delete', $delete)->where('id_grupo', $id_grupo)->findAll();
		$doctorandos = array();
		foreach ($doc as $row){
			$institucion = $this->institucionModel->find($row['id_institucion']);
			$grupo = $this->grupoModel->find($row['id_grupo']);
			$datos = $row;
			$datos['nombre_institucion'] = $institucion['nombre'];
			$datos['nombre_grupo'] = $grupo['nombre_grupo'];
			array_push($doctorandos, $datos);
		}
		$data = ['titulo'=>'Doctorandos eliminados', 'grupoList'=>$id_grupo, 'doctorandosList'=>$doctorandos];

        return view('DoctorandoEliminadosViews', $data);
    }
    public function borrar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_doctorando');
		$doctorando = $this->doctorandoModel->find($id);
		$this->doctorandoModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Grupo/Mostrar?id_grupo='.$doctorando['id_grupo']);
	}
	public function reingresar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_doctorando');
		$doctorando = $this->doctorandoModel->find($id);
		$this->doctorandoModel->update($id,['delete'=>0]);

		return redirect()->to(base_url().'/Grupo/Mostrar?id_grupo='.$doctorando['id_grupo']);
	}
    public function addFormulario()
	{
		$request = \Config\Services::request();
		$id_grupo = $request->getPostGet('id_grupo');
		$grupo = $this->grupoModel->find($id_grupo);
		$institucion = $this->grupoModel->find($grupo['id_institucion']);
		$datos = ['titulo'=>'Adicionar un nuevo doctorando', 'grupoList'=>$id_grupo, 'institucionList'=>$institucion['id_institucion'], 'prematriculaList'=>'1'];
		return view('Doctorando_add_form', $datos);        
	}
    public function adicionarDoctorando()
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
			'edad' => $request->getPostGet('edad'),
			'cargo' => $request->getPostGet('cargo'),
			'grado_cientifico' => $request->getPostGet('grado_cientifico'),
			'categoria' => $request->getPostGet('categoria'),
			'tema_investigacion' => $request->getPostGet('tema_investigacion'),
			'resumen' => $request->getPostGet('resumen'),
            'id_institucion' => $request->getPostGet('id_institucion'),   
			'id_grupo' => $request->getPostGet('id_grupo'),
			         
		);		
		if ($this->doctorandoModel->save($datos)===false){
			$id_grupo = $request->getPostGet('id_grupo');
			$grupo = $this->grupoModel->find($id_grupo);
			$institucion = $this->grupoModel->find($grupo['id_institucion']);
			$datos = ['titulo'=>'Adicionar doctorando tuvo errores', 'grupoList'=>$id_grupo, 
					'institucionList'=>$institucion['id_institucion'], 'prematriculaList'=>'1', 
					'errores' => $this->doctorandoModel->errors()];
			return view('Doctorando_add_form', $datos);
		}	
			  
        return redirect()->to(base_url().'/Grupo/Mostrar?id_grupo='.$request->getPostGet('id_grupo'));	
	}
    public function editarFormulario()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_doctorando');
		$doctorando = $this->doctorandoModel->find($id);
		$grupos = $this->grupoModel->where('delete', 0)->findAll();
		$datos = ['titulo'=>'Editar coordinador','doctorandoList' => $doctorando, 'gruposList'=>$grupos];
		
		return view('Doctorando_edt_form',$datos);
	}
    public function editarDoctorando()
	{
		$request = \Config\Services::request();
		$doctorando = $this->doctorandoModel->find($request->getPostGet('id_doctorando'));
		//var_dump($request->getPostGet('id_grupo'));die;
		if ($doctorando['nombre_apellidos']!=$request->getPostGet('nombre_apellidos')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'nombre_apellidos' => $request->getPostGet('nombre_apellidos')]);
		}
		if ($doctorando['ci']!=$request->getPostGet('ci')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'ci' => $request->getPostGet('ci')]);
		}
		if ($doctorando['direccion']!=$request->getPostGet('direccion')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'direccion' => $request->getPostGet('direccion')]);
		}
		if ($doctorando['telefono']!=$request->getPostGet('telefono')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'telefono' => $request->getPostGet('telefono')]);
		}
		if ($doctorando['correo']!=$request->getPostGet('correo')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'correo' => $request->getPostGet('correo')]);
		}
		if ($doctorando['orcid']!=$request->getPostGet('orcid')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'orcid' => $request->getPostGet('orcid')]);
		}
		if ($doctorando['provincia']!=$request->getPostGet('provincia')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'provincia' => $request->getPostGet('provincia')]);
		}
		if ($doctorando['municipio']!=$request->getPostGet('municipio')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'municipio' => $request->getPostGet('municipio')]);
		}
		if ($doctorando['centro_trabajo']!=$request->getPostGet('centro_trabajo')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'centro_trabajo' => $request->getPostGet('centro_trabajo')]);
		}
		if ($doctorando['edad']!=$request->getPostGet('edad')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'edad' => $request->getPostGet('edad')]);
		}
		if ($doctorando['cargo']!=$request->getPostGet('cargo')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'cargo' => $request->getPostGet('cargo')]);
		}
		if ($doctorando ['grado_cientifico']!=$request->getPostGet('grado_cientifico')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'grado_cientifico' => $request->getPostGet('grado_cientifico')]);
		}
		if ($doctorando['categoria']!=$request->getPostGet('categoria')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'categoria' => $request->getPostGet('categoria')]);
		}
		if ($doctorando['tema_investigacion']!=$request->getPostGet('tema_investigacion')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'tema_investigacion' => $request->getPostGet('tema_investigacion')]);
		}
		if ($doctorando['resumen']!=$request->getPostGet('resumen')) {			
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'resumen' => $request->getPostGet('resumen')]);
		}
        if ($doctorando['id_grupo']!=$request->getPostGet('id_grupo')) {
			$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
                'id_grupo' => $request->getPostGet('id_grupo')]);
			$grupo = $this->grupoModel->find($request->getPostGet('id_grupo'));
			if ($doctorando['id_institucion']!=$grupo['id_institucion']){
				$this->doctorandoModel->update($request->getPostGet('id_doctorando'),[
					'id_grupo' => $grupo['id_grupo']]);
			}
		}
        
		
		if($this->doctorandoModel->errors()){
			$doctorando = $this->doctorandoModel->find($request->getPostGet('id_doctorando'));
			$grupos = $this->grupoModel->where('delete', 0)->findAll();
			$data = ['titulo'=>'Editar doctorando tuvo errores', 'doctorandoList' => $doctorando, 'errores' => $this->doctorandoModel->errors(), 'grupoList'=>$grupo];
			return view('Doctorando_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Grupo/Mostrar?id_grupo='.$doctorando['id_doctorando']);	
	}
	public function mostrar()
	{
		$request = \Config\Services::request();
		$doctorando = $this->doctorandoModel->find($request->getPostGet('id_doctorando'));
		$grupo = $this->grupoModel->find($doctorando['id_grupo']);
		$institucion = $this->institucionModel->find($doctorando['id_grupo']);
		$tutoresDoctorando = $this->tutorDoctorandoModel->where('delete', 0)->where('id_doctorando', $doctorando['id_doctorando'])->findAll();
		$tutores = array ();
		$tuts = $this->tutorModel->where('delete', 0)->findAll();
		foreach ($tuts as $row){
			foreach ($tutoresDoctorando as $fila){
				if($row['id_tutor']===$fila['id_tutor']){
					$data = $row;
					$data['id_doctorando'] = $fila['id_doctorando'];
					array_push($tutores, $data);					
				}
			}
		}		
		//var_dump($coordinadores);die;
		$datos = ['titulo'=>'Informacion de ','doctorandoList' => $doctorando, 'institucionList'=>$institucion,
				  'grupoList'=>$grupo, 'tutoresDoctorandoList'=>$tutores,
				  'tutoresList'=>$tuts];
		
		return view('DoctorandoMostrarViews',$datos);
	}
	public function asignarTutor()
	{
		$request = \Config\Services::request();
		$datos = array (
			'id_doctorando' => $request->getPostGet('id_doctorando'),
			'id_tutor' => $request->getPostGet('id_tutor'),                       
		);
		if ($this->tutorDoctorandoModel->save($datos)===false){
			$doctorando = $this->doctorandoModel->find($request->getPostGet('id_doctorando'));
			$grupo = $this->grupoModel->find($doctorando['id_grupo']);
			$institucion = $this->institucionModel->find($doctorando['id_grupo']);
			$tutoresDoctorando = $this->tutorDoctorandoModel->where('delete', 0)->where('id_doctorando', $doctorando['id_doctorando'])->findAll();
			$tutores = array ();
			$tuts = $this->tutorModel->where('delete', 0)->findAll();
			foreach ($tuts as $row){
				foreach ($tutoresDoctorando as $fila){
					if($row['id_tutor']===$fila['id_tutor']){
						$data = $row;
						$data['id_doctorando'] = $fila['id_doctorando'];
						array_push($tutores, $data);					
					}
				}
			}	
			
			$datos = ['titulo'=>'Informacion de ','doctorandoList' => $doctorando, 'institucionList'=>$institucion,
				  'grupoList'=>$grupo, 'tutoresDoctorandoList'=>$tutores,
				  'tutoresList'=>$tuts];
			
			return view('DoctorandoMostrarViews',$datos);
		}
		return redirect()->to(base_url().'/Doctorando/Mostrar?id_doctorando='.$request->getPostGet('id_doctorando'));	
	}
	public function eliminarAsignacion()
	{
		$request = \Config\Services::request();
		$id_doctorando = $request->getPostGet('id_doctorando');
		$id_tutor = $request->getPostGet('id_tutor');
		$tutorDoctorando = $this->tutorDoctorandoModel->where('id_doctorando', $id_doctorando)->where('id_tutor', $id_tutor)->first();
		$this->tutorDoctorandoModel->delete($tutorDoctorando['id']);
		
		return redirect()->to(base_url().'/Doctorando/Mostrar?id_doctorando='.$request->getPostGet('id_doctorando'));			
	}
	
}
