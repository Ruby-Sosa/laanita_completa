<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------
*/

$autoload['packages'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Libraries
| -------------------------------------------------------------------
| REQUIERE:
| - database  → para acceder a tu BD
| - session   → el carrito guarda los productos en sesión
| - cart      → la librería del carrito de CodeIgniter 3
*/
$autoload['libraries'] = array('database', 'session');

/*
| -------------------------------------------------------------------
| Auto-load Drivers
| -------------------------------------------------------------------

*/
$autoload['drivers'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Helper Files
| -------------------------------------------------------------------
| NOTA: 'url' ES NECESARIO para base_url()
*/
$autoload['helper'] = array('url','form', 'funciones');

/*
| -------------------------------------------------------------------
| Auto-load Config files
| -------------------------------------------------------------------

*/
$autoload['config'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Language files
| -------------------------------------------------------------------

*/
$autoload['language'] = array();

/*
| -------------------------------------------------------------------
| Auto-load Models
| -------------------------------------------------------------------

*/
$autoload['model'] = array();


