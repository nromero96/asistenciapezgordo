<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'PagesController';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'AuthController';
$route['registrarse'] = 'RegistrarseController';
$route['logout'] = 'AuthController/salir';

$route['new-password'] = 'RegistrarseController/requestNewPasswordView';

$route['changepassword'] = 'RegistrarseController/changePasswordView';




$route['panel'] = 'InicioController';
$route['usuarios'] = 'UsuariosController';
$route['asistencia'] = 'AsistenciaController';
$route['eventos'] = 'AsistenciaController/eventos';
$route['eventos/crear'] = 'AsistenciaController/crearEvento';
$route['eventos/(:num)/asistencia'] = 'AsistenciaController/index/$1';
$route['eventos/(:num)/asistencia/(showAllRegistro|updateAsistencia|buscarAsistente|addAsistente|importarAsistentes|getResumen|descargarAsistentesCSV)'] = 'AsistenciaController/$2/$1';
$route['registro'] = 'RegistroController';


$route['historial-login'] = 'UsuariosController/vistaHistorialLogin';
$route['perfil'] = 'PerfilController';


$route['archivos/view-file'] = 'PreviewPdfController';

$route['verificacion-de-cuenta'] = 'RegistrarseController/verificardnirucView';


/* Questions */
$route['questions/(:any)'] = 'QuestionsController/viewquestions/$1';
//$route['finalizar'] = 'InscripcionesController/viewPaymentCardFinalizar';

$route['ganastes'] = 'QuestionsController/viewganastes';
$route['conocenos-mas'] = 'QuestionsController/viewconocenosmas';

