<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\frontendController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\chatController;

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

Route::get('/admin/fetch-messages', [chatController::class, 'fetchMessages'])->name('admin.fetchMessages');
Route::post('/admin/send-message', [chatController::class, 'sendMessage'])->name('admin.sendMessage');


Route::get('/fetch-messages', [chatController::class, 'fetchMessagesFromUserToAdmin'])->name('fetch.messagesFromSellerToAdmin');
Route::post('/send-message', [chatController::class, 'sendMessageFromUserToAdmin'])->name('send.Messageofsellertoadmin');

// Frontend


Route::get('/', [frontendController::class, 'home'])->name('home');
Route::get('/user/carDetails/{slug}', [frontendController::class, 'carDetails'])->name('carDetails');
Route::get('/user/about', [frontendController::class, 'about'])->name('about');
Route::post('/rent-car/{car}', [frontendController::class, 'rentCar'])->name('rent.car');
Route::get('/contact', [frontendController::class, 'contact'])->name('contact');
Route::get('/carList', [frontendController::class, 'carList'])->name('carList');
Route::get('/agent_registration', [frontendController::class, 'agent_registration'])->name('agent_registration');
Route::post('/agent/apply', [frontendController::class, 'agentStore'])->name('agent.apply.store');


// End Frontend



Route::middleware('auth')->group(function () {
    Route::get('/dashboard',  [UserController::class, 'dashboard'])->name('dashboard');
    // Route::get('/user/setting', [Usercontroller::class, 'setting'])->name('user.setting');
    // Route::post('/user/setting/store', [Usercontroller::class, 'setting_store'])->name('user.setting.store');
    Route::get('/user/logout', [Usercontroller::class, 'user_logout'])->name('user.logout');
    // Route::get('/user/password', [Usercontroller::class, 'user_password'])->name('change.password');
    // Route::post('/user/update/password', [Usercontroller::class, 'userpasswordupdate'])->name('user.update.password');
    // Route::get('/user/schedule/request', [UserController::class, 'UserScheduleRequest'])->name('user.schedule.request');
    Route::get('/settings', [Usercontroller::class, 'editSettings'])->name('settings.edit');
    Route::post('/settings', [Usercontroller::class, 'updateSettings'])->name('settings.update');
    Route::post('/change-password', [Usercontroller::class, 'changePassword'])->name('settings.changePassword');
    Route::get('/my-rentals', [Usercontroller::class, 'userRentals'])->name('user.rentals');
});



Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'Admindashboard'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class, 'Adminlogout'])->name('admin.logout');
    // Route::get('/admin/profile', [AdminController::class, 'Adminprofile'])->name('admin.profile');
    // Route::post('/admin/profile/store', [AdminController::class, 'Adminprofilestore'])->name('admin.profile.store');
    // Route::get('/admin/change/password', [AdminController::class, 'Adminpasswordchange'])->name('admin.change.password');
    // Route::post('/admin/update/password', [AdminController::class, 'Adminpasswordupdate'])->name('admin.update.password');
    Route::get('/admin/chat', [AdminController::class, 'chat'])->name('admin.chat');
    Route::get('/Admin/settings', [AdminController::class, 'edit'])->name('Admin.settings');
    Route::post('/Admin/settings', [AdminController::class, 'update'])->name('Admin.settings.update');
    Route::post('/Admin/settings/password', [AdminController::class, 'updatePassword'])->name('Admin.settings.password');
    Route::get('/admin/rentals', [AdminController::class, 'rental'])->name('admin.rentals');
    Route::get('/admin/agents', [AdminController::class, 'agent'])->name('admin.agents');
    Route::get('/admin/agents/applications', [AdminController::class, 'agentApplication'])->name('admin.agents.applications');
    Route::post('/admin/agents/{id}', [AdminController::class, 'approve'])->name('admin.agent-approve');
});


Route::middleware(['auth', 'role:agent'])->group(function () {
    Route::get('/agent/dashboard', [AgentController::class, 'Agentdashboard'])->name('agent.dashboard');
    // Route::get('/agent/profile', [Agentcontroller::class, 'Agentprofile'])->name('agent.profile');
    // Route::post('/agent/profile/store', [Agentcontroller::class, 'agentprofilestore'])->name('agent.profile.store');
    // Route::get('/agent/change/password', [Agentcontroller::class, 'agentpasswordchange'])->name('agent.change.password');
    // Route::post('/agent/update/password', [Agentcontroller::class, 'agentpasswordupdate'])->name('agent.update.password');
    Route::get('/agent/logout', [Agentcontroller::class, 'agentlogout'])->name('agent.logout');
    Route::get('/agent/addCars', [Agentcontroller::class, 'addCarPage'])->name('agent.addCar');
    Route::post('/agent/car/store', [Agentcontroller::class, 'store'])->name('agent.cars.store');
    Route::get('/agent/chat', [Agentcontroller::class, 'chat'])->name('agent.chat');
    Route::get('/agent/settings', [Agentcontroller::class, 'edit'])->name('agent.settings');
    Route::post('/agent/settings', [Agentcontroller::class, 'update'])->name('agent.settings.update');
    Route::post('/agent/settings/password', [Agentcontroller::class, 'updatePassword'])->name('agent.settings.password');
    Route::get('/agent/allCars', [Agentcontroller::class, 'allCar'])->name('allCar');
    Route::get('/agent/carEdit/{car}', [Agentcontroller::class, 'editCar'])->name('editCar');
    Route::delete('/agent/cars.destroy/{car}', [Agentcontroller::class, 'carDestroy'])->name('cars.destroy');
    Route::post('/agent/carsUpdate/{car}', [Agentcontroller::class, 'carsUpdate'])->name('cars.update');
});

require __DIR__ . '/auth.php';
