<?php
namespace Config;

use CodeIgniter\Config\BaseService;
use CodeIgniter\Config\Routes as BaseRoutes;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes = Services::routes();
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('Verification');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Verification::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout', ['filter' => 'auth']);
$routes->get('health', 'System::health');
$routes->get('verify', 'Verification::index');
$routes->post('verify', 'Verification::check');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('account/password', 'Account::password');
    $routes->post('account/password', 'Account::updatePassword');
    $routes->get('certificates', 'Certificate::index');
    $routes->get('certificates/new', 'Certificate::new');
    $routes->post('certificates', 'Certificate::create');
    $routes->get('certificates/(:num)', 'Certificate::show/$1');
    $routes->post('certificates/(:num)/revoke', 'Certificate::revoke/$1', ['filter' => 'admin']);
});
