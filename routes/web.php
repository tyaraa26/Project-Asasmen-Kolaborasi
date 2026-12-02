
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Game;
use App\Models\Category;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\CategoryController;

// ==========================================
// HOME + SEARCH + FILTER KATEGORI
// ==========================================

Route::get('/', function () {
    $search = trim(request('search', ''));
    $categoryId = request('category', '');

    $games = Game::with('category')
        ->when($search !== '', function ($query) use ($search) {
            $searchWithHyphen = str_replace(' ', '-', $search);
            $searchWithSpace = str_replace('-', ' ', $search);

            $query->where(function ($q) use (
                $search,
                $searchWithHyphen,
                $searchWithSpace
            ) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('title', 'like', '%' . $searchWithHyphen . '%')
                  ->orWhere('title', 'like', '%' . $searchWithSpace . '%');
            });
        })
        ->when($categoryId !== '', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->get();

    $categories = Category::all();

    $featuredGame = Game::with('category')
        ->where('title', 'like', '%DUSAT-OUT%')
        ->first();

    return view('welcome', compact(
        'games',
        'search',
        'categoryId',
        'categories',
        'featuredGame'
    ));
});


// ==========================================
// TENTANG KAMI
// ==========================================

Route::get('/about', function () {
    return view('about');
})->name('about');


// ==========================================
// DETAIL GAME DINAMIS (ID ATAU SLUG)
// ==========================================

Route::get('/game/{game}', function ($game) {
    $gameData = Game::with('category')
        ->where('id', $game)
        ->orWhereRaw(
            'LOWER(REPLACE(title, " ", "-")) = ?',
            [strtolower($game)]
        )
        ->firstOrFail();

    return view('game-detail', ['game' => $gameData]);
})->name('game.detail');


// ==========================================
// AUTHENTICATION
// ==========================================

// Halaman Login
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

// Proses Login
Route::post('/login', [AuthController::class, 'storeLogin'])
    ->name('login.process');

// Halaman Register
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

// Proses Register
Route::post('/register', [AuthController::class, 'storeRegister'])
    ->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// ADMIN (KHUSUS ADMIN)
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/', function () {
            $totalGames = Game::count();
            $totalCategories = Category::count();

            return view('admin.dashboard', compact(
                'totalGames',
                'totalCategories'
            ));
        })->name('dashboard');

        // CRUD Game
        Route::resource('games', GameController::class);

        // CRUD Category
        Route::resource('categories', CategoryController::class);

        // Halaman Pelaporan
        Route::get('/reports', function () {
            $totalGames = Game::count();
            $totalCategories = Category::count();

            $categories = Category::withCount('games')->get();
            $games = Game::with('category')->get();

            return view('admin.reports', compact(
                'totalGames',
                'totalCategories',
                'categories',
                'games'
            ));
        })->name('reports');

    });
