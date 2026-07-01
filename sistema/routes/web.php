<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Página
Route::get('/', [App\Http\Controllers\PaginaController::class, 'index']);
Route::get('/nosotros', [App\Http\Controllers\PaginaController::class, 'nosotros']);
Route::get('/servicios', [App\Http\Controllers\PaginaController::class, 'servicios']);
Route::get('/politicas', [App\Http\Controllers\PaginaController::class, 'politicas']);
Route::get('/contacto', [App\Http\Controllers\PaginaController::class, 'contacto']);
Route::post('/email',  [App\Http\Controllers\PaginaController::class,  'sendMail']);

//Autenticacion
Route::get('login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('login', [App\Http\Controllers\AuthController::class, 'login_post'])->middleware('throttle:limite_email');
Route::post('logout', [App\Http\Controllers\AuthController::class, 'logout']);
Route::post('password', [App\Http\Controllers\AuthController::class, 'password_post']);

//Admin
Route::prefix('admin')->group(function () {

    Route::get('/', [App\Http\Controllers\AdminController::class, 'index']); 
    Route::get('perfil', [App\Http\Controllers\AdminController::class, 'perfil']); 
    
    //MANTENIMIENTO  
    Route::get('mantenimiento/proveedores', [App\Http\Controllers\MantenimientoController::class, 'proveedores'])->middleware('submodulo:PROVEEDORES');
    Route::get('mantenimiento/proveedores/empleados/{id}', [App\Http\Controllers\MantenimientoController::class, 'empleados'])->middleware('submodulo:PROVEEDORES');
    Route::get('mantenimiento/proveedores/sedes/{id}', [App\Http\Controllers\MantenimientoController::class, 'sedes'])->middleware('submodulo:PROVEEDORES');  
    Route::get('mantenimiento/proyectos', [App\Http\Controllers\MantenimientoController::class, 'proyectos'])->middleware('submodulo:PROYECTOS');
    Route::get('mantenimiento/areas', [App\Http\Controllers\MantenimientoController::class, 'areas'])->middleware('submodulo:AREAS');
    Route::get('mantenimiento/categorias', [App\Http\Controllers\MantenimientoController::class, 'categorias'])->middleware('submodulo:CATEGORIAS');
    Route::get('mantenimiento/empresa/sede', [App\Http\Controllers\MantenimientoController::class, 'empresa_sede'])->middleware('submodulo:SEDES');
    Route::get('mantenimiento/empresa/empleados', [App\Http\Controllers\MantenimientoController::class, 'empresa_empleado'])->middleware('submodulo:EMPLEADOS');
    Route::get('mantenimiento/empresa/visitantes', [App\Http\Controllers\MantenimientoController::class, 'visitantes'])->middleware('submodulo:EMPLEADOS');    

    //ACCESOS
    Route::get('accesos/roles', [App\Http\Controllers\AccesosController::class, 'roles'])->middleware('submodulo:ROLES');
    Route::get('accesos/roles/{id}/privilegios', [App\Http\Controllers\AccesosController::class, 'privilegios'])->middleware('submodulo:ROLES');  
    Route::get('accesos/usuarios', [App\Http\Controllers\AccesosController::class, 'usuarios'])->middleware('submodulo:USUARIOS');

    //ACTIVIDADES
    Route::get('actividades/turnos', [App\Http\Controllers\ActividadController::class, 'turnos'])->middleware('submodulo:TURNOS');
    Route::get('actividades/horarios', [App\Http\Controllers\ActividadController::class, 'horarios'])->middleware('submodulo:TURNOS');
    Route::get('actividades/guardias', [App\Http\Controllers\ActividadController::class, 'guardias'])->middleware('submodulo:GUARDIANIAS');
    Route::get('actividades/empleados', [App\Http\Controllers\ActividadController::class, 'empleados'])->middleware('submodulo:PROGRAMACION');
    Route::get('actividades/empleados/programacion', [App\Http\Controllers\ActividadController::class, 'empleados_programacion'])->middleware('submodulo:PROGRAMACION');   
    Route::get('actividades/visitantes', [App\Http\Controllers\ActividadController::class, 'visitante'])->middleware('submodulo:PROGRAMACION');
    Route::get('actividades/visitante/{id}/programacion', [App\Http\Controllers\ActividadController::class, 'visitante_programacion'])->middleware('submodulo:PROGRAMACION');

    Route::get('actividades/horario/comidas', [App\Http\Controllers\ActividadController::class, 'horario_comidas'])->middleware('submodulo:TURNOS');
    
    //ASISTENCIA
    Route::get('asistencia/marcaciones', [App\Http\Controllers\AsistenciaController::class, 'marcaciones'])->middleware('submodulo:MARCACIONES');
    Route::get('asistencia/marcaciones/{id}/detalles', [App\Http\Controllers\AsistenciaController::class, 'marcaciones_detalle'])->middleware('submodulo:MARCACIONES');    
    Route::get('asistencia/marcaciones/exportar', [App\Http\Controllers\Api\MarcacionController::class, 'exportar'])->middleware('submodulo:MARCACIONES');
    Route::get('asistencia/restricciones', [App\Http\Controllers\AsistenciaController::class, 'restricciones'])->middleware('submodulo:RESTRICCIONES');
    Route::get('asistencia/atenciones', [App\Http\Controllers\AsistenciaController::class, 'atenciones'])->middleware('submodulo:ATENCIONES');
    Route::get('asistencia/atenciones/{id}/empleado', [App\Http\Controllers\AsistenciaController::class, 'atenciones_programada'])->middleware('submodulo:ATENCIONES');
        
    //ALIMENTACION
    Route::get('alimentacion/ranchofrio', [App\Http\Controllers\AsistenciaController::class, 'rancho_frio'])->middleware('submodulo:RANCHOFRIO');
    Route::get('alimentacion/ranchofrio/registro', [App\Http\Controllers\AsistenciaController::class, 'rancho_frio_registro'])->middleware('submodulo:RANCHOFRIO');

    //ASIGNACION DE HOSPEDAJE
    Route::get('hospedaje/asignacion', [App\Http\Controllers\ActividadController::class, 'hospedaje_asignacion'])->middleware('submodulo:ASIGNACION');    

    
    //REPORTES
    Route::get('reportes', [App\Http\Controllers\ReporteController::class, 'index'])->middleware('submodulo:REPORTES');
    Route::get('reportes/asistencia', [App\Http\Controllers\ReporteController::class, 'reporte_asistencia'])->middleware('submodulo:REPORTES');       
    Route::get('reportes/servicio/general', [App\Http\Controllers\ReporteController::class, 'reporte_servicio_general'])->middleware('submodulo:REPORTES');  
    Route::get('reportes/servicio/alimentacion', [App\Http\Controllers\ReporteController::class, 'reporte_servicio_alimentacion'])->middleware('submodulo:REPORTES');  
    
    
    //IMPRIMIR
    Route::get('imprimir/empleado/{id}/qr', [App\Http\Controllers\MantenimientoController::class, 'empresa_empleado_print'])->middleware('submodulo:EMPLEADOS');  
    Route::get('imprimir/empleados/qr', [App\Http\Controllers\MantenimientoController::class, 'empresa_print'])->middleware('submodulo:EMPLEADOS');  
    Route::get('imprimir/visitante/{id}/qr', [App\Http\Controllers\MantenimientoController::class, 'empresa_visitante_print'])->middleware('submodulo:EMPLEADOS');  
     
    
});

//stream imagen de marcacion
Route::get('archivo/marcaciones/{id}', [App\Http\Controllers\ArchivoController::class, 'marcaciones_imagen']);

//JSON
Route::prefix('json')->group(function () {

    //PROVEEDOR    
    Route::post('proveedor/listar', [App\Http\Controllers\Api\ProveedorController::class, 'listar']);    
    Route::post('proveedor/nuevo', [App\Http\Controllers\Api\ProveedorController::class, 'nuevo']);
    Route::post('proveedor/{id}/modificar', [App\Http\Controllers\Api\ProveedorController::class, 'modificar']); 
    Route::post('proveedor/{id}/eliminar', [App\Http\Controllers\Api\ProveedorController::class, 'eliminar']); 
    Route::post('proveedor/buscar', [App\Http\Controllers\Api\ProveedorController::class, 'buscar']); 
    Route::post('proveedor/hospedaje/buscar', [App\Http\Controllers\Api\ProveedorController::class, 'buscar_hospedaje']); 
    

    //ROLES    
    Route::post('roles', [App\Http\Controllers\Api\RolController::class, 'listar']);    
    Route::post('roles/nuevo', [App\Http\Controllers\Api\RolController::class, 'nuevo']);
    Route::post('roles/{id}/modificar', [App\Http\Controllers\Api\RolController::class, 'modificar']); 
    Route::post('roles/{id}/eliminar', [App\Http\Controllers\Api\RolController::class, 'eliminar']); 
    Route::post('roles/{id}/privilegios', [App\Http\Controllers\Api\RolController::class, 'privilegios']); 

    //USUARIOS
    Route::post('usuarios', [App\Http\Controllers\Api\UsuarioController::class, 'listar']);    
    Route::post('usuarios/empresa/nuevo', [App\Http\Controllers\Api\UsuarioController::class, 'empresa_nuevo']);
    Route::post('usuarios/proveedor/nuevo', [App\Http\Controllers\Api\UsuarioController::class, 'proveedor_nuevo']);
    Route::post('usuarios/empresa/{id}/modificar', [App\Http\Controllers\Api\UsuarioController::class, 'empresa_modificar']); 
    Route::post('usuarios/proveedor/{id}/modificar', [App\Http\Controllers\Api\UsuarioController::class, 'proveedor_modificar']); 
    Route::post('usuarios/{id}/password', [App\Http\Controllers\Api\UsuarioController::class, 'cambiar_password']); 
      
    //TURNOS    
    Route::post('turnos', [App\Http\Controllers\Api\TurnoController::class, 'listar']);    
    Route::post('turnos/nuevo', [App\Http\Controllers\Api\TurnoController::class, 'nuevo']);
    Route::post('turnos/{id}/modificar', [App\Http\Controllers\Api\TurnoController::class, 'modificar']); 
    Route::post('turnos/{id}/eliminar', [App\Http\Controllers\Api\TurnoController::class, 'eliminar']); 

    //HORARIOS    
    Route::post('horarios', [App\Http\Controllers\Api\HorarioController::class, 'listar']);    
    Route::post('horarios/nuevo', [App\Http\Controllers\Api\HorarioController::class, 'nuevo']);
    Route::post('horarios/{id}/modificar', [App\Http\Controllers\Api\HorarioController::class, 'modificar']); 
    Route::post('horarios/{id}/eliminar', [App\Http\Controllers\Api\HorarioController::class, 'eliminar']); 

    //GUARDIANIAS
    Route::post('guardianias/iniciar', [App\Http\Controllers\Api\GuardianiaController::class, 'iniciar']);
    Route::post('guardianias/programar', [App\Http\Controllers\Api\GuardianiaController::class, 'programar']);

    //GUARDIANIAS PROGRAMACION
    Route::post('guardianias/programacion', [App\Http\Controllers\Api\GuardianiaProgramacionController::class, 'listar']);    
    Route::post('guardianias/programacion/{id}/obtener', [App\Http\Controllers\Api\GuardianiaProgramacionController::class, 'obtener']);    
    Route::post('guardianias/programacion/{id}/reprogramar', [App\Http\Controllers\Api\GuardianiaProgramacionController::class, 'reprogramar']);
        
    //EMPLEADOS PROVEDOR
    Route::post('proveedor/empleados/listar/{id}', [App\Http\Controllers\Api\ProveedorEmpleadoController::class, 'listar']); 
    Route::post('proveedor/empleados/nuevo', [App\Http\Controllers\Api\ProveedorEmpleadoController::class, 'nuevo']); 
    Route::post('proveedor/empleados/{id}/modificar', [App\Http\Controllers\Api\ProveedorEmpleadoController::class, 'modificar']); 
    Route::post('proveedor/empleados/{id}/eliminar', [App\Http\Controllers\Api\ProveedorEmpleadoController::class, 'eliminar']); 
    Route::post('proveedor/empleados/buscar', [App\Http\Controllers\Api\ProveedorEmpleadoController::class, 'buscar']); 
        
    //SEDES PROVEEDOR
    Route::post('proveedor/sede/listar/{id}', [App\Http\Controllers\Api\ProveedorSedeController::class, 'listar']);    
    Route::post('proveedor/sede/nuevo', [App\Http\Controllers\Api\ProveedorSedeController::class, 'nuevo']);
    Route::post('proveedor/sede/{id}/modificar', [App\Http\Controllers\Api\ProveedorSedeController::class, 'modificar']); 
    Route::post('proveedor/sede/{id}/eliminar', [App\Http\Controllers\Api\ProveedorSedeController::class, 'eliminar']); 

    //PROYECTOS
    Route::post('proyectos/listar', [App\Http\Controllers\Api\ProyectoController::class, 'listar']);    
    Route::post('proyectos/nuevo', [App\Http\Controllers\Api\ProyectoController::class, 'nuevo']);
    Route::post('proyectos/{id}/modificar', [App\Http\Controllers\Api\ProyectoController::class, 'modificar']); 
    Route::post('proyectos/{id}/eliminar', [App\Http\Controllers\Api\ProyectoController::class, 'eliminar']);

    //AREAS
    Route::post('areas/listar', [App\Http\Controllers\Api\AreaController::class, 'listar']);    
    Route::post('areas/nuevo', [App\Http\Controllers\Api\AreaController::class, 'nuevo']);
    Route::post('areas/{id}/modificar', [App\Http\Controllers\Api\AreaController::class, 'modificar']); 
    Route::post('areas/{id}/eliminar', [App\Http\Controllers\Api\AreaController::class, 'eliminar']); 

    //AREAS
    Route::post('categorias/listar', [App\Http\Controllers\Api\CategoriaController::class, 'listar']);    
    Route::post('categorias/nuevo', [App\Http\Controllers\Api\CategoriaController::class, 'nuevo']);
    Route::post('categorias/{id}/modificar', [App\Http\Controllers\Api\CategoriaController::class, 'modificar']); 
    Route::post('categorias/{id}/eliminar', [App\Http\Controllers\Api\CategoriaController::class, 'eliminar']); 

    //SEDES EMPRESA
    Route::post('empresa/sede/listar', [App\Http\Controllers\Api\EmpresaSedeController::class, 'listar']);    
    Route::post('empresa/sede/nuevo', [App\Http\Controllers\Api\EmpresaSedeController::class, 'nuevo']);
    Route::post('empresa/sede/{id}/modificar', [App\Http\Controllers\Api\EmpresaSedeController::class, 'modificar']); 
    Route::post('empresa/sede/{id}/eliminar', [App\Http\Controllers\Api\EmpresaSedeController::class, 'eliminar']); 

    //EMPLEADO EMPRESA
    Route::post('empresa/empleado/listar', [App\Http\Controllers\Api\EmpresaEmpleadoController::class, 'listar']);    
    Route::post('empresa/empleado/nuevo', [App\Http\Controllers\Api\EmpresaEmpleadoController::class, 'nuevo']);
    Route::post('empresa/empleado/{id}/modificar', [App\Http\Controllers\Api\EmpresaEmpleadoController::class, 'modificar']); 
    Route::post('empresa/empleado/{id}/eliminar', [App\Http\Controllers\Api\EmpresaEmpleadoController::class, 'eliminar']); 
    Route::post('empresa/empleado/buscar', [App\Http\Controllers\Api\EmpresaEmpleadoController::class, 'buscar']);
    Route::post('empresa/empleado/buscar/detallado', [App\Http\Controllers\Api\EmpresaEmpleadoController::class, 'buscar_detallado']); 
    Route::post('empresa/empleado/buscar/general', [App\Http\Controllers\Api\EmpresaEmpleadoController::class, 'buscar_general']); 
 
    //VISITANTE
    Route::post('visitante/listar', [App\Http\Controllers\Api\VisitanteController::class, 'listar']);    
    Route::post('visitante/nuevo', [App\Http\Controllers\Api\VisitanteController::class, 'nuevo']);
    Route::post('visitante/{id}/modificar', [App\Http\Controllers\Api\VisitanteController::class, 'modificar']); 
    Route::post('visitante/{id}/eliminar', [App\Http\Controllers\Api\VisitanteController::class, 'eliminar']); 

    //PROGRAMACION DE EMPLEADO
    Route::post('programacion/empleado/listar', [App\Http\Controllers\Api\EmpleadoProgramacionController::class, 'listar']);   
    Route::post('programacion/empleado/visualizar', [App\Http\Controllers\Api\EmpleadoProgramacionController::class, 'visualizar']); 
    Route::post('programacion/empleado/nuevo', [App\Http\Controllers\Api\EmpleadoProgramacionController::class, 'nuevo']);
    Route::post('programacion/empleado/{id}/obtener', [App\Http\Controllers\Api\EmpleadoProgramacionController::class, 'obtener']);
    Route::post('programacion/empleado/{id}/reprogramar', [App\Http\Controllers\Api\EmpleadoProgramacionController::class, 'reprogramar']);
    Route::post('programacion/empleado/{id}/eliminar', [App\Http\Controllers\Api\EmpleadoProgramacionController::class, 'eliminar']);
           
    //PROGRAMACION DE VISITANTE
    Route::post('programacion/visitante/listar', [App\Http\Controllers\Api\VisitanteProgramacionController::class, 'listar']); 
    Route::post('programacion/visitante/{id}/visualizar', [App\Http\Controllers\Api\VisitanteProgramacionController::class, 'visualizar']); 
    Route::post('programacion/visitante/nuevo', [App\Http\Controllers\Api\VisitanteProgramacionController::class, 'nuevo']);
    Route::post('programacion/visitante/{id}/obtener', [App\Http\Controllers\Api\VisitanteProgramacionController::class, 'obtener']);
    Route::post('programacion/visitante/{id}/reprogramar', [App\Http\Controllers\Api\VisitanteProgramacionController::class, 'reprogramar']);
    Route::post('programacion/visitante/{id}/eliminar', [App\Http\Controllers\Api\VisitanteProgramacionController::class, 'eliminar']);
    Route::post('programacion/{id}/ultimas', [App\Http\Controllers\Api\EmpleadoProgramacionController::class, 'ultimas']);   

    //BANEOS
    Route::post('baneo/listar', [App\Http\Controllers\Api\BaneoController::class, 'listar']);    
    Route::post('baneo/nuevo', [App\Http\Controllers\Api\BaneoController::class, 'nuevo']);
    Route::post('baneo/{id}/modificar', [App\Http\Controllers\Api\BaneoController::class, 'modificar']); 
    Route::post('baneo/{id}/eliminar', [App\Http\Controllers\Api\BaneoController::class, 'eliminar']); 
    
    //MARCACIONES
    Route::post('marcaciones/listar', [App\Http\Controllers\Api\MarcacionController::class, 'listar']);
    Route::post('marcaciones/nuevo', [App\Http\Controllers\Api\MarcacionController::class, 'nuevo']);
    Route::post('marcaciones/{id}/eliminar', [App\Http\Controllers\Api\MarcacionController::class, 'eliminar']); 
    
    //ASISTENCIA
    Route::post('asistencia/listar', [App\Http\Controllers\Api\AsistenciaController::class, 'listar']);
    Route::post('asistencia/{id}/visualizar', [App\Http\Controllers\Api\AsistenciaController::class, 'visualizar']);
    Route::post('asistencia/nuevo', [App\Http\Controllers\Api\AsistenciaController::class, 'nuevo']);
    Route::post('asistencia/{id}/modificar', [App\Http\Controllers\Api\AsistenciaController::class, 'modificar']);
    Route::post('asistencia/{id}/eliminar', [App\Http\Controllers\Api\AsistenciaController::class, 'eliminar']); 
    Route::post('asistencia/calcular', [App\Http\Controllers\Api\AsistenciaController::class, 'calcular']); 

    //RANCHO FRIO
    Route::post('ranchofrio/empleado/listar', [App\Http\Controllers\Api\RanchoFrioController::class, 'listar']);
    Route::post('ranchofrio/visualizar', [App\Http\Controllers\Api\RanchoFrioController::class, 'visualizar']);
    Route::post('ranchofrio/nuevo', [App\Http\Controllers\Api\RanchoFrioController::class, 'nuevo']);
    Route::post('ranchofrio/{id}/modificar', [App\Http\Controllers\Api\RanchoFrioController::class, 'modificar']);
    Route::post('ranchofrio/{id}/eliminar', [App\Http\Controllers\Api\RanchoFrioController::class, 'eliminar']); 
    
    //HOSPEDAJE DE EMPLEADOS
    Route::post('hospedaje/empleado/listar', [App\Http\Controllers\Api\EmpleadoHospedajeController::class, 'listar']);
    Route::post('hospedaje/empleado/nuevo', [App\Http\Controllers\Api\EmpleadoHospedajeController::class, 'nuevo']);
    Route::post('hospedaje/empleado/{id}/eliminar', [App\Http\Controllers\Api\EmpleadoHospedajeController::class, 'eliminar']);    

});

Route::prefix('programador')->group(function () {
    Route::get('clean/old', [App\Http\Controllers\ProgramadorController::class, 'clean_old']);
    Route::get('generate/link', [App\Http\Controllers\ProgramadorController::class, 'generate_link']);
    Route::get('refresh', [App\Http\Controllers\ProgramadorController::class, 'refresh']);        
});
