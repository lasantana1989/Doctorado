<?php

namespace App\Controllers;

use App\Models\SeguridadRolModel;
use Config\Database;
use App\Models\SeguridadUsuarioModel;
use App\Models\EventoModel;
use App\Models\EventoUsuarioModel;

class EventosController extends BaseController
{
    protected $userModel;
    protected $rolModel;
    protected $eventoModel;
	protected $eventoUsuarioModel;
	

    public function __construct()
    {
        $this->userModel = new SeguridadUsuarioModel($db);
        $this->rolModel = new SeguridadRolModel($db);
        $this->eventoModel = new EventoModel($db);
		$this->eventoUsuarioModel = new EventoUsuarioModel($db); 
		$this->sessionLogin = session();
    }
    public function index($delete = 0)
    {
        $eventos = $this->eventoModel->where('delete', $delete)->findAll();
        $data = ['titulo'=>'Listado de eventos', 'eventosList'=>$eventos];
		        
        return view('EventosViews', $data);
    }
	public function eventoMostrar($delete = 0)
    {
        $eventos = $this->eventoModel->where('delete', $delete)->where('estado', "Abierto")->findAll();
        $data = ['titulo'=>'Listado de eventos', 'eventosList'=>$eventos];
		        
        return view('EventosMostrar', $data);
    }
	public function eventoDetalle($delete = 0)
    {
        $request = \Config\Services::request();
		$id = $request->getPostGet('id_evento');
		$evento = $this->eventoModel->find($id);
		$datos = ['titulo'=>'Detalles del evento','eventosList' => $evento];

		return view('EventoDetalles',$datos);
    }
    public function eliminados($delete = 1)
    {
        
		$eventos = $this->eventoModel->where('delete', $delete)->findAll();
		$data = ['titulo'=>'Eventos Eliminados', 'eventosList'=>$eventos];

        return view('EventosEliminadosViews', $data);
    }
    public function borrar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_evento');
		$this->eventoModel->update($id,['delete'=>1, 'estado'=>"Cerrado"]);

		return redirect()->to(base_url().'/Evento');
	}
	public function cancelar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id');
		$this->eventoUsuarioModel->update($id,['estado'=>"Cancelado"]);

		return redirect()->to(base_url().'/Evento/MisEventos');
	}
    public function reingresar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_evento');
		$this->eventoModel->update($id,['delete'=>0, 'estado'=>"Abierto"]);

		return redirect()->to(base_url().'/Evento');
	}
    public function addFormulario()
	{
		$datos = ['titulo'=>'Adicionar un nuevo evento'];
		return view('Evento_add_form', $datos);        
	}
    public function adicionarEvento()
	{
		$request = \Config\Services::request();
		$datos = array (
			'nombre' => $request->getPostGet('nombre'),
			'descripcion' => $request->getPostGet('descripcion'),
            'fecha_inscripcion' => $request->getPostGet('fecha_inscripcion'),
            'fecha_inicio' => $request->getPostGet('fecha_inicio'),
            'fecha_fin' => $request->getPostGet('fecha_fin'),
            'estado' => $request->getPostGet('estado'),
			'modalidad' => $request->getPostGet('modalidad'),
			'tipo_pago' => $request->getPostGet('tipo_pago'),
            'portada' => $request->getPostGet('portada'),
		);
		if ($this->eventoModel->save($datos)===false){
			$data = ['titulo'=>'Adicionar un nuevo evento tuvo errores', 'errores' => $this->eventoModel->errors()];
			return view('Evento_add_form', $data);
		}	
			  
        return redirect()->to(base_url().'/Evento');	
	}
    public function editarFormulario()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id_evento');
		$evento = $this->eventoModel->find($id);
		$datos = ['titulo'=>'Editar evento','eventosList' => $evento];

		return view('Evento_edt_form',$datos);
	}
    public function editarEvento()
	{
		$request = \Config\Services::request();
		$evento = $this->eventoModel->find($request->getPostGet('id_evento'));
		//var_dump($request->getPostGet('nombre'));die;
		if ($evento['nombre']!=$request->getPostGet('nombre')) {
			
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'nombre' => $request->getPostGet('nombre')]);
		}
		if ($evento['descripcion']!=$request->getPostGet('descripcion')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'descripcion' => $request->getPostGet('descripcion')]);
		}
        if ($evento['fecha_inscripcion']!=$request->getPostGet('fecha_inscripcion')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'fecha_inscripcion' => $request->getPostGet('fecha_inscripcion')]);
		}
        if ($evento['fecha_inicio']!=$request->getPostGet('fecha_inicio')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'fecha_inicio' => $request->getPostGet('fecha_inicio')]);
		}
        if ($evento['fecha_fin']!=$request->getPostGet('fecha_fin')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'fecha_fin' => $request->getPostGet('fecha_fin')]);
		}
        if ($evento['estado']!=$request->getPostGet('estado')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'estado' => $request->getPostGet('estado')]);
		}
		if ($evento['modalidad']!=$request->getPostGet('modalidad')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'modalidad' => $request->getPostGet('modalidad')]);
		}
		if ($evento['tipo_pago']!=$request->getPostGet('tipo_pago')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'tipo_pago' => $request->getPostGet('tipo_pago')]);
		}
        if ($evento['portada']!=$request->getPostGet('portada')) {
			$this->eventoModel->update($request->getPostGet('id_evento'),[
                'portada' => $request->getPostGet('portada')]);
		}
		
		if($this->rolModel->errors()){
			$rol = $this->rolModel->find($request->getPostGet('id_rol'));
			$data = ['titulo'=>'Editar evento tuvo errores', 'eventosList' => $evento, 'errores' => $this->eventoModel->errors()];
			return view('Evento_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Evento');	
	}
	public function inscripcion($delete = 0)
	{
		if ($this->sessionLogin->usuario==null) {
			$datos = ['titulo'=>'Entrar','errores'=> 'Debe iniciar sesión en el sistema'];
			return view('SeguridadLoginViews',$datos);
		}else{
			$request = \Config\Services::request();
			$id_evento = $request->getPostGet('id_evento');
			$id_usuario = $this->sessionLogin->id_usuario;
			$eventoUsuario = $this->eventoUsuarioModel->where('delete', $delete)->where('id_usuario', $this->sessionLogin->id_usuario)->findAll();
			foreach ($eventoUsuario as $row){
				if ($row['id_evento'] == $id_evento) {
					$error = array (
						'error'=>'Ya esta inscrito en este evento',
					);
							
					$data = ['titulo'=>'Mis Eventos', 'errores' => $error];
					return $this->miseventos(0, $error);
				}
			}
			$data = array (
				'id_usuario' => $id_usuario,
				'id_evento' => $id_evento,
				'estado' => "Procesando",				
			);
			$this->eventoUsuarioModel->save($data);
			return redirect()->to(base_url().'/Evento/MisEventos');
		}		        
	}
	public function miseventos($delete = 0, $error=null)
    {
        $eventoUsuario = $this->eventoUsuarioModel->where('delete', $delete)->where('id_usuario', $this->sessionLogin->id_usuario)->findAll();
        $eventos = array();
		foreach ($eventoUsuario as $row){
			$evento = $this->eventoModel->find($row['id_evento']);
			$evento['inscripcionEstado'] = $row['estado'];
			$evento['id'] = $row['id'];
			array_push($eventos, $evento);			
		}
		$data = ['titulo'=>'Mis Eventos', 'eventosList'=>$eventos, 'errores'=>$error];
		        
        return view('EventosMisViews', $data);
    }
	public function eventosUsuarios($delete = 0, $error=null)
    {
        $eventoUsuario = $this->eventoUsuarioModel->where('delete', $delete)->findAll();
        $eventosUser= array();
		foreach ($eventoUsuario as $row){
			$data = $this->userModel->find($row['id_usuario']);
			$evento = $this->eventoModel->find($row['id_evento']);
			$data['id_evento'] = $row['id_evento'];			
			$data['nombreEvento'] = $evento['nombre'];
			$data['estadoEvento'] = $evento['estado'];
			$data['inscripcionEstado'] = $row['estado'];
			$data['id'] = $row['id'];
			array_push($eventosUser, $data);			
		}
		//var_dump($eventosUser);die;
		$data = ['titulo'=>'Eventos y usuarios', 'eventosList'=>$eventosUser, 'errores'=>$error];
		        
        return view('EventosUsuariosViews', $data);
    }
	public function eventosUsuariosEliminados($delete = 1, $error=null)
    {
        $eventoUsuario = $this->eventoUsuarioModel->where('delete', $delete)->findAll();
        $eventosUser= array();
		foreach ($eventoUsuario as $row){
			$data = $this->userModel->find($row['id_usuario']);
			$evento = $this->eventoModel->find($row['id_evento']);
			$data['id_evento'] = $row['id_evento'];			
			$data['nombreEvento'] = $evento['nombre'];
			$data['estadoEvento'] = $evento['estado'];
			$data['inscripcionEstado'] = $row['estado'];
			$data['id'] = $row['id'];
			array_push($eventosUser, $data);			
		}
		//var_dump($eventosUser);die;
		$data = ['titulo'=>'Eventos y usuarios eliminados', 'eventosList'=>$eventosUser, 'errores'=>$error];
		        
        return view('EventosUsuariosEliminadosViews', $data);
    }
	public function eventoUserBorrar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id');
		$this->eventoUsuarioModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Evento/EventosUsuarios');
	}
	public function eventoUserReingresar()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id');
		$this->eventoUsuarioModel->update($id,['delete'=>1]);

		return redirect()->to(base_url().'/Evento/EventosUsuarios');
	}
	public function eventoUserEditarForm()
	{
		$request = \Config\Services::request();
		$id = $request->getPostGet('id');
		$eventoUsuario = $this->eventoUsuarioModel->find($id);
		$usuario = $this->userModel->find($eventoUsuario['id_usuario']);
		$evento = $this->eventoModel->find($eventoUsuario['id_evento']);
		$eventoUsuario['nombre'] = $usuario['nombre'];
		$eventoUsuario['usuario'] = $usuario['usuario'];
		$eventoUsuario['email'] = $usuario['email'];
		$eventoUsuario['nombre_evento'] = $evento['nombre'];
		$eventoUsuario['estado_evento'] = $evento['estado'];
		$datos = ['titulo'=>'Editar evento usuario','eventosList' => $eventoUsuario];

		return view('EventoUser_edt_form',$datos);
	}
	public function editarEventoUsuario()
	{
		$request = \Config\Services::request();
		//var_dump($request->getPostGet('id'));die;
		$eventoUsuario = $this->eventoUsuarioModel->find($request->getPostGet('id'));
		
		if ($eventoUsuario['estado']!=$request->getPostGet('estado')) {
			
			$this->eventoUsuarioModel->update($request->getPostGet('id'),[
                'estado' => $request->getPostGet('estado')]);
		}
				
		if($this->eventoUsuarioModel->errors()){
			$eventoUser = $this->eventoUsuarioModel->find($request->getPostGet('id'));
			$usuario = $this->userModel->find($eventoUser['id_usuario']);
			$evento = $this->eventoModel->find($eventoUser['id_evento']);
			$eventoUser['nombre'] = $usuario['nombre'];
			$eventoUser['usuario'] = $usuario['usuario'];
			$eventoUser['email'] = $usuario['email'];
			$eventoUser['nombre_evento'] = $evento['nombre'];
			$eventoUser['estado_evento'] = $evento['estado'];
			
			$data = ['titulo'=>'Editar evento usuario tuvo errores', 'eventosList' => $eventoUser, 'errores' => $this->eventoUsuarioModel->errors()];
			return view('EventoUser_edt_form',$data);
		}
				 
        return redirect()->to(base_url().'/Evento/EventosUsuarios');	
	}
}
