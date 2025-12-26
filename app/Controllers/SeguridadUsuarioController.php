<?php

namespace App\Controllers;

use App\Models\SeguridadRolModel;
use Config\Database;
use App\Models\SeguridadUsuarioModel;

class SeguridadUsuarioController extends BaseController
{
    protected $userModel;
    protected $rolModel;

    public function __construct()
    {
        $this->userModel = new SeguridadUsuarioModel($db);
        $this->rolModel = new SeguridadRolModel($db);
    }

    public function index($delete = 0)
    {
        $users = $this->userModel->where('delete', $delete)->findAll();
        $usuarios = array();
        foreach ($users as $user){
            $rol = $this->rolModel->find($user['id_rol']);
            $datos = $user;
            $datos['nombre_rol'] = $rol['nombre'];
            array_push($usuarios, $datos);
        }
        $data = ['titulo'=>'Listado de usuarios', 'usersList'=>$usuarios];

        return view('SeguridadUsuarioViews', $data);
    }
    public function eliminados($delete = 1)
    {
        $users = $this->userModel->where('delete', $delete)->findAll();
        $usuarios = array();
        foreach ($users as $user){
            $rol = $this->rolModel->find($user['id_rol']);
            $datos = $user;
            $datos['nombre_rol'] = $rol['nombre'];
            array_push($usuarios, $datos);
        }
        $data = ['titulo'=>'Listado de usuarios', 'usersList'=>$usuarios];

        return view('SeguridadUsuarioEliminadosViews', $data);
    }

    public function addFormulario()
    {
        $roles = $this->rolModel->where('delete', 0)->findAll();
        $datos = ['titulo' => 'Adicionar un nuevo usuario', 'rolesList' => $roles];
        return view('Seguridad_user_add_form', $datos);
    }
    public function adicionarUsuario()
    {
        $request = \Config\Services::request();
        $hash = password_hash($request->getPostGet('password'), PASSWORD_DEFAULT);
        $datos = array(
            'nombre' => $request->getPostGet('nombre'),
            'usuario' => $request->getPostGet('usuario'),
            'email' => $request->getPostGet('email'),
            'pais' => $request->getPostGet('pais'),
            'institucion' => $request->getPostGet('institucion'),
            'password' => $hash,
            'id_rol' => $request->getPostGet('id_rol'),
        );
        
        if ($this->userModel->save($datos) === false) {
            //var_dump($errores['email']);die;
            $roles = $this->rolModel->where('delete', 0)->findAll();
            $data = ['titulo' => 'Adicionar un nuevo usuario tuvo errores', 'rolesList' => $roles];
            $data['errores'] = $this->userModel->errors();
            return view('Seguridad_user_add_form', $data);
        }

        //$this->userModel->update($request->getPostGet('id_usuario'), ['password' => $hash]);
        return redirect()->to(base_url() . '/Seguridad/Usuario');
    }

    public function editarFormulario()
    {
        $request = \Config\Services::request();
        $id = $request->getPostGet('id_usuario');
        $user = $this->userModel->find($id);
        $roles = $this->rolModel->where('delete', 0)->findAll();
        $datos = ['titulo' => 'Editar usuario', 'rolesList' => $roles, 'usuarioList' => $user];

        return view('Seguridad_user_edt_form', $datos);
    }

    public function editarUsuario()
    {
        $request = \Config\Services::request();
        $user = $this->userModel->find($request->getPostGet('id_usuario'));

        if ($user['nombre'] != $request->getPostGet('nombre')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'nombre' => $request->getPostGet('nombre')
            ]);
        }
        if ($user['usuario'] != $request->getPostGet('usuario')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'usuario' => $request->getPostGet('usuario')
            ]);
        }
        if ($user['email'] != $request->getPostGet('email')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'email' => $request->getPostGet('email')
            ]);
        }
        if ($user['pais'] != $request->getPostGet('pais')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'pais' => $request->getPostGet('pais')
            ]);
        }
        if ($user['institucion'] != $request->getPostGet('institucion')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'institucion' => $request->getPostGet('institucion')
            ]);
        }
        if ($request->getPostGet('password') != null) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'password' => $request->getPostGet('password')
            ]);
        }
        if ($user['id_rol'] != $request->getPostGet('id_rol')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'id_rol' => $request->getPostGet('id_rol')
            ]);
        }

        if ($this->userModel->errors()) {
            $user = $this->userModel->find($request->getPostGet('id_usuario'));
            $roles = $this->rolModel->where('delete', 0)->findAll();
            $data = ['titulo' => 'Editar usuario tuvo errores', 'rolesList' => $roles, 'usuarioList' => $user];
            $data['errores'] = $this->userModel->errors();
            return view('Seguridad_user_edt_form', $data);
        }
        if ($request->getPostGet('password') != null) {
            $hash = password_hash($request->getPostGet('password'), PASSWORD_DEFAULT);
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'password' => $hash
            ]);
        }
        return redirect()->to(base_url() . '/Seguridad/Usuario');
    }

    public function borrar()
    {
        $request = \Config\Services::request();
        $id = $request->getPostGet('id_usuario');
        $this->userModel->update($id, ['delete' => 1]);

        return redirect()->to(base_url() . '/Seguridad/Usuario');
    }
    public function reingresar()
    {
        $request = \Config\Services::request();
        $id = $request->getPostGet('id_usuario');
        $this->userModel->update($id, ['delete' => 0]);

        return redirect()->to(base_url() . '/Seguridad/Usuario');
    }

    //Logeo
    public function loginFormulario()
    {
        $data = ['titulo' => 'Entrar'];
        return view('SeguridadLoginViews', $data);
    }
    public function entrarUsuario()
    {
        $request = \Config\Services::request();
        $usuario = $request->getPostGet('usuario');
        $password = $request->getPostGet('password');
        $user = $this->userModel->where('usuario', $usuario)->where('delete',0)->first();
        
        if ($user != null) {
            if (password_verify($password, $user['password'])) {
                $rolLogin = $this->rolModel->where('id_rol', $user['id_rol'])->first();
                $userLogin = array(
                    'id_usuario' => $user['id_usuario'],
                    'nombre' => $user['nombre'],
                    'usuario' => $user['usuario'],
                    'email' => $user['email'],
                    'password' => $user['password'],
                    'id_rol' => $rolLogin['id_rol'],
                    'nombre_rol' => $rolLogin['nombre'],
                    'nivel_gestion' => $rolLogin['nivel_gestion'],
                );
                $this->sessionLogin->set($userLogin);
                $data = ['titulo' => 'Perfil de usuario'];
                return redirect()->to(base_url() . '/Seguridad/Perfil');
            } else {
                $data = ['titulo' => 'Entrar', 'errores' => 'La contraseña es incorrecta'];
                return view('SeguridadLoginViews', $data);
            }
        } else {
            $data = ['titulo' => 'Entrar', 'errores' => 'El usuario es incorrecto'];
            return view('SeguridadLoginViews', $data);
        }
    }
    public function logout()
    {
        $sessionLogin = session();
        $sessionLogin->destroy();
        return redirect()->to(base_url());
    }

    public function perfil()
    {
        //$this->sessionLogin = session();
        $user = $this->userModel->where('usuario', $this->sessionLogin->usuario)->first();
        $rol = $this->rolModel->where('id_rol', $user['id_rol'])->first();
        $data = ['titulo' => 'Pefil de usuario', 'usersList' => $user, 'rolesList' => $rol];

        return view('SeguridadPerfilViews', $data);
    }

    public function registrarFormulario()
    {
        $data = ['titulo' => 'Registrar usuario'];
        return view('Seguridad_user_reg_form', $data);
    }
    public function registrarUsuario()
    {
        $request = \Config\Services::request();
        $rol = $this->rolModel->where('nivel_gestion', 'Invitado')->first();
        if ($request->getPostGet('password') == $request->getPostGet('repassword')) {
            $hash = password_hash($request->getPostGet('password'), PASSWORD_DEFAULT);
            $datos = array(
                'nombre' => $request->getPostGet('nombre'),
                'usuario' => $request->getPostGet('usuario'),
                'email' => $request->getPostGet('email'),
                'pais' => $request->getPostGet('pais'),
                'institucion' => $request->getPostGet('institucion'),
                'password' => $hash,
                'id_rol' => $rol['id_rol'],
            );
            if ($this->userModel->save($datos) === false) {
                //var_dump($errores['email']);die;
                $data = ['titulo' => 'Adicionar un nuevo usuario tuvo errores', 'errores' => $this->userModel->errors()];

                return view('Seguridad_user_reg_form', $data);
            }
            //$this->userModel->update($request->getPostGet('id_usuario'), ['password' => $hash]);
            return redirect()->to(base_url() . '/Login');
        } else {
            $data = ['titulo' => 'Adicionar un nuevo usuario tuvo errores', 'errores' => ['La contraseña y la confirmación no coinciden']];

            return view('Seguridad_user_reg_form', $data);
        }
    }
    public function perfilFormulario()
    {
        $request = \Config\Services::request();
        $id = $request->getPostGet('id_usuario');
        $user = $this->userModel->where('id_usuario', $id)->first();

        $data = ['titulo' => 'Editar perfil', 'usuarioList' => $user];
        return view('Seguridad_user_perf_form', $data);
    }
    public function editarPerfil()
    {
        $request = \Config\Services::request();
        $user = $this->userModel->find($request->getPostGet('id_usuario'));

        if ($user['nombre'] != $request->getPostGet('nombre')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'nombre' => $request->getPostGet('nombre')
            ]);
        }
        if ($user['usuario'] != $request->getPostGet('usuario')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'usuario' => $request->getPostGet('usuario')
            ]);
        }
        if ($user['email'] != $request->getPostGet('email')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'email' => $request->getPostGet('email')
            ]);
        }
        if ($user['pais'] != $request->getPostGet('pais')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'pais' => $request->getPostGet('pais')
            ]);
        }
        if ($user['institucion'] != $request->getPostGet('institucion')) {
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'institucion' => $request->getPostGet('institucion')
            ]);
        }
        if ($request->getPostGet('password') != null) {
            if ($request->getPostGet('password') == $request->getPostGet('repassword')) {
                $this->userModel->update($request->getPostGet('id_usuario'), [
                    'password' => $request->getPostGet('password')
                ]);
            } else {
                $data = ['titulo' => 'Editar perfil tuvo errores', 'errores' => ['La contraseña y la confirmación no coinciden']];

                return view('Seguridad_user_perf_form', $data);
            }
        }
        if ($this->userModel->errors()) {
            $user = $this->userModel->find($request->getPostGet('id_usuario'));
            $data = ['titulo' => 'Editar perfil tuvo errores', 'usuarioList' => $user];
            $data['errores'] = $this->userModel->errors();
            return view('Seguridad_user_perf_form', $data);
        }
        if ($request->getPostGet('password') != null) {
            $hash = password_hash($request->getPostGet('password'), PASSWORD_DEFAULT);
            $this->userModel->update($request->getPostGet('id_usuario'), [
                'password' => $hash
            ]);
        }
        return redirect()->to(base_url() . '/Seguridad/Perfil');
    }
}
