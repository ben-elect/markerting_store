<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClothesController;
use App\Http\Controllers\ElectronicsController;
use App\Http\Controllers\KetchensController;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

Route::get('/', function () {
    Cache::increment('analytics.visits');
    Cache::increment('analytics.page.home');
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');
Route::get('/settings', [SettingsController::class, 'index'])->middleware('auth')->name('settings');
Route::put('/settings', [SettingsController::class, 'update'])->middleware('auth')->name('settings.update');
Route::post('/settings/password', [SettingsController::class, 'password'])->middleware('auth')->name('settings.password');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::put('/cart', [CartController::class, 'update'])->name('cart.update');
Route::get('/login', function () {
    Cache::increment('analytics.page.login');
    return view('login');
})->name('login');
Route::get('/register', function () {
    Cache::increment('analytics.page.register');
    return view('register');
})->name('register');


Route::get('/products', function () {
    Cache::increment('analytics.page.products');
    $products = Products::all();
    return view('products.index', compact('products'));
})->name('products.index');
Route::get('/product/{id}', function ($id) {
    Cache::increment('analytics.page.product');
    Cache::increment("analytics.product.{$id}.clicks");
    $product = Products::findOrFail($id);
    return view('products.product', compact('product'));
})->name('product');
Route::get('/product/{product}/edit', [ProductsController::class, 'edit'])->name('product.edit');

Route::get('/analytics', function () {
    $visitors = Cache::get('analytics.visits', 0);
    $pageViews = [
        'Home' => Cache::get('analytics.page.home', 0),
        'Products' => Cache::get('analytics.page.products', 0),
        'Product Detail' => Cache::get('analytics.page.product', 0),
        'Cart' => Cache::get('analytics.page.cart', 0),
        'Login' => Cache::get('analytics.page.login', 0),
        'Register' => Cache::get('analytics.page.register', 0),
    ];

    $products = Products::all()->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'clicks' => Cache::get("analytics.product.{$product->id}.clicks", 0),
            'added_to_cart' => Cache::get("analytics.product.{$product->id}.added_to_cart", 0),
        ];
    });

    $topClicked = $products->sortByDesc('clicks')->take(5);
    $topAdded = $products->sortByDesc('added_to_cart')->take(5);
    $cartAdds = Cache::get('analytics.cart.adds', 0);

    return view('products.analytics', compact('visitors', 'pageViews', 'topClicked', 'topAdded', 'cartAdds'));
})->middleware('auth')->name('analytics');





// Route::resource('food', FoodController::class);
Route::get('/food', [FoodController::class , 'index'])->name('food.index');
Route::get('/food/admin', [FoodController::class , 'admin_index'])->name('food.admin.index');
Route::get('/food/create', [FoodController::class, 'create'])->middleware('auth')->name('food.create');
Route::post('/food', [FoodController::class, 'store'])->middleware('auth')->name('food.store');
Route::get('/food/{food}', [FoodController::class, 'show'])->name('food.show');
Route::get('/food/{food}/edit', [FoodController::class, 'edit'])->middleware('auth')->name('food.edit');
Route::put('/food/{food}', [FoodController::class, 'update'])->middleware('auth')->name('food.update');
Route::delete('/food/{food}', [FoodController::class, 'destroy'])->middleware('auth')->name('food.destroy');




// Route::resource('clothes', ClothesController::class);
Route::get('/clothes', [ClothesController::class , 'index'])->name('clothes.index');
Route::get('/clothes/admin', [ClothesController::class , 'admin_index'])->name('clothes.admin.index');
Route::get('/clothes/create', [ClothesController::class, 'create'])->name('clothes.create');
Route::post('/clothes', [ClothesController::class, 'store'])->name('clothes.store');
Route::get('/clothes/{clothe}', [ClothesController::class, 'show'])->name('clothes.show');
Route::get('/clothes/{clothe}/edit', [ClothesController::class, 'edit'])->name('clothes.edit');
Route::put('/clothes/{clothe}', [ClothesController::class, 'update'])->name('clothes.update');
Route::delete('/clothes/{clothe}', [ClothesController::class, 'destroy'])->name('clothes.destroy');


// Route::resource('electronics', ElectronicsController::class);
Route::get('/electronics', [ElectronicsController::class , 'index'])->name('electronics.index');
Route::get('/electronics/admin', [ElectronicsController::class , 'admin_index'])->name('electronics.admin.index');
Route::get('/electronics/create', [ElectronicsController::class, 'create'])->name('electronics.create');
Route::post('/electronics', [ElectronicsController::class   , 'store'])->name('electronics.store');
Route::get('/electronics/{electronic}', [ElectronicsController::class, 'show'])->name('electronics.show');
Route::get('/electronics/{electronic}/edit', [ElectronicsController ::class, 'edit'])->name('electronics.edit');
Route::put('/electronics/{electronic}', [ElectronicsController ::class, 'update'])->name('electronics.update');
Route::delete('/electronics/{electronic}', [ElectronicsController ::class, 'destroy'])->name('electronics.destroy');    


// Route::resource('ketchens', KetchensController::class);
Route::get('/ketchens', [KetchensController::class , 'index'])->name('ketchens.index');
Route::get('/ketchens/admin', [KetchensController::class , 'admin_index'])->name('ketchens.admin.index');
Route::get('/ketchens/create', [KetchensController::class, 'create'])->name('ketchens.create');
Route::post('/ketchens', [KetchensController::class, 'store'])->name('ketchens.store');             
Route::get('/ketchens/{ketchen}', [KetchensController::class, 'show'])->name('ketchens.show');
Route::get('/ketchens/{ketchen}/edit', [KetchensController::class, 'edit'])->name('ketchens.edit');
Route::put('/ketchens/{ketchen}', [KetchensController::class, 'update'])->name('ketchens.update');
Route::delete('/ketchens/{ketchen}', [KetchensController::class, 'destroy'])->name('ketchens.destroy'); 










//post route
Route::post('/register', [UserController::class, 'store'])->name('register.store');
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect('/dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput($request->only('email'));
});
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::post('/product/{product}/update', [ProductsController::class, 'update'])->name('product.update');

