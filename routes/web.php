<?php


use App\Http\Controllers\ReceitaController;
use App\Http\Controllers\DespesaController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartaoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmergencyReserveController;
use App\Http\Controllers\FaturaController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\MetaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('app.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';



/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS (AUTH)
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    return view('auth.login');

})->name('login');
/*
|--------------------------------------------------------------------------
| ROTAS PROTEGIDAS (APP)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('app')
    ->name('app.')
    ->group(function () {

        // 📊 DASHBOARD
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // 💰 RECEITAS
        Route::resource('receitas', ReceitaController::class)->except(['show']);

        // 💸 DESPESAS
        Route::resource('despesas', DespesaController::class)->except(['show']);

        // 📂 CATEGORIAS
        Route::resource('categories', CategoryController::class)->except(['show']);

        // 💳 CARTÕES
        Route::resource('cartaos', CartaoController::class)->except(['show']);
        // Investimentos
        Route::resource('investments', InvestmentController::class)->except(['show']);
        // Reservas
        Route::get('reserva', [EmergencyReserveController::class, 'index'])->name('reserva.index');
        

        Route::post('/fatura/import', [FaturaController::class, 'import'])
            ->name('fatura.import');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/recorrencias', [DespesaController::class, 'recorrencias'])->name('recorrencias.index');

        Route::resource('metas', MetaController::class);
    });
