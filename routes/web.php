<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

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

\Illuminate\Support\Facades\Auth::routes(['register' => false]);
Route::get('/', function () {
    return view('welcome');
});


   // Custom Auth
   Route::get('/login',[LoginController::class,'show_login_form'])->name('login');
   Route::post('/login',[LoginController::class,'login'])->name('login.store');
   
 // Route::get('/register',[LoginController::class,'show_signup_form'])->name('register');
  //Route::post('/regis',[LoginController::class,'process_signup'])->name('register.store');
   
   Route::get('/logout',[LoginController::class,'logout'])->name('logout');
   //Auth::routes();

Route::middleware(['checkroute','IsAdmin','auth'])->group(function()
{
    Route::get('select', [App\Http\Controllers\TestSelectController::class,'create'])->name('testSelect');
    Route::post('store', [App\Http\Controllers\TestSelectController::class,'store'])->name('store.select');


    
    Route::get('admin/edit', [App\Http\Controllers\AdminController::class,'edit'])->name('admin.edit');
    Route::post('admin/update/{uuid}', [App\Http\Controllers\AdminController::class,'update'])->name('admin.update');

Route::get('/test', [DashboardController::class, 'index'])->name('Admin-Panel');
Route::get('/404', [DashboardController::class, 'notFound'])->name('404');
Route::get('/500', [DashboardController::class, 'serverError'])->name('500');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('add/city', [App\Http\Controllers\CityController ::class,'create'])->name('city.create');
Route::post('city/store', [App\Http\Controllers\CityController::class,'store'])->name('city.store');
Route::get('city/show',[App\Http\Controllers\CityController ::class,'index'])->name('city.show');
Route::get('city/edit/{uuid}', [App\Http\Controllers\CityController::class,'edit'])->name('city.edit');
Route::post('city/update/{uuid}', [App\Http\Controllers\CityController::class,'update'])->name('city.update');
Route::get('city/delete/{uuid}', [App\Http\Controllers\CityController ::class,'delete'])->name('city.delete');
Route::post('city/destroy/{uuid}', [App\Http\Controllers\CityController ::class,'destroy'])->name('destroy.city');
Route::get('city/trashed', [App\Http\Controllers\CityController ::class,'trashed'])->name('trashed.city');
Route::get('city/restore/{uuid}', [App\Http\Controllers\CityController ::class,'restore'])->name('restore.city');

Route::get('add/area', [App\Http\Controllers\AreaController ::class,'create'])->name('area.create');
Route::post('area/store', [App\Http\Controllers\AreaController::class,'store'])->name('area.store');
Route::get('area/show',[App\Http\Controllers\AreaController ::class,'index'])->name('area.show');
Route::get('area/edit/{uuid}', [App\Http\Controllers\AreaController::class,'edit'])->name('area.edit');
Route::post('area/update/{uuid}', [App\Http\Controllers\AreaController::class,'update'])->name('area.update');
Route::get('area/delete/{uuid}', [App\Http\Controllers\AreaController ::class,'delete'])->name('area.delete');
Route::post('area/destroy/{uuid}', [App\Http\Controllers\AreaController ::class,'destroy'])->name('destroy.area');
Route::get('area/trashed', [App\Http\Controllers\AreaController ::class,'trashed'])->name('trashed.area');
Route::get('area/restore/{uuid}', [App\Http\Controllers\AreaController ::class,'restore'])->name('restore.area');


Route::get('add/delivery', [App\Http\Controllers\DeliveryController ::class,'create'])->name('delivery.create');
Route::post('delivery/store', [App\Http\Controllers\DeliveryController::class,'store'])->name('delivery.store');
Route::get('delivery/show',[App\Http\Controllers\DeliveryController ::class,'index'])->name('delivery.show');
Route::get('delivery/edit/{uuid}', [App\Http\Controllers\DeliveryController::class,'edit'])->name('delivery.edit');
Route::post('delivery/update/{uuid}', [App\Http\Controllers\DeliveryController::class,'update'])->name('delivery.update');
Route::get('delivery/delete/{uuid}', [App\Http\Controllers\DeliveryController ::class,'delete'])->name('delivery.delete');
Route::post('delivery/destroy/{uuid}', [App\Http\Controllers\DeliveryController ::class,'destroy'])->name('destroy.delivery');
Route::get('delivery/trashed', [App\Http\Controllers\DeliveryController ::class,'trashed'])->name('trashed.delivery');
Route::get('delivery/restore/{uuid}', [App\Http\Controllers\DeliveryController ::class,'restore'])->name('restore.delivery');


Route::post('monitor/search',[App\Http\Controllers\MonitorController ::class,'sear'])->name('monitor.sear');
Route::get('add/monitor', [App\Http\Controllers\MonitorController ::class,'create'])->name('monitor.create');
Route::post('monitor/store', [App\Http\Controllers\MonitorController::class,'store'])->name('monitor.store');
Route::get('monitor/show',[App\Http\Controllers\MonitorController ::class,'index'])->name('monitor.show');
Route::get('monitor/edit/{uuid}', [App\Http\Controllers\MonitorController::class,'edit'])->name('monitor.edit');
Route::post('monitor/update/{uuid}', [App\Http\Controllers\MonitorController::class,'update'])->name('monitor.update');
Route::get('monitor/delete/{uuid}', [App\Http\Controllers\MonitorController ::class,'delete'])->name('monitor.delete');
Route::post('monitor/destroy/{uuid}', [App\Http\Controllers\MonitorController ::class,'destroy'])->name('destroy.monitor');
Route::get('monitor/trashed', [App\Http\Controllers\MonitorController ::class,'trashed'])->name('trashed.monitor');
Route::get('monitor/restore/{uuid}', [App\Http\Controllers\MonitorController ::class,'restore'])->name('restore.monitor');

Route::get('add/package', [App\Http\Controllers\PackageController ::class,'create'])->name('package.create');
Route::post('package/store', [App\Http\Controllers\PackageController::class,'store'])->name('package.store');
Route::get('package/show',[App\Http\Controllers\PackageController ::class,'index'])->name('package.show');
Route::get('package/edit/{uuid}', [App\Http\Controllers\PackageController::class,'edit'])->name('package.edit');
Route::post('package/update/{uuid}', [App\Http\Controllers\PackageController::class,'update'])->name('package.update');
Route::get('package/delete/{uuid}', [App\Http\Controllers\PackageController ::class,'delete'])->name('package.delete');
Route::post('package/destroy/{uuid}', [App\Http\Controllers\PackageController ::class,'destroy'])->name('destroy.package');
Route::get('package/trashed', [App\Http\Controllers\PackageController ::class,'trashed'])->name('trashed.package');
Route::get('package/restore/{uuid}', [App\Http\Controllers\PackageController ::class,'restore'])->name('restore.package');


//Route::get('add/setting', [App\Http\Controllers\SettingController ::class,'create'])->name('setting.create');
//Route::post('setting/store', [App\Http\Controllers\SettingController::class,'store'])->name('setting.store');
Route::get('setting/show',[App\Http\Controllers\SettingController ::class,'index'])->name('setting.show');
Route::get('setting/edit/{uuid}', [App\Http\Controllers\SettingController::class,'edit'])->name('setting.edit');
Route::post('setting/update/{uuid}', [App\Http\Controllers\SettingController::class,'update'])->name('setting.update');
//Route::get('setting/delete/{id}', [App\Http\Controllers\SettingController ::class,'delete'])->name('setting.delete');
//Route::post('setting/destroy/{id}', [App\Http\Controllers\SettingController ::class,'destroy'])->name('destroy.setting');
//Route::get('setting/trashed', [App\Http\Controllers\SettingController ::class,'trashed'])->name('trashed.setting');
//Route::get('setting/restore/{id}', [App\Http\Controllers\SettingController ::class,'restore'])->name('restore.setting');


Route::get('add/order', [App\Http\Controllers\OrderController ::class,'create'])->name('order.create');
Route::post('order/store', [App\Http\Controllers\OrderController::class,'store'])->name('order.store');
Route::get('order/show',[App\Http\Controllers\OrderController ::class,'index'])->name('order.show');
Route::get('order/edit/{uuid}', [App\Http\Controllers\OrderController::class,'edit'])->name('order.edit');
Route::post('order/update/{uuid}', [App\Http\Controllers\OrderController::class,'update'])->name('order.update');
Route::get('order/delete/{uuid}', [App\Http\Controllers\OrderController ::class,'delete'])->name('order.delete');
Route::post('order/destroy/{uuid}', [App\Http\Controllers\OrderController ::class,'destroy'])->name('destroy.order');
Route::get('order/trashed', [App\Http\Controllers\OrderController ::class,'trashed'])->name('trashed.order');
Route::get('order/restore/{uuid}', [App\Http\Controllers\OrderController ::class,'restore'])->name('restore.order');



//Route::get('add/work_time', [App\Http\Controllers\Work_timeController ::class,'create'])->name('work_time.create');
//Route::post('work_time/store', [App\Http\Controllers\Work_timeController::class,'store'])->name('work_time.store');
Route::get('work_time/show',[App\Http\Controllers\Work_timeController ::class,'index'])->name('work_time.show');
Route::get('work_time/edit/{uuid}', [App\Http\Controllers\Work_timeController::class,'edit'])->name('work_time.edit');
Route::post('work_time/update/{uuid}', [App\Http\Controllers\Work_timeController::class,'update'])->name('work_time.update');
//Route::get('work_time/delete/{id}', [App\Http\Controllers\Work_timeController ::class,'delete'])->name('work_time.delete');
//Route::post('work_time/destroy/{id}', [App\Http\Controllers\Work_timeController ::class,'destroy'])->name('destroy.work_time');
//Route::get('work_time/trashed', [App\Http\Controllers\Work_timeController ::class,'trashed'])->name('trashed.work_time');
//Route::get('work_time/restore/{id}', [App\Http\Controllers\Work_timeController ::class,'restore'])->name('restore.work_time');

//Route::get('add/rate_service', [App\Http\Controllers\Rate_serviceController ::class,'create'])->name('rate_service.create');
//Route::post('rate_service/store', [App\Http\Controllers\Rate_serviceController::class,'store'])->name('rate_service.store');
Route::get('rate_service/show',[App\Http\Controllers\Rate_serviceController ::class,'index'])->name('rate_service.show');
Route::get('rate_service/edit/{uuid}', [App\Http\Controllers\Rate_serviceController::class,'edit'])->name('rate_service.edit');
Route::post('rate_service/update/{uuid}', [App\Http\Controllers\Rate_serviceController::class,'update'])->name('rate_service.update');
Route::get('rate_service/delete/{uuid}', [App\Http\Controllers\Rate_serviceController ::class,'delete'])->name('rate_service.delete');
//Route::post('rate_service/destroy/{id}', [App\Http\Controllers\Rate_serviceController ::class,'destroy'])->name('destroy.rate_service');
Route::get('rate_service/trashed', [App\Http\Controllers\Rate_serviceController ::class,'trashed'])->name('trashed.rate_service');
Route::get('rate_service/restore/{uuid}', [App\Http\Controllers\Rate_serviceController ::class,'restore'])->name('restore.rate_service');



Route::get('add/customer', [App\Http\Controllers\UserController ::class,'create'])->name('customer.create');
Route::post('customer/store', [App\Http\Controllers\UserController::class,'store'])->name('customer.store');
Route::get('customer/show',[App\Http\Controllers\UserController ::class,'index'])->name('customer.show');
Route::get('customer/edit/{uuid}', [App\Http\Controllers\UserController::class,'edit'])->name('customer.edit');
Route::post('customer/update/{uuid}', [App\Http\Controllers\UserController::class,'update'])->name('customer.update');
Route::get('customer/delete/{uuid}', [App\Http\Controllers\UserController ::class,'delete'])->name('customer.delete');
Route::post('customer/destroy/{uuid}', [App\Http\Controllers\UserController ::class,'destroy'])->name('destroy.customer');
Route::get('customer/trashed', [App\Http\Controllers\UserController ::class,'trashed'])->name('trashed.customer');
Route::get('customer/restore/{uuid}', [App\Http\Controllers\UserController ::class,'restore'])->name('restore.customer');
Route::post('user/search', [App\Http\Controllers\UserController ::class,'search'])->name('customer.search');
Route::get('user/control', [App\Http\Controllers\UserController ::class,'control'])->name('customer.control');






});

