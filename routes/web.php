<?php

declare(strict_types=1);

use App\Presentation\Controllers\HomeController;
use App\Presentation\Controllers\AuthController;
use App\Presentation\Controllers\PropietarioController;
use App\Presentation\Controllers\TaxiController;
use App\Presentation\Controllers\ConductorController;
use App\Presentation\Controllers\UsuarioController;
use App\Presentation\Controllers\PerfilController;
use App\Presentation\Controllers\ReporteController;
use App\Presentation\Controllers\AuditLogController;
use App\Presentation\Controllers\TurnoController;
use Core\RouteGuard;

/** @var \Core\Router $router */

$router->get('/login', [AuthController::class, 'showLogin'], RouteGuard::Guest);
$router->post('/login', [AuthController::class, 'login'], RouteGuard::Guest);
$router->post('/logout', [AuthController::class, 'logout'], RouteGuard::Guest);
$router->get('/', [HomeController::class, 'index'], RouteGuard::Auth);
$router->get('/propietarios', [PropietarioController::class, 'index'], RouteGuard::Admin);
$router->get('/propietarios/crear', [PropietarioController::class, 'create'], RouteGuard::Admin);
$router->post('/propietarios/crear', [PropietarioController::class, 'store'], RouteGuard::Admin);
$router->get('/propietarios/editar', [PropietarioController::class, 'edit'], RouteGuard::Admin);
$router->post('/propietarios/editar', [PropietarioController::class, 'update'], RouteGuard::Admin);
$router->post('/propietarios/eliminar', [PropietarioController::class, 'destroy'], RouteGuard::Admin);
$router->get('/taxis', [TaxiController::class, 'index'], RouteGuard::Admin);
$router->get('/taxis/crear', [TaxiController::class, 'create'], RouteGuard::Admin);
$router->post('/taxis/crear', [TaxiController::class, 'store'], RouteGuard::Admin);
$router->get('/taxis/editar', [TaxiController::class, 'edit'], RouteGuard::Admin);
$router->post('/taxis/editar', [TaxiController::class, 'update'], RouteGuard::Admin);
$router->post('/taxis/eliminar', [TaxiController::class, 'destroy'], RouteGuard::Admin);
$router->get('/conductores', [ConductorController::class, 'index'], RouteGuard::Admin);
$router->get('/conductores/crear', [ConductorController::class, 'create'], RouteGuard::Admin);
$router->post('/conductores/crear', [ConductorController::class, 'store'], RouteGuard::Admin);
$router->get('/conductores/editar', [ConductorController::class, 'edit'], RouteGuard::Admin);
$router->post('/conductores/editar', [ConductorController::class, 'update'], RouteGuard::Admin);
$router->post('/conductores/eliminar', [ConductorController::class, 'destroy'], RouteGuard::Admin);
$router->get('/usuarios', [UsuarioController::class, 'index'], RouteGuard::Admin);
$router->get('/usuarios/crear', [UsuarioController::class, 'create'], RouteGuard::Admin);
$router->post('/usuarios/crear', [UsuarioController::class, 'store'], RouteGuard::Admin);
$router->get('/usuarios/editar', [UsuarioController::class, 'edit'], RouteGuard::Admin);
$router->post('/usuarios/editar', [UsuarioController::class, 'update'], RouteGuard::Admin);
$router->post('/usuarios/eliminar', [UsuarioController::class, 'destroy'], RouteGuard::Admin);
$router->get('/perfil', [PerfilController::class, 'index'], RouteGuard::Auth);
$router->post('/perfil/informacion', [PerfilController::class, 'updateProfile'], RouteGuard::Auth);
$router->post('/perfil/clave', [PerfilController::class, 'updatePassword'], RouteGuard::Auth);
$router->get('/reportes', [ReporteController::class, 'index'], RouteGuard::Admin);
$router->get('/audit-log', [AuditLogController::class, 'index'], RouteGuard::Admin);
$router->get('/turnos',           [TurnoController::class, 'index'], RouteGuard::Admin);
$router->get('/turnos/crear',     [TurnoController::class, 'create'], RouteGuard::Admin);
$router->post('/turnos/crear',    [TurnoController::class, 'store'], RouteGuard::Admin);
$router->get('/turnos/editar',    [TurnoController::class, 'edit'], RouteGuard::Admin);
$router->post('/turnos/editar',   [TurnoController::class, 'update'], RouteGuard::Admin);
$router->post('/turnos/eliminar', [TurnoController::class, 'destroy'], RouteGuard::Admin);
