<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try{
             if(Schema::hasTable('settings')){
            View::share('setting',Setting::firstOrCreate([],[
                'shop_name'=>'Dapur Rasa',
                'whatsapp_number'=>'6281234567890',
            ]));
          }
        } catch(\Throwable $e){
            
        }
    }
}
