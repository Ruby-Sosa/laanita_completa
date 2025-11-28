<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home'; 
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['la_anita1'] = 'home/index';

$route['nosotros'] = 'nosotros/index';

$route['tienda'] = 'productos/index';

$route['lanzamientos'] = 'lanzamientos/index';

$route['recetas'] = 'recetas/index';
$route['recetas/detalle/(:num)'] = 'recetas/detalle/$1';

$route['contacto'] = 'contacto/index';

$route['admin'] = 'admin/admin';

$route['productos/detalle/(:num)'] = 'productos/detalle/$1';

$route['productos/detalle'] = 'productos'; 

$route['productos/agregar_carrito_ajax'] = 'productos/agregar_carrito_ajax';




