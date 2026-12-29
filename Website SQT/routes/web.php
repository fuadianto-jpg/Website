<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/training', [HomeController::class, 'index'])->name('training');
Route::post('/online-training-requests', [\App\Http\Controllers\OnlineTrainingRequestController::class, 'store'])->middleware('throttle:5,1')->name('online-training-requests.store');
Route::view('/calibration', 'calibration')->name('calibration');
Route::view('/equipment', 'equipment')->name('equipment');
Route::view('/contact-us', 'contact')->name('contact');
Route::get('/alumni-photo/{id}', function (string $id) {
    $entry = collect(\App\Http\Controllers\Admin\AlumniGalleryController::entries())->firstWhere('id', $id);
    $path = $entry['photo'] ?? null;
    abort_unless(is_string($path) && str_starts_with($path, 'website-content/alumni/') && \Storage::disk('local')->exists($path), 404);
    return \Storage::disk('local')->response($path);
})->name('alumni-photo');
Route::get('/website-image/{section}', function (string $section) {
    abort_unless(in_array($section, ['home', 'training', 'consumables', 'calibration', 'equipment', 'contact'], true), 404);
    $path = website_content($section, 'hero_image');
    abort_unless(is_string($path) && str_starts_with($path, 'website-content/images/') && \Storage::disk('local')->exists($path), 404);
    return \Storage::disk('local')->response($path);
})->name('website-image');
Route::get('/website-content-item-image/{section}/{itemId}', function (string $section, string $itemId) {
    abort_unless(in_array($section, ['home', 'training', 'consumables', 'calibration', 'equipment', 'contact'], true), 404);
    $items = website_content($section, 'content_items', []);
    $item = collect($items)->firstWhere('id', $itemId);
    $path = $item['image'] ?? null;
    abort_unless(is_string($path) && str_starts_with($path, 'website-content/images/') && \Storage::disk('local')->exists($path), 404);
    return \Storage::disk('local')->response($path);
})->name('website-content-item-image');
Route::get('/consumable-product-image/{code}', function (string $code) {
    $images = website_content('consumables', 'product_images', []);
    $path = $images[$code] ?? null;
    abort_unless(is_string($path) && str_starts_with($path, 'website-content/images/') && \Storage::disk('local')->exists($path), 404);
    return \Storage::disk('local')->response($path);
})->name('consumable-product-image');
Route::get('/equipment-product-image/{code}', function (string $code) {
    $images = website_content('equipment', 'product_images', []);
    $path = $images[$code] ?? null;
    foreach (equipment_catalog() as $category) {
        foreach ($category['products'] as $product) {
            if (($product['code'] ?? null) === $code) $path = $product['image'] ?? $path;
        }
    }
    abort_unless(is_string($path) && str_starts_with($path, 'website-content/images/') && \Storage::disk('local')->exists($path), 404);
    return \Storage::disk('local')->response($path);
})->name('equipment-product-image');
Route::post('/local-dashboard/{section}', \App\Http\Controllers\Auth\LocalDashboardController::class)->name('local-dashboard');
Route::get('/consumables', function () {
    $catalog = collect(json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true, flags: JSON_THROW_ON_ERROR));
    return view('consumables.index', compact('catalog'));
})->name('consumables.index');

Route::view('/consumables/dashboard', 'consumables.dashboard')
    ->middleware(['auth', 'role:Superadmin'])
    ->name('consumables.dashboard');

Route::middleware(['auth', 'role:Superadmin|Admin Website'])->group(function () {
    Route::view('/admin/website', 'admin.website-dashboard')->name('website-dashboard');
    Route::get('/admin/mobile-catalog', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'mobileCatalog'])->name('mobile-catalog.index');
    Route::get('/admin/mobile-catalog/stocks', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'mobileStocks'])->name('mobile-catalog.stocks');
    Route::post('/admin/mobile-catalog/checkout', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'mobileCheckout'])->name('mobile-catalog.checkout');
    Route::get('/admin/team', [\App\Http\Controllers\Admin\TeamController::class, 'edit'])->name('team.edit');
    Route::put('/admin/team', [\App\Http\Controllers\Admin\TeamController::class, 'update'])->name('team.update');
    Route::get('/admin/equipment/catalog', [\App\Http\Controllers\Admin\EquipmentCatalogController::class, 'index'])->name('equipment-catalog.index');
    Route::post('/admin/equipment/catalog', [\App\Http\Controllers\Admin\EquipmentCatalogController::class, 'store'])->name('equipment-catalog.store');
    Route::put('/admin/equipment/catalog/{code}', [\App\Http\Controllers\Admin\EquipmentCatalogController::class, 'update'])->name('equipment-catalog.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/website/{section}', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'edit'])->name('website-content.edit');
    Route::put('/admin/website/{section}', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'update'])->name('website-content.update');
    Route::post('/admin/website/{section}/items', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'storeItem'])->name('website-content.items.store');
    Route::put('/admin/website/{section}/items/{itemId}', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'updateItem'])->name('website-content.items.update');
    Route::delete('/admin/website/{section}/items/{itemId}', [\App\Http\Controllers\Admin\WebsiteContentController::class, 'destroyItem'])->name('website-content.items.destroy');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::get('/dashboard/registrations/{id}', [DashboardController::class, 'showRegistration'])
    ->middleware(['auth', 'verified'])
    ->name('participant.registration.show');

use App\Http\Controllers\ParticipantController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/participant/view-selection', [DashboardController::class, 'viewSelection'])->name('participant.view_selection');
    Route::post('/participant/set-view-mode', [DashboardController::class, 'setViewMode'])->name('participant.set_view_mode');

    Route::post('/participant/register', [ParticipantController::class, 'store'])->name('participant.store');
    Route::post('/participant/add-registration', [ParticipantController::class, 'addRegistration'])->name('participant.add_registration');
    Route::post('/participant/upload-documents', [ParticipantController::class, 'uploadDocuments'])->name('participant.upload_documents');
    Route::post('/participant/invoice/{id}/upload-proof', [ParticipantController::class, 'uploadProof'])->name('participant.upload_proof');
    Route::post('/participant/update-account', [ParticipantController::class, 'updateAccount'])->name('participant.update_account');
    Route::get('/participant/registration/{id}/attendance', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadAttendance'])->name('participant.download_attendance');
    Route::get('/participant/registration/{id}/skl', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadSkl'])->name('participant.download_skl');
    Route::get('/participant/registration/{id}/certificate', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadCertificate'])->name('participant.download_cert');
    Route::get('/participant/registration/{id}/idcard', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadIdCard'])->name('participant.download_idcard');
    Route::post('/participant/registration/{id}/eye-test', [ParticipantController::class, 'saveEyeTestScore'])->name('participant.save_eye_test');
    Route::post('/participant/registration/{id}/color-blindness', [ParticipantController::class, 'saveColorBlindnessScore'])->name('participant.save_color_blindness');
    Route::post('/participant/registration/{id}/near-vision', [ParticipantController::class, 'saveNearVisionScore'])->name('participant.save_near_vision');

    Route::middleware(['role:Superadmin|Admin Training|Admin Website'])->group(function () {
        Route::get('/admin/alumni-gallery', [\App\Http\Controllers\Admin\AlumniGalleryController::class, 'index'])->name('admin.alumni-gallery.index');
        Route::post('/admin/alumni-gallery', [\App\Http\Controllers\Admin\AlumniGalleryController::class, 'store'])->name('admin.alumni-gallery.store');
        Route::put('/admin/alumni-gallery/{id}', [\App\Http\Controllers\Admin\AlumniGalleryController::class, 'update'])->name('admin.alumni-gallery.update');
        Route::delete('/admin/alumni-gallery/{id}', [\App\Http\Controllers\Admin\AlumniGalleryController::class, 'destroy'])->name('admin.alumni-gallery.destroy');
    });

    Route::middleware(['role:Superadmin|Admin Training'])->group(function () {




        Route::resource('admin/batches', \App\Http\Controllers\Admin\BatchController::class)->names('admin.batches');
        Route::get('admin/batches/{batch}/attendance', [\App\Http\Controllers\Admin\BatchController::class, 'attendancePdf'])->name('admin.batches.attendance');
        Route::get('admin/batches/{batch}/receipt', [\App\Http\Controllers\Admin\BatchController::class, 'receiptPdf'])->name('admin.batches.receipt');
        Route::apiResource('admin/batch-templates', \App\Http\Controllers\Admin\BatchTemplateController::class)->names('admin.batch_templates');
        Route::resource('admin/ndt-methods', \App\Http\Controllers\Admin\NdtMethodController::class)->names('admin.ndt_methods');
        
        Route::get('/admin/participants', [\App\Http\Controllers\Admin\ParticipantManagementController::class, 'index'])->name('admin.participants.index');
        Route::get('/admin/online-registrations/{id}', [\App\Http\Controllers\Admin\ParticipantManagementController::class, 'showOnline'])->name('admin.online-registrations.show');
        Route::get('/admin/online-registrations/{id}/documents/{document}', [\App\Http\Controllers\Admin\ParticipantManagementController::class, 'downloadOnlineDocument'])->name('admin.online-registrations.document');
        Route::post('/admin/participants', [\App\Http\Controllers\Admin\ParticipantManagementController::class, 'storeManual'])->name('admin.participants.store_manual');
        Route::get('/admin/participants/{user}', [\App\Http\Controllers\Admin\ParticipantManagementController::class, 'show'])->name('admin.participants.show');
        Route::put('/admin/participants/{user}/password', [\App\Http\Controllers\Admin\ParticipantManagementController::class, 'updatePassword'])->name('admin.participants.update_password');
        Route::delete('/admin/participants/{user}', [\App\Http\Controllers\Admin\ParticipantManagementController::class, 'destroy'])->name('admin.participants.destroy');

        Route::post('admin/registrations/{registration}/score', [\App\Http\Controllers\Admin\BatchController::class, 'updateScore'])->name('admin.registrations.score');
        Route::post('/admin/verifications/documents/{id}/verify', [\App\Http\Controllers\Admin\VerificationController::class, 'verifyDocument'])->name('admin.verifications.verify_doc');
        Route::post('/admin/verifications/documents/{id}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'rejectDocument'])->name('admin.verifications.reject_doc');

        Route::get('/admin/graduations', [\App\Http\Controllers\Admin\GraduationController::class, 'index'])->name('admin.graduations.index');
        Route::post('admin/graduations/{registration}/status', [\App\Http\Controllers\Admin\GraduationController::class, 'updateStatus'])->name('admin.graduations.update_status');
        Route::get('/admin/graduations/{id}/skl', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadSkl'])->name('admin.graduations.download_skl');
        Route::get('/admin/graduations/{id}/certificate', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadCertificate'])->name('admin.graduations.download_cert');
        Route::get('admin/graduations/{registration}/idcard', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadIdCard'])->name('admin.graduations.download_idcard');
        Route::get('/admin/graduations/{id}/attendance', [\App\Http\Controllers\Admin\GraduationController::class, 'downloadAttendance'])->name('admin.graduations.download_attendance');
        
        // Print multiple ID Cards from Graduation Page
        Route::get('/admin/graduations/print-id-cards', [\App\Http\Controllers\Admin\GraduationController::class, 'printIdCards'])->name('admin.graduations.print_id_cards');
        Route::get('/admin/graduations/print-id-cards/content', [\App\Http\Controllers\Admin\GraduationController::class, 'printIdCardsContent'])->name('admin.graduations.print_id_cards.content');

        
        Route::get('/admin/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/admin/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.update');
        Route::get('/admin/settings/backup', [\App\Http\Controllers\Admin\SettingController::class, 'downloadBackup'])->name('admin.settings.backup');
        Route::get('/admin/settings/backup/download/{filename}', [\App\Http\Controllers\Admin\SettingController::class, 'downloadBackupFile'])->name('admin.settings.backup.download');
        Route::delete('/admin/settings/backup/{filename}', [\App\Http\Controllers\Admin\SettingController::class, 'deleteBackupFile'])->name('admin.settings.backup.delete');
        Route::post('/admin/settings/restore', [\App\Http\Controllers\Admin\SettingController::class, 'restoreBackup'])->name('admin.settings.restore');
    });

    Route::middleware(['role:Superadmin|Admin Keuangan'])->group(function () {
        Route::post('/admin/verifications/payments/{id}/verify', [\App\Http\Controllers\Admin\VerificationController::class, 'verifyPayment'])->name('admin.verifications.verify_payment');
    });

    Route::middleware(['role:Superadmin|Admin Training|Admin Keuangan'])->group(function () {
        Route::get('/admin/verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('admin.verifications.index');
    });
});

require __DIR__.'/auth.php';
