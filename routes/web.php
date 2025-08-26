<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AgenteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ViagensController;
Route::get('/', function () {
    return view('welcomePage');
})->name('welcome-Page');
// autenticação de Usuário
route::get('/Login Screen',[LoginController::class,'index'])->name('login');
route::post('/Login',[LoginController::class,'Attempt'])->name('login.attempt');

route::middleware('auth')->group(function(){
 //Agents route list
route::get('/Dashboard',[AgenteController::class,'index'])->name('Agente-dashboard');  
route::get('/Agente logout',[AgenteController::class,'out'])->name('Agente-logout');  
route::get('/Gestão de Passageiros',[AgenteController::class,'userManager'])->name('userMangement'); 
route::get('/Gestão de viagens',[AgenteController::class,'viagensManager'])->name('viagensManagement');   
//users routes client
route::get('/index',[UserController::class,'index'])->name('index');
route::get('/cadastrar',[UserController::class,'create'])->name('create-User');
route::post('/cadastrando',[UserController::class,'store'])->name('store-user');
route::get('/informação do Passageiro/{user}',[UserController::class,'show'])->name('show-user');
route::get('/Formulário de Edição de Passageiro/{user}',[UserController::class,'edit'])->name('editar-user');
route::put('/Editar Passageiro/{user}',[UserController::class,'Update'])->name('update-user');
route::delete('/Excluir Passageiro/{user}',[UserController::class,'destroy'])->name('delete-user');
//viagens route

// Listar todas as viagens
Route::get('/viagens', [ViagensController::class, 'index'])->name('index-viagens');
Route::get('/cadastrar-viagem', [ViagensController::class, 'create'])->name('create-viagem');
Route::post('/cadastrando-viagem', [ViagensController::class, 'store'])->name('store-viagem');
Route::get('/informacao-da-viagem/{viagem}', [ViagensController::class, 'show'])->name('show-viagem');
Route::get('/formulario-de-edicao-de-viagem/{viagem}', [ViagensController::class, 'edit'])->name('editar-viagem');
Route::put('/editar-viagem/{viagem}', [ViagensController::class, 'update'])->name('update-viagem');
Route::delete('/excluir-viagem/{viagem}', [ViagensController::class, 'destroy'])->name('delete-viagem');
});