<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');
$routes->get('/Programas', 'Home::programas');
$routes->get('/marco', 'Home::marco'); 

//Rutas del modulo Seguridad
//Seguridad - Rol
$routes->get('/Seguridad/Rol', 'SeguridadRolController::index');
$routes->get('/Seguridad/Rol/Eliminados', 'SeguridadRolController::eliminados');
$routes->get('/Seguridad/Rol/Adicionar', 'SeguridadRolController::addFormulario');
$routes->post('/Seguridad/Rol/adicionarRol', 'SeguridadRolController::adicionarRol');
$routes->post('/Seguridad/Rol/editarRol', 'SeguridadRolController::editarRol');
$routes->get('/Seguridad/Rol/Editar', 'SeguridadRolController::editarFormulario');
$routes->get('/Seguridad/Rol/Borrar', 'SeguridadRolController::borrar');
$routes->get('/Seguridad/Rol/Reingresar', 'SeguridadRolController::reingresar');
//Seguridad - Usuario
$routes->get('/Seguridad/Usuario', 'SeguridadUsuarioController::index');
$routes->get('/Seguridad/Usuario/Eliminados', 'SeguridadUsuarioController::eliminados');
$routes->get('/Seguridad/Usuario/Adicionar', 'SeguridadUsuarioController::addFormulario');
$routes->post('/Seguridad/Usuario/adicionarUsuario', 'SeguridadUsuarioController::adicionarUsuario');
$routes->post('/Seguridad/Usuario/editarUsuario', 'SeguridadUsuarioController::editarUsuario');
$routes->get('/Seguridad/Usuario/Editar', 'SeguridadUsuarioController::editarFormulario');
$routes->get('/Seguridad/Usuario/Borrar', 'SeguridadUsuarioController::borrar');
$routes->get('/Seguridad/Usuario/Reingresar', 'SeguridadUsuarioController::reingresar');
//Seguridad - Usuario-Login
$routes->get('/Login', 'SeguridadUsuarioController::loginFormulario');
$routes->get('/Registrar', 'SeguridadUsuarioController::registrarFormulario');
$routes->post('/Login/entrarUsuario', 'SeguridadUsuarioController::entrarUsuario');
$routes->post('/Registrar/registrarUsuario', 'SeguridadUsuarioController::registrarUsuario');
$routes->get('/Logout', 'SeguridadUsuarioController::logout');
$routes->get('/Seguridad/Perfil', 'SeguridadUsuarioController::perfil');
$routes->get('/Seguridad/Perfil/Editar', 'SeguridadUsuarioController::perfilFormulario');
$routes->post('/Seguridad/editarPerfil', 'SeguridadUsuarioController::editarPerfil');
//Instituciones
$routes->get('/Institucion', 'InstitucionController::index');
$routes->get('/Institucion/Eliminados', 'InstitucionController::eliminados');
$routes->get('/Institucion/Borrar', 'InstitucionController::borrar');
$routes->get('/Institucion/Adicionar', 'InstitucionController::addFormulario');
$routes->post('/Institucion/adicionarInstitucion', 'InstitucionController::adicionarInstitucion');
$routes->get('/Institucion/Editar', 'InstitucionController::editarFormulario');
$routes->post('/Institucion/editarInstitucion', 'InstitucionController::editarInstitucion');
$routes->get('/Institucion/Reingresar', 'InstitucionController::reingresar');
//Grupo
$routes->get('/Grupo', 'GrupoController::index');
$routes->get('/Grupo/Eliminados', 'GrupoController::eliminados');
$routes->get('/Grupo/Borrar', 'GrupoController::borrar');
$routes->get('/Grupo/Adicionar', 'GrupoController::addFormulario');
$routes->post('/Grupo/adicionarGrupo', 'GrupoController::adicionarGrupo');
$routes->get('/Grupo/Editar', 'GrupoController::editarFormulario');
$routes->post('/Grupo/editarGrupo', 'GrupoController::editarGrupo');
$routes->get('/Grupo/Reingresar', 'GrupoController::reingresar');
$routes->get('/Grupo/Mostrar', 'GrupoController::mostrar');
$routes->get('/Grupo/eliminarAsignacion', 'GrupoController::eliminarAsignacion');
//Coordinador
$routes->get('/Coordinador', 'CoordinadorController::index');
$routes->get('/Coordinador/Eliminados', 'CoordinadorController::eliminados');
$routes->get('/Coordinador/Borrar', 'CoordinadorController::borrar');
$routes->get('/Coordinador/Adicionar', 'CoordinadorController::addFormulario');
$routes->post('/Coordinador/adicionarCoordinador', 'CoordinadorController::adicionarCoordinador');
$routes->get('/Coordinador/Editar', 'CoordinadorController::editarFormulario');
$routes->post('/Coordinador/editarCoordinador', 'CoordinadorController::editarCoordinador');
$routes->get('/Coordinador/Reingresar', 'CoordinadorController::reingresar');
//Doctorando
$routes->get('/Doctorando', 'DoctorandoController::index');
$routes->get('/Doctorando/Eliminados', 'DoctorandoController::eliminados');
$routes->get('/Doctorando/Borrar', 'DoctorandoController::borrar');
$routes->get('/Doctorando/Adicionar', 'DoctorandoController::addFormulario');
$routes->post('/Doctorando/adicionarDoctorando', 'DoctorandoController::adicionarDoctorando');
$routes->get('/Doctorando/Editar', 'DoctorandoController::editarFormulario');
$routes->post('/Doctorando/editarDoctorando', 'DoctorandoController::editarDoctorando');
$routes->get('/Doctorando/Reingresar', 'DoctorandoController::reingresar');
$routes->get('/Doctorando/Mostrar', 'DoctorandoController::mostrar');
$routes->post('/Doctorando/asignarTutor', 'DoctorandoController::asignarTutor');
$routes->get('/Doctorando/eliminarAsignacion', 'DoctorandoController::eliminarAsignacion');
//Tutores
$routes->get('/Tutor', 'TutorController::index');
$routes->get('/Tutor/Eliminados', 'TutorController::eliminados');
$routes->get('/Tutor/Borrar', 'TutorController::borrar');
$routes->get('/Tutor/Adicionar', 'TutorController::addFormulario');
$routes->post('/Tutor/adicionarTutor', 'TutorController::adicionarTutor');
$routes->get('/Tutor/Editar', 'TutorController::editarFormulario');
$routes->post('/Tutor/editarTutor', 'TutorController::editarTutor');
$routes->get('/Tutor/Reingresar', 'TutorController::reingresar');
$routes->get('/Tutor/Mostrar', 'TutorController::mostrar');


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
