<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\CitaMedicaController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function () {
    Route::get('/buscar-persona/{cedula}', [PersonaController::class, 'buscar']);
});

// Vista login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Vista Administrador
Route::get('/administrador/create', [AdministradorController::class, 'create'])->name('administrador.create')->middleware('auth');
Route::post('/Administrador/register/', [AdministradorController::class, 'store'])->name('administrador.store')->middleware('auth');
Route::get('/dashboardAdmin', [AdministradorController::class, 'index'])->name('dashboard.admin')->middleware('auth');
Route::get('/administradores/', [AdministradorController::class, 'listar'])->name('administrador.listar')->middleware('auth');
Route::get('/administrador/{id}/edit', [AdministradorController::class, 'edit'])->name('administrador.edit')->middleware('auth');
Route::put('/administrador/{id}', [AdministradorController::class, 'update'])->name('administrador.update')->middleware('auth');
Route::delete('/administrador/{id}', [AdministradorController::class, 'destroy'])->name('administrador.destroy');

// Vista Medicamentos
Route::get('/medicamentos/', [MedicamentoController::class, 'index'])->name('medicamento.index')->middleware('auth');
Route::get('/medicamento/create', [MedicamentoController::class, 'create'])->name('medicamento.create')->middleware('auth');
Route::post('/medicamento/register/', [MedicamentoController::class, 'store'])->name('medicamento.store')->middleware('auth');
Route::get('/medicamento/{id}/edit', [MedicamentoController::class, 'edit'])->name('medicamento.edit')->middleware('auth');
Route::put('/medicamento/{id}', [MedicamentoController::class, 'update'])->name('medicamento.update')->middleware('auth');
Route::delete('/medicamento/{id}', [MedicamentoController::class, 'destroy'])->name('medicamento.destroy');

// Vista Doctor
Route::get('/doctores/', [DoctorController::class, 'index'])->name('doctor.index')->middleware('auth');
Route::get('/doctor/create', [DoctorController::class, 'create'])->name('doctor.create')->middleware('auth');
Route::post('/doctor/register/', [DoctorController::class, 'store'])->name('doctor.store')->middleware('auth');
Route::get('/doctor/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctor.edit')->middleware('auth');
Route::put('/doctor/{id}', [DoctorController::class, 'update'])->name('doctor.update')->middleware('auth');
Route::delete('/doctor/{id}', [DoctorController::class, 'destroy'])->name('doctor.destroy');

// Vista registro paciente
Route::get('/paciente/', [PacienteController::class, 'index'])->name('paciente.index')->middleware('auth');
Route::get('/paciente/create', [PacienteController::class, 'index'])->name('paciente.create')->middleware('auth');
Route::post('/register', [PacienteController::class, 'store'])->name('paciente.store');
Route::get('/paciente/{persona_id}/edit', [PacienteController::class, 'edit'])->name('paciente.edit');
Route::put('/paciente/{id}', [PacienteController::class, 'update'])->name('paciente.update');

// Vistas Cita Medica
Route::get('/citasmedicas/', [CitaMedicaController::class, 'index'])->name('cita_medica.index')->middleware('auth');
Route::get('/cita/create', [CitaMedicaController::class, 'create'])->name('cita_medica.create')->middleware('auth');
Route::post('/cita/store', [CitaMedicaController::class, 'store'])->name('cita_medica.store')->middleware('auth');