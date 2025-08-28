
<?php

$routes->get('/auth/forgotpassword', 'Auth::forgotPassword');
$routes->post('/auth/sendResetLink', 'Auth::sendResetLink');

$routes->get('auth/reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('auth/updatePassword', 'Auth::updatePassword');

$routes->group('keluarga', static function ($routes) {
    $routes->match(['post', 'get'], 'daftar', 'keluarga\Daftar::index', ['as' => 'keluarga.daftar']);
    $routes->match(['post', 'get'], 'daftar/proses', 'keluarga\Daftar::daftar', ['as' => 'keluarga.daftar.proses']);
});

$routes->match(['post', 'get'], 'keluarga/login', 'keluarga\Login::index', ['as' => 'keluarga.login']);
// $routes->match(['post', 'get'], 'keluarga/daftar', 'keluarga\Daftar::index', ['as' => 'keluarga.daftar']);
$routes->get('keluarga/logout', 'keluarga\Login::logout', ['as' => 'keluarga.logout']);
