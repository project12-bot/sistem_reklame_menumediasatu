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
|	https://codeigniter.com/userguide3/general/routing.html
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
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


// AUTH
$route['auth']              = 'auth/login';
$route['auth/login']        = 'auth/login';
$route['auth/logout']       = 'auth/logout';

// DASHBOARD
$route['dashboard']         = 'dashboard/index';
$route['beranda']           = 'dashboard/index';

// PEMESANAN
$route['pemesanan']                      = 'pemesanan/index';
$route['pemesanan/form']                 = 'pemesanan/form';
$route['pemesanan/form/(:num)']          = 'pemesanan/form/$1';
$route['pemesanan/store']                = 'pemesanan/store';
$route['pemesanan/detail/(:num)']        = 'pemesanan/detail/$1';
$route['pemesanan/edit/(:num)']          = 'pemesanan/edit/$1';
$route['pemesanan/update/(:num)']        = 'pemesanan/update/$1';
$route['pemesanan/update_status/(:num)'] = 'pemesanan/update_status/$1';
$route['pemesanan/hapus/(:num)']         = 'pemesanan/hapus/$1';
$route['pemesanan/export']               = 'pemesanan/export';

// LOKASI
$route['lokasi']              = 'lokasi/index';
$route['lokasi/add']          = 'lokasi/form';
$route['lokasi/edit/(:num)']  = 'lokasi/form/$1';
$route['lokasi/store']        = 'lokasi/store';
$route['lokasi/update/(:num)']= 'lokasi/update/$1';
$route['lokasi/hapus/(:num)'] = 'lokasi/hapus/$1';
$route['peta']                = 'lokasi/peta';

// REKLAME (Master Jenis)
$route['reklame']                  = 'reklame/index';
$route['reklame/add']              = 'reklame/form';
$route['reklame/edit/(:num)']      = 'reklame/form/$1';
$route['reklame/store']            = 'reklame/store';
$route['reklame/update/(:num)']    = 'reklame/update/$1';
$route['reklame/hapus/(:num)']     = 'reklame/hapus/$1';
$route['reklame/toggle/(:num)']    = 'reklame/toggle/$1';

// TARIF
$route['tarif']                    = 'reklame/tarif';
$route['reklame/tarif']            = 'reklame/tarif';
$route['reklame/tarif_store']      = 'reklame/tarif_store';
$route['reklame/tarif_update/(:num)'] = 'reklame/tarif_update/$1';
$route['reklame/tarif_hapus/(:num)']  = 'reklame/tarif_hapus/$1';

// PELANGGAN
$route['pelanggan']                = 'pelanggan/index';
$route['pelanggan/detail/(:num)']  = 'pelanggan/detail/$1';

// LEAN MANUFACTURING
$route['produksi']                 = 'produksi/index';
$route['antrian']                  = 'antrian/index';
$route['antrian/update']           = 'antrian/update_stage';
$route['waste']                    = 'waste/index';
$route['waste/add']                = 'waste/add';

// LAPORAN
$route['laporan']                  = 'laporan/index';
$route['laporan/export_pdf']       = 'laporan/export_pdf';
$route['laporan/export_excel']     = 'laporan/export_excel';

// PENGGUNA (Admin)
$route['pengguna']                 = 'pengguna/index';
$route['pengguna/add']             = 'pengguna/form';
$route['pengguna/edit/(:num)']     = 'pengguna/form/$1';
$route['pengguna/hapus/(:num)']    = 'pengguna/hapus/$1';

// API (AJAX)
$route['api/lokasi_map']           = 'api/lokasi_map';
$route['api/tarif']                = 'api/hitung_tarif';
$route['api/update_stage']         = 'api/update_lean_stage';
$route['api/dashboard_stats']      = 'api/dashboard_stats';