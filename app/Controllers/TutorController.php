<?php

namespace App\Controllers;


use Config\Database;
use App\Models\GrupoModel;
use App\Models\CoordinadorModel;
use App\Models\GrupoCoordinadorModel;
use App\Models\InstitucionModel;
use App\Models\TutorModel;


class TutorController extends BaseController
{
    protected $grupoModel;
    protected $coordinadorModel;
    protected $institucionModel;
	protected $grupocoordModel;
	protected $tutorModel;
	
	

    public function __construct()
    {
        $this->grupoModel = new GrupoModel($db);
		$this->coordinadorModel = new CoordinadorModel($db);
        $this->institucionModel = new InstitucionModel($db);
        $this->grupocoordModel = new GrupoCoordinadorModel($db);
		$this->tutorModel = new TutorModel($db);		
		$this->sessionLogin = session();
    }
    public function index($delete = 0)
    {
        $tutores = $this->tutorModel->where('delete', $delete)->findAll();
		
        $data = ['titulo'=>'Listado de tutores', 'tutoresList'=>$tutores];
		        
        return view('TutorViews', $data);
    }
	
    public function eliminados($delete = 1)
    {        
		$tutores = $this->tutorModel->where('delete', $delete)->findAll();
		$data = ['titulo'=>'Tutores eliminados', 'tutoresList'=>$tutores];

        return view('TutorEliminadosViews', $data);
    }
    public function borrar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_tutor');
		$this->tutorModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Tutor');
	}
	public function reingresar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_tutor');
		$this->tutorModel->update($id,['delete'=>0]);

		return redirect()->to(base_url().'/Tutor');
	}
    public function addFormulario()
	{
		$datos = ['titulo'=>'Adicionar un nuevo tutor'];
		return view('Tutor_add_form', $datos);        
	}
    public function adicionarTutor()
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
		);
		if ($this->tutorModel->save($datos)===false){			
			$data = ['titulo'=>'Adicionar un nuevo tutor tuvo errores'];
			return view('Tutor_add_form', $data);
		}	
			  
        return redirect()->to(base_url().'/Tutor');	
	}
    public function editarFormulario()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_tutor');
		$tutor = $this->tutorModel->find($id);		
		$datos = ['titulo'=>'Editar tutor','tutorList' => $tutor];

		return view('Tutor_edt_form',$datos);
	}
    public function editarTutor()
	{
		$request = \Config\Services::request();
		$tutor = $this->tutorModel->find($request->getPostGet('id_tutor'));
		//var_dump($request->getPostGet('id_grupo'));die;
		if ($tutor['nombre_apellidos']!=$request->getPostGet('nombre_apellidos')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'nombre_apellidos' => $request->getPostGet('nombre_apellidos')]);
		}
		if ($tutor['ci']!=$request->getPostGet('ci')) {			
			$this->tutorModel->update($request->getPostGet('id_coordinador'),[
                'ci' => $request->getPostGet('ci')]);
		}
		if ($tutor['direccion']!=$request->getPostGet('direccion')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'direccion' => $request->getPostGet('direccion')]);
		}
		if ($tutor['telefono']!=$request->getPostGet('telefono')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'telefono' => $request->getPostGet('telefono')]);
		}
		if ($tutor['correo']!=$request->getPostGet('correo')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'correo' => $request->getPostGet('correo')]);
		}
		if ($tutor['orcid']!=$request->getPostGet('orcid')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'orcid' => $request->getPostGet('orcid')]);
		}
		if ($tutor['provincia']!=$request->getPostGet('provincia')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'provincia' => $request->getPostGet('provincia')]);
		}
		if ($tutor['municipio']!=$request->getPostGet('municipio')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'municipio' => $request->getPostGet('municipio')]);
		}
		if ($tutor['centro_trabajo']!=$request->getPostGet('centro_trabajo')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'centro_trabajo' => $request->getPostGet('centro_trabajo')]);
		}
		if ($tutor['cargo']!=$request->getPostGet('cargo')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'cargo' => $request->getPostGet('cargo')]);
		}
		if ($tutor['grado_cientifico']!=$request->getPostGet('grado_cientifico')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'grado_cientifico' => $request->getPostGet('grado_cientifico')]);
		}
		if ($tutor['categoria']!=$request->getPostGet('categoria')) {			
			$this->tutorModel->update($request->getPostGet('id_tutor'),[
                'categoria' => $request->getPostGet('categoria')]);
		}        
        
		
		if($this->tutorModel->errors()){
			$tutor = $this->tutorModel->find($request->getPostGet('id_tutor'));
			
			$data = ['titulo'=>'Editar tutor tuvo errores', 'tutorList' => $tutor, 'errores' => $this->tutorModel->errors()];
			return view('Tutor_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Tutor');	
	}
	
}
