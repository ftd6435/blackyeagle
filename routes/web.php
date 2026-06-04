<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ChatController;
use App\Livewire\ChatPage;
use App\Livewire\AchatProduct;
use App\Livewire\Vente\BookingsList;
use App\Livewire\Vente\PaymentsList;
use App\Livewire\Clients\CategoryClients;
use App\Livewire\Clients\Client;
use App\Livewire\Clients\ClientProfile;
use App\Livewire\Clients\Inscription;
use App\Livewire\Comptabilite\Compte;
use App\Livewire\Comptabilite\OperationClient;
use App\Livewire\Comptabilite\OperationInterne;
use App\Livewire\Configuration\Category;
use App\Livewire\Configuration\ClientCode;
use App\Livewire\Configuration\TypeOperation;
use App\Livewire\Dashboard;
use App\Livewire\Product;
use App\Livewire\Profile\Audit;
use App\Livewire\Profile\UpdateProfile;
use App\Livewire\Profile\UserManagement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
    //     ->name('password.request');

    // Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
    //     ->name('password.email');
});

Route::get('settings/register', [RegisteredUserController::class, 'create'])
    ->name('settings.register');



Route::middleware(['auth', 'route.access'])->group(function () {
    Route::post('/push/subscribe', [ChatController::class, 'subscribePush'])->name('push.subscribe');
    Route::delete('/push/subscribe', [ChatController::class, 'unsubscribePush'])->name('push.unsubscribe');
    Route::get('/chat/{chat?}', ChatPage::class)->name('chat.view');
});

Route::post('register', [RegisteredUserController::class, 'store'])
    ->name('register.store');

Route::get('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


Route::middleware(['auth', 'route.access'])->group(function () {
    Route::get('/', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->canAccessRoute('dashboard')) {
            return redirect('/dashboard');
        }

        return redirect()->route('settings.profile');
    });

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // CLIENT MANAGEMENT
    Route::get('/clients', Client::class)->name('clients');
    Route::get('/clients/inscription', Inscription::class)->name('clients.inscription');
    Route::get('/clients/category/{categoryId}', CategoryClients::class)->name('clients.category');
    Route::get('/clients/{id}/profile', ClientProfile::class)->name('clients.profile');

    // PRODUCT MANAGEMENT
    Route::get('/products', Product::class)->name('products');

    // VENTE PRODUCTS MANAGEMENT
    Route::get('/vente/products', AchatProduct::class)->name('vente.products');
    Route::get('/vente/bookings', BookingsList::class)->name('vente.bookings');
    Route::get('/vente/payments', PaymentsList::class)->name('vente.payments');

    // COMPTABILITE MANAGEMENT
    Route::get('/comptabilite/operations-clients', OperationClient::class)->name('comptabilite.operations-clients');
    Route::get('/comptabilite/operations-internes', OperationInterne::class)->name('comptabilite.operations-internes');
    Route::get('/comptabilite/comptes', Compte::class)->name('comptabilite.comptes');

    // CATEGORY MANAGEMENT
    Route::get('/configuration/categories', Category::class)->name('configuration.categories');
    Route::get('/configuration/type-operations', TypeOperation::class)->name('configuration.type-operations');
    Route::get('/configuration/codes-clients', ClientCode::class)->name('configuration.codes-clients');

    // AUTH USER PROFILE
    Route::get('/settings/profile', UpdateProfile::class)->name('settings.profile');
    Route::get('/settings/users', UserManagement::class)->name('settings.users');
    Route::get('/settings/audit', Audit::class)->name('settings.audit');
});
