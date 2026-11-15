<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$route['default_controller'] = 'CompanyProfile';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

//Route Artikel [ Company Profile ]
$route['artikel/detail/(:num)'] = 'CompanyProfile/detailartikel/$1';
$route['artikel/list'] = 'CompanyProfile/listartikel';

$route['program/detail/(:num)'] = 'CompanyProfile/detailprogram/$1';
$route['program/detail/(:num)/(:num)'] = 'CompanyProfile/detailprogram/$1/$2';

//Route Admin Area
/*----- Login -----*/
$route['login'] = 'AdminArea';
$route['admin/dashboard'] = 'AdminArea/dashboard';
$route['admin/user'] = 'AdminArea/viewUser';;
$route['admin/artikel'] = 'AdminArea/viewArtikel';
$route['admin/program'] = 'AdminArea/viewProgram';
$route['admin/sponsor'] = 'AdminArea/viewSponsor';
$route['admin/kategori'] = 'AdminArea/viewKategori';
$route['admin/identitas'] = 'AdminArea/viewIdentitas';

$route['admin/program/list'] = 'AdminArea/getProgramsList';

$route['coba/upload'] = 'File_upload/index';
$route['coba/proses-upload'] = 'File_upload/do_upload';
$route['admin/website/customizeIdentitas'] = 'AdminArea/customizeIdentitas';