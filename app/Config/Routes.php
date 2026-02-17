<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('servicios', 'Servicios::index');

$routes->get('sobre-nosotras', 'Home::sobre_nosotras');

$routes->get('colores', 'Colores::index');

$routes->get('registro', 'Auth::registro');
$routes->get('login', 'Auth::login');

$routes->post('iniciar_sesion', 'Auth::iniciar_sesion');

$routes->post('registrar_usuario', 'Auth::registrar_usuario');
$routes->get('logout', 'Auth::logout');
$routes->get('perfil', 'Usuarios::perfil');

$routes->get('admin/dashboard', 'Admin::dashboard');

$routes->get('favoritos/guardar/(:num)', 'Favoritos::guardar/$1');
$routes->get('favoritos/eliminar/(:num)', 'Favoritos::eliminar/$1');

$routes->get('contacto', 'Contacto::index');
$routes->post('contacto/enviar', 'Contacto::enviar');

$routes->get('reservas', 'Citas::index');
$routes->post('guardar_cita', 'Citas::guardar');
$routes->post('citas/obtenerHorasDisponibles', 'Citas::obtenerHorasDisponibles');
$routes->post('cancelar_cita/(:num)', 'Citas::cancelar/$1');
$routes->get('admin/citas/editar/(:num)', 'Admin::editar_cita/$1');
$routes->post('admin/citas/actualizar', 'Admin::actualizar_cita');


$routes->get('admin/servicios', 'Admin::servicios');
$routes->post('admin/servicios/guardar', 'Admin::guardarServicio');
$routes->get('admin/servicios/borrar/(:num)', 'Admin::borrarServicio/$1');

$routes->get('admin/servicios/editar/(:num)', 'Admin::editarServicio/$1');
$routes->post('admin/servicios/actualizar/(:num)', 'Admin::actualizarServicio/$1');

$routes->get('admin/categorias', 'Admin::categorias');
$routes->post('admin/categorias/guardar', 'Admin::guardarCategoria');
$routes->get('admin/categorias/borrar/(:num)', 'Admin::borrarCategoria/$1');
$routes->get('admin/categorias/editar/(:num)', 'Admin::editarCategoria/$1');
$routes->post('admin/categorias/actualizar/(:num)', 'Admin::actualizarCategoria/$1');

$routes->get('admin/colores', 'Admin::colores');
$routes->post('admin/colores/guardar', 'Admin::guardarColor');
$routes->get('admin/colores/editar/(:num)', 'Admin::editarColor/$1');
$routes->post('admin/colores/actualizar/(:num)', 'Admin::actualizarColor/$1');
$routes->get('admin/colores/borrar/(:num)', 'Admin::borrarColor/$1');

$routes->get('admin/usuarios', 'Admin::usuarios');
$routes->post('admin/usuarios/guardar', 'Admin::guardarUsuario');
$routes->get('admin/usuarios/borrar/(:num)', 'Admin::borrarUsuario/$1');
$routes->get('admin/usuarios/editar/(:num)', 'Admin::editarUsuario/$1');
$routes->post('admin/usuarios/actualizar/(:num)', 'Admin::actualizarUsuario/$1');

$routes->get('admin/reservas', 'Admin::reservas');
$routes->get('admin/reservas/estado/(:num)/(:any)', 'Admin::cambiarEstado/$1/$2');
$routes->get('admin/reservas/borrar/(:num)', 'Admin::borrarReserva/$1');

$routes->get('admin/comentarios', 'Admin::comentarios');
$routes->get('admin/comentarios/borrar/(:num)', 'Admin::borrar_comentario/$1');
$routes->get('admin/comentarios/editar/(:num)', 'Admin::editar_comentario/$1');
$routes->post('admin/comentarios/actualizar/(:num)', 'Admin::actualizar_comentario/$1');

$routes->get('opiniones', 'Opiniones::index');
$routes->post('opiniones/guardar', 'Opiniones::guardar');
$routes->post('comentarios/guardar', 'Opiniones::guardar'); 

$routes->get('admin/logout', 'Admin::logout');