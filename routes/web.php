<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaseRegistrationController;
use App\Http\Controllers\NextCaseScheduleController;
use App\Http\Controllers\DateRangeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserRegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserAjaxController;
use App\Http\Controllers\AdvocateController;
use App\Http\Controllers\AdvocateAjaxController;
use App\Http\Controllers\SecretaryController;
use App\Http\Controllers\SecretaryAjaxController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\CronEveryDayController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CronJobController;
use App\Http\Controllers\ModalController;
use App\Http\Controllers\SubContentController;
use App\Http\Controllers\BkashTokenizePaymentController;
use App\Http\Controllers\ReportController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-all', function() {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('clear-compiled');
    Artisan::call('config:cache');
    Artisan::call('config:clear');
    return "All is cleared";
});

Route::get('/', function () {
    return redirect()->intended('login');
    // return view('welcome');
    // return view('admin.index');
});

Route::resource('login',LoginController::class);
Route::resource('register', UserRegisterController::class);

Route::resource('/dashboard',DashboardController::class)->except('edit', 'show', 'create','store','update','destroy');



Route::group(['prefix'=>'dashboard','middleware' =>['auth']],function(){
    Route::get('case/delete/{id}', [CaseRegistrationController::class, 'caseDelete'])->name('case.delete');
    Route::post('case/store-next-case',[NextCaseScheduleController::class,'nextCaseStore'])->name('nextcase_store');
    Route::post('case/update-next-case',[NextCaseScheduleController::class,'nextCaseUpdate'])->name('nextcase_update');
    Route::get('case/details/{id}',[NextCaseScheduleController::class,'details'])->name('case.details');
    Route::get('case/download/{id}',[NextCaseScheduleController::class,'caseDownload'])->name('case.download');
    Route::get('case/nextdate/{id}/edit',[NextCaseScheduleController::class,'nextdateEdit'])->name('nextdate.edit');
    Route::get('case/next-date/{id}',[CaseRegistrationController::class,'nextDate'])->name('case.next_date');
    Route::get('pdf-download-case', [CaseRegistrationController::class,'pdf_download_case'])->name('case.case-pdf-download');
    Route::get('case-list-excel-download',[CaseRegistrationController::class,'exportCases'])->name('client-case-list-excel.download');
    Route::get('pdf-download-client-case-details/{id}', [CaseRegistrationController::class,'pdf_download_client_case_details'])->name('case.client-case-details-pdf-download');
    Route::resource('case',CaseRegistrationController::class);
    Route::resource('daterange', DateRangeController::class);

    Route::get('/logout', [LoginController::class, 'logout'])->name('user.logout');
    Route::get('user/index', [UserController::class,'index'])->name('user.index');
    Route::get('user/details/{id}',[UserController::class,'details'])->name('user.details');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    Route::put('user/update/{id}', [UserController::class, 'update'])->name('user.update');
    Route::get('user/delete/{id}', [UserController::class, 'userDelete'])->name('user.delete');
    Route::get('user/profile', [UserController::class, 'userProfile'])->name('user.profile');
    Route::get('user/profile-view', [UserController::class, 'userProfileView'])->name('user.profile-view');
    Route::get('complainant/report',[UserController::class,'complainantReport'])->name('complainant.report');
    Route::get('arbitrators', [UserController::class,'arbitrators_list'])->name('user.arbitrators');
    Route::get('pdf-download-arbitrators', [UserController::class,'pdf_download_arbitrators'])->name('user.arbitrators-pdf-download');

    //Route::resource('user', UserController::class);

    Route::get('advocate/delete/{id}', [AdvocateController::class, 'advocateDelete'])->name('advocate.delete');
    Route::get('advocate/details/{id}',[AdvocateController::class,'details'])->name('advocate.details');
    Route::get('client/report',[AdvocateController::class,'clientReport'])->name('client.report');
    Route::resource('advocate', AdvocateController::class);
    Route::get('clientajax/report',[AdvocateAjaxController::class,'clientReport'])->name('clientajax.report');
    Route::get('clientreportpdf/download/{id}',[AdvocateAjaxController::class,'clientPdfReportDownload'])->name('clientreportpdf.download');
    Route::get('clientreportexcel/download/{id}',[AdvocateAjaxController::class,'clientExcelReportDownload'])->name('clientreportexcel.download');
    Route::get('client/report/pdf-download-client-report-list',[AdvocateAjaxController::class,'pdf_download_client_report_list'])->name('pdf-download-client-report-list');
    Route::get('complainant/report/pdf-arbitrators-report',[AdvocateAjaxController::class,'pdf_arbitrators_report']);
    Route::resource('advocateajax', AdvocateAjaxController::class);

    Route::get('secretary/delete/{id}', [SecretaryController::class, 'secretaryDelete'])->name('secretary.delete');
    Route::get('secretary/details/{id}',[SecretaryController::class,'details'])->name('secretary.details');
    Route::get('pdf-download-secretary', [SecretaryController::class,'pdf_download_secretary'])->name('secretary.secretary-pdf-download');
    Route::resource('secretary', SecretaryController::class);
    Route::resource('secretaryajax', SecretaryAjaxController::class);



    Route::get('userajax/details/{id}',[UserAjaxController::class,'details'])->name('userajax.details');
    Route::get('userajax/delete/{id}', [UserAjaxController::class, 'userDelete'])->name('userajax.delete');
    Route::get('userajax/report',[UserAjaxController::class,'complainantReport'])->name('userajax.report');

    //Route::resource('userajax', UserAjaxController::class);

    //Bkash Payment

    Route::get('/bkash/payment', [BkashTokenizePaymentController::class,'index']);
    Route::get('/bkash/create-payment', [BkashTokenizePaymentController::class,'createPayment'])->name('bkash-create-payment');
    Route::get('/bkash/callback', [BkashTokenizePaymentController::class,'callBack'])->name('bkash-callBack');


    Route::get('payment-report',[ReportController::class,'paymentReport'])->name('payment-report');



    Route::get('change/password',[ChangePasswordController::class,'index'])->name('change.password');
    Route::post('update/password',[ChangePasswordController::class,'passwordUpdate'])->name('update.password');

    Route::get('status-setting',
        [CategoryController::class,'statusSetting']
    )->name('case.status-setting');

    Route::get('faq-support',
        [CategoryController::class,'faqSupport']
    )->name('faq-support');

    Route::get('terms-and-condition',
        [CategoryController::class,'termsCondition']
    )->name('terms-and-condition');

    Route::get(
        'modal/{name}',
        [ModalController::class,'get']
    )->name('modal-get');

    Route::post(
        'modal/{name}',
        [ModalController::class,'post']
    )->name('modal-post');

    Route::get(
        'sub-content/{name}',
        [SubContentController::class, 'get']
    )->name('sub-content');

});
Route::get('forget-password',[ChangePasswordController::class,'forgetPassword'])->name('forget.password');
Route::post('forgetpassword-sendlink',[ChangePasswordController::class,'forgetPasswordSendLink'])->name('forgetpassword.sendlink');
Route::get('reset-password/{reset_code}',[ChangePasswordController::class,'resetPasswordView']);
Route::post('update/reset-password',[ChangePasswordController::class,'resetPassword'])->name('update.resetpassword');

Route::get('send-pre-sms',[CronEveryDayController::class,'index'])->name('cron.perday');
Route::post('send-sms',[CronEveryDayController::class,'cronGenerate'])->name('send.sms');

// Cron Jobs
Route::group([
	'middleware'=>['check.cron-job-token'],
	//'namespace'=>'Applicant',
	'prefix'=>'cron-job',
	'as'=>'cron-job.'
], function(){

	Route::get(
        'arbitration-case-next-date-reminder',
        [CronJobController::class, 'arbitration_case_next_date_reminder']
    );

});

Route::group([
	'middleware'=>['check.monthly-payment-status-update-cron-job-token'],
	'prefix'=>'cron-job',
	'as'=>'cron-job.'
], function(){

	Route::get(
        'abdiariry-monthly-payment-status-update',
        [CronJobController::class, 'monthlyPaymentStatusUpdate']
    );

});





