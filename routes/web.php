<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\Controller;
use App\Http\Controllers\Admin\AccueilSettingController;

use App\Http\Controllers\Admin\RealisationController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\GalleryImageController;




// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});



// ...

// Groupe de routes protégées pour l'administration
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/', [DashboardController::class, 'index'])->name('admindashboard'); // Nom plus simple
    Route::resource('realisations', RealisationController::class);


Route::get('/services', [AdminServiceController::class, 'index'])->name('adminservices.index');


Route::get('/services/create', [AdminServiceController::class, 'create'])->name('adminservices.create');


Route::post('/services', [AdminServiceController::class, 'store'])->name('adminservices.store');


Route::get('/services/edit', [AdminServiceController::class, 'edit'])->name('adminservices.edit');

Route::put('/services', [AdminServiceController::class, 'update'])->name('adminservices.update');
// On peut aussi utiliser Route::patch(...) pour des mises à jour partielles.


Route::delete('/services', [AdminServiceController::class, 'destroy'])->name('adminservices.destroy');


Route::get('/accueilsetting/edit', [AccueilSettingController::class, 'edit'])->name('accueilsetting.edit');
Route::put('/accueilsetting/update', [AccueilSettingController::class, 'update'])->name('accueilsetting.update');

//Route::get('gallery', [GalleryImageController::class, 'index'])->name('gallery.index');
//Route ::ressource('gallery', [GalleryImageController::class, ]);


// Affiche la liste des membres
Route::get('/team', [TeamMemberController::class, 'index'])->name('team.index');

Route::get('/team/create', [TeamMemberController::class, 'create'])->name('team.create');

// Enregistre un nouveau membre
Route::post('/team', [TeamMemberController::class, 'store'])->name('team.store');


Route::get('/team/{teamMember}/edit', [TeamMemberController::class, 'edit'])->name('team.edit');


Route::put('/team/{teamMember}', [TeamMemberController::class, 'update'])->name('team.update');
Route::resource('team', TeamMemberController::class);
Route::post('/team', [TeamMemberController::class, 'store'])->name('team.store');



Route::delete('/team/{teamMember}', [TeamMemberController::class, 'destroy'])->name('team.destroy');


    Route::get('/adminsetting', [AdminSettingController::class, 'index'])->name('adminsetting.index');







    Route::put('/adminsetting', [AdminSettingController::class, 'update'])->name('adminsetting.update');



Route::get('/galleryImage', [GalleryImageController::class, 'index'])->name('gallery.index');

Route::get('/galleryImage/create', [GalleryImageController::class, 'create'])->name('gallery.create');

Route::post('/galleryImage', [GalleryImageController::class, 'store'])->name('gallery.store');


Route::get('/galleryImage/{galleryImage}/edit', [GalleryImageController::class, 'edit'])->name('gallery.edit');

Route::put('/galleryImage/{galleryImage}', [GalleryImageController::class, 'update'])->name('gallery.update');

Route::delete('/galleryImage/{galleryImage}', [GalleryImageController::class, 'destroy'])->name('gallery.destroy');






    // Contenu des pages
    Route::get('/admin/content', [PageContentController::class, 'index'])
    ->name('admin.content.edit');

    Route::get('/content/edit', [PageContentController::class, 'edit'])->name('content.edit');
    Route::put('/content', [PageContentController::class, 'update'])->name('content.update');

    // ... autres routes
    });



// Auth routes
require __DIR__.'/auth.php';
