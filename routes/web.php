<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\TestimonialController as PublicTestimonialController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Public\OrderController as PublicOrderController;
use App\Models\Menu;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\Testimonial;

/*
|--------------------------------------------------------------------------
| Web Routes — Sisi Publik (Pengunjung & Pelanggan UMKM)
|--------------------------------------------------------------------------
| Seluruh frontend publik menggunakan template modern Hopewell (Bootstrap 5)
| yang disesuaikan untuk kebutuhan kuliner & profil UMKM.
*/

Route::get('/', function () {
    $featuredMenus= Menu::with('category')
    ->where('is_available', true)
    ->where('is_featured',true)
    ->latest()
    ->take(6)->get();

    if($featuredMenus->isEmpty()){
        $featuredMenus = Menu::with('category')
        ->where('is_available', true)
        ->latest()
        ->take(6)->get();
    }

    $testimonials= Testimonial::where('is_published',true)
        ->latest()
        ->take(3)
        ->get();

    $galleries= Gallery::latest()->take(6)->get();

    $articles= Article::where('status','published')
    ->latest()
    ->take(3)
    ->get();



    return view('public.home', compact('featuredMenus','testimonials','galleries','articles'));
})->name('public.home');

Route::get('/menu', function () {
    $menus=Menu::with('category')->where('is_available', true)->latest()->get();
    return view('public.menu.index', compact('menus'));
})->name('public.menu.index');

Route::get('/artikel', function () {
    $articles=Article::where('status', 'published')->latest()->get();
    return view('public.articles.index', compact('articles'));
})->name('public.articles.index');

Route::get('/artikel/{slug}', function ($slug) {
    $article=Article::where('slug', $slug)->firstOrFail();
    return view('public.articles.show',compact('article'));
})->name('public.articles.show');

Route::get('/gallery', function () {
    $galleries= Gallery::latest()->get();
    return view('public.gallery.index', compact('galleries'));
})->name('public.gallery.index');

Route::get('/contact', function () {
    return view('public.contact.index');
})->name('public.contact.index');

Route::post('/contact',[ContactController::class , 'store'])->name('public.contact.store');

Route::post('/testimonial',[PublicTestimonialController::class,'store'])->name('public.testimonial.store');

Route::post('/order', [PublicOrderController::class,'store'])->name('public.order.store');

Route::get('/faq', function () {
    return view('public.faq.index');
})->name('public.faq.index');

Route::get('/login', function () {
    return view('public.auth.login');
})->name('public.login');

Route::get('/register', function () {
    return view('public.auth.register');
})->name('public.register');

Route::get('/forgot-password', function () {
    return view('public.auth.forgot-password');
})->name('public.forgot-password');

Route::get('/akun/pesanan', function () {
    return view('public.account.orders');
})->name('public.account.orders');


/*
|--------------------------------------------------------------------------
| Web Routes — Sisi Admin CMS (Pengelola UMKM)
|--------------------------------------------------------------------------
| Seluruh frontend admin menggunakan template Skydash dengan tata kelola
| katalog hidangan, pesanan, kontak, galeri, ulasan, dan pengaturan profil.
*/

Route::prefix('admin')->name('admin.')->group(function (){

    Route::get('/login', [AuthController::class, 'showLoginForm'
    ])->name('login');

    Route::post('/login', [AuthController::class, 'login'
    ])->name('login.post');

    Route::match(['get','post'], '/logout', [AuthController::class, 'logout'
    ])->name('logout');

    Route::get('/forgot-password',function (){
        return view('admin.auth.forgot-password');
    })->name('forgot-password');

    Route::middleware('auth')->group(function(){


        Route::get('/dashboard', function(){
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('categories',CategoryController::class);

        Route::resource('menus',
        MenuController::class);

        Route::resource('orders', OrderController::class);

        Route::resource('messages',MessageController::class);

        Route::resource('articles', ArticleController::class);

        Route::resource('galleries', GalleryController::class);

        Route::resource('testimonials',TestimonialController::class);

        Route::get('/settings',[SettingController::class , 'index'
        ])->name('settings.index');

        Route::put('/settings',[SettingController::class , 'update'
        ])->name('settings.update');
    });
});
