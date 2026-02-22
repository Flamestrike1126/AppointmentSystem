<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ClinicUpdateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\FramesController;
use App\Http\Controllers\LensController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\UserFrameController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Userappointment;
use App\Http\Controllers\CaptureController;
use App\Http\Controllers\AdminMessengerController;
use App\Livewire\Admin\BlockedDates;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\PayMongoWebhookController;
use App\Http\Controllers\Admin\ReceiptController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Models\ClinicUpdate;
use App\Models\Service;




/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $services = Service::orderBy('service_name')->get();
    $updates = ClinicUpdate::latest()->take(4)->get();
    return view('welcome', compact('services', 'updates'));
});

Route::get('/about-us', function () {
    $updates = ClinicUpdate::latest()->take(5)->get();
    $services = Service::orderBy('service_name')->get();

    return view('about-public', compact('updates', 'services'));
})->name('user.about');

/*
|--------------------------------------------------------------------------
| Authenticated & Verified Users
|--------------------------------------------------------------------------
*/
Route::post('/paymongo/webhook', [PayMongoWebhookController::class, 'handleWebhook'])
    ->name('paymongo.webhook');

// Alias for existing PayMongo dashboard setups using /webhook
Route::post('/webhook', [PayMongoWebhookController::class, 'handleWebhook'])
    ->name('paymongo.webhook.alias');
Route::middleware(['auth'])->group(function () {

    // Role-based redirect
    Route::get('/redirect', function () {
        $user = Auth::user();
        return $user->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    })->name('redirect.after.login');

    /*
    | User Dashboard
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    /*
    | Eyewear / Frames
    */
    Route::get('/eyewear', [UserFrameController::class, 'index'])
        ->name('user.eyewear');

    Route::get('/gallery', [UserFrameController::class, 'gallery'])
        ->name('user.gallery');

    /*
    | Try-On
    */
    Route::post('/tryon/capture', [CaptureController::class, 'capture'])
        ->name('tryon.capture');

    Route::post('/tryon/capture/delete', [CaptureController::class, 'delete'])
        ->name('tryon.capture.delete');

    Route::post('/tryon/add-to-gallery', [CaptureController::class, 'saveToGallery'])
        ->name('tryon.gallery.store');

    Route::delete('/gallery/{id}', [UserFrameController::class, 'deleteImage'])
        ->name('tryon.gallery.delete');

    Route::post('/tryon/save', [UserFrameController::class, 'saveTryOn'])
        ->name('tryon.save');

    /*
    | Chatbot
    */
    Route::get('/chatbot', [ChatbotController::class, 'index'])
        ->name('chatbot');
    Route::get('/chat/fetch-messages', [ChatbotController::class, 'fetchMessages'])->name('chatbot.fetchMessages');


    Route::post('/chatbot/send', [ChatbotController::class, 'storeMessage'])
        ->name('chatbot.send');

    Route::post('/chatbot/attachment', [ChatbotController::class, 'sendAttachment'])
        ->name('chatbot.attachment');

    Route::get('/chatbot/gallery', [ChatbotController::class, 'fetchGallery'])
        ->name('chatbot.fetchGallery');
    Route::get('/chat_attachments/{filename}', [App\Http\Controllers\ChatbotController::class, 'serveChatImage'])
    ->where('filename', '.*');
    /*
    | Appointments (User Side)
    */
    
    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    Route::get('/appointments/booked/{date}', [AppointmentController::class, 'getBooked'])
        ->name('appointments.booked');

    Route::get('/my_appointments', [Userappointment::class, 'index'])
        ->name('my_appointments');
        Route::post('/paymongo/checkout/create', [AppointmentController::class, 'createPaymongoCheckout'])
    ->name('paymongo.checkout.create');

Route::get('/payment/success', [AppointmentController::class, 'paymentSuccess'])
    ->name('payment.success');

Route::get('/payment/cancel', [AppointmentController::class, 'paymentCancel'])
    ->name('payment.cancel');

   // Route::post('/appointments/payment/process', [AppointmentController::class, 'processPayment'])->name('appointments.payment.process');
    
    //Route::post('/appointments/payment/upload', [AppointmentController::class, 'uploadProof'])
    //->name('appointments.payment.upload');
    Route::patch('/my_appointments/{id}/cancel', [Userappointment::class, 'cancel'])
        ->name('my_appointments.cancel');
        Route::patch('/my_appointments/{id}/reschedule', [Userappointment::class, 'reschedule'])
    ->name('my_appointments.reschedule');
   
Route::post('/my_appointments/{id}/refund', [Userappointment::class, 'requestRefund'])
    ->name('my_appointments.refund');
Route::post('/my_appointments/{id}/pay', [AppointmentController::class, 'resumePayment'])
    ->name('my_appointments.pay');


   /*
| Notifications (User) - FIXED ROUTES
*/

 Route::get('/notifications', [NotificationController::class, 'getNotifications']);

Route::post('/notifications/read', [NotificationController::class, 'markAsRead']);

Route::post('/notifications/clear-all', [NotificationController::class, 'clearAll']);

Route::post('/notifications/dismiss', [NotificationController::class, 'dismiss']);

    /*
    | Profile
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'verified', 'admin'])
    ->name('admin.')
    ->group(function () {

        /*
        | Dashboard
        */
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');
    //messenger 
     Route::get('/messenger', [AdminMessengerController::class, 'index'])
        ->name('messenger.index');
    Route::get('/messenger/{user}/messages', [AdminMessengerController::class, 'messages'])
            ->name('messenger.messages');
    Route::post('/messenger/{user}/send', [AdminMessengerController::class, 'send'])
            ->name('messenger.send');
    Route::post('/messenger/{user}/block', [AdminMessengerController::class, 'blockUser'])
            ->name('messenger.block');
    Route::post('/messenger/{user}/unblock', [AdminMessengerController::class, 'unblockUser'])
            ->name('messenger.unblock');

        
        /*
        | Notifications (Admin)
        */
        Route::get('/notifications', [AdminNotificationController::class, 'index'])
            ->name('notifications.index');
        Route::post('/notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])
            ->name('notifications.markAllRead');
        Route::get('/notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])
            ->name('notifications.markAllRead.get');


        /*
        | Users Management
        */
        Route::get('/users', [AdminController::class, 'users'])
            ->name('users');

        Route::get('/users/{id}', [UserController::class, 'show'])
            ->name('users.show');

        Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])
            ->name('users.reset');
         Route::post('/users/{id}/restrict', [UserController::class, 'restrict'])
            ->name('users.restrict');

        Route::post('/users/{id}/unblock', [UserController::class, 'unblock'])
            ->name('users.unblock');        

        /*
        | Appointments (ADMIN)
        */
        Route::get('/appointments/history', [AdminController::class, 'history'])
            ->name('appointments.history');
        Route::get('/appointments/approved', [AdminController::class, 'approvedAppointments'])
            ->name('appointments.approved');
        Route::get('/appointments', [AdminController::class, 'appointments'])
            ->name('appointments');
        Route::get('/appointments/pending', [AdminController::class, 'pendingAppointments'])
            ->name('appointments.pending');

        // Add this missing route for sending reminders
        Route::post('/appointments/{id}/reminder', [AdminController::class, 'sendReminder'])
            ->name('appointments.reminder');

        Route::post('appointments/{id}/status', [AdminController::class, 'updateStatus'])
    ->name('appointments.updateStatus');

        
        Route::put('/appointments/{id}/done', [AdminController::class, 'markDone'])
            ->name('appointments.done');

        Route::post('/appointments/{id}/no-show', [AdminController::class, 'markNoShow'])
            ->name('appointments.noShow');

        Route::post('/appointments/{id}/cancel', [AdminController::class, 'markCancelled'])
            ->name('appointments.cancel');

        Route::get('/appointments/{id}/reschedule', [AdminController::class, 'rescheduleForm'])
            ->name('appointments.reschedule');           

        // Optional legacy routes (still valid)
        Route::post('/appointments/{id}/approve', [AdminController::class, 'approve'])
            ->name('appointments.approve');

        Route::post('/appointments/{id}/decline', [AdminController::class, 'decline'])
            ->name('appointments.decline');

        /*
        | POS
        */
        //recipt area 
       Route::get('/pos/tx/{id}/status', [PosController::class, 'txStatus'])
    ->name('admin.pos.tx.status');
Route::get('/pos/tx/{id}/receipt', [ReceiptController::class, 'receiptJson'])
    ->name('pos.tx.receipt');

        Route::get('/pos/receipt/{tx}/txt', [ReceiptController::class, 'downloadTxt'])
    ->name('pos.receipt.txt');

        Route::get('/pos', [PosController::class, 'index'])
            ->name('pos');

        Route::get('/transactions', [AdminController::class, 'transactions'])
            ->name('transactions.index');

        Route::get('/stock-history', [AdminController::class, 'stockHistory'])
            ->name('stock.history');

        Route::post('/pos/store', [PosController::class, 'store'])
            ->name('pos.store');
        Route::resource('services', ServiceController::class)->only(['index','store','update','destroy']);
        Route::get('/pos/products', [PosController::class, 'getProducts'])
    ->name('pos.products');
   // Generate QRPH (AJAX)
Route::post('/pos/qrph', [PosController::class, 'createQrph'])->name('pos.qrph');

Route::post('/appointments/{id}/checkout', [PosController::class, 'appointmentCheckout'])
    ->name('appointments.checkout');
    Route::get('/appointments/{id}/pos', [PosController::class, 'appointmentPos'])
    ->name('appointments.pos');

        /*
        | Frames
        */
        Route::get('/frames', [FramesController::class, 'index'])
            ->name('frames');

        Route::post('/frames/store', [FramesController::class, 'store'])
            ->name('frames.store');

        Route::delete('/frames/{id}', [FramesController::class, 'destroy'])
            ->name('frames.delete');
        Route::get('/frames/{id}/edit', [FramesController::class, 'edit'])->name('frames.edit');
        Route::put('/frames/{id}', [FramesController::class, 'update'])->name('frames.update');
        Route::post('/frames/discount-all', [FramesController::class, 'discountAll'])->name('frames.discount_all');
        
        Route::get('/appointments/blocked-dates', function () {
    return view('admin.appointments.blocked-dates-page');
})->name('blocked-dates'); // this becomes admin.blocked-dates
       
        /*
        | Lenses
        */
        Route::get('/lenses', [LensController::class, 'index'])
            ->name('lenses.index');

        Route::post('/lenses/store', [LensController::class, 'store'])
            ->name('lenses.store');

        Route::delete('/lenses/{id}', [LensController::class, 'delete'])
            ->name('lenses.delete');
            Route::get('/clinic-updates', [ClinicUpdateController::class, 'index'])
            ->name('clinic_updates.index');

        Route::post('/clinic-updates', [ClinicUpdateController::class, 'store'])
            ->name('clinic_updates.store');

        Route::put('/clinic-updates/{clinic_update}', [ClinicUpdateController::class, 'update'])
            ->name('clinic_updates.update');

        Route::delete('/clinic-updates/{clinic_update}', [ClinicUpdateController::class, 'destroy'])
            ->name('clinic_updates.destroy');
        Route::get('admin/users/{user}', [AdminController::class, 'userShow'])->name('admin.users.show');     
    });
    

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');


Route::post('/send-otp', [OtpController::class, 'send'])->name('otp.send');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.verify');

require __DIR__ . '/auth.php';
