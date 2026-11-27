<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SslCommerzPaymentController;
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
// // SSLCOMMERZ Start
// Route::get('/example1', [SslCommerzPaymentController::class, 'exampleEasyCheckout']);
// Route::get('/example2', [SslCommerzPaymentController::class, 'exampleHostedCheckout']);

// Route::post('/pay', [SslCommerzPaymentController::class, 'index']);
// Route::post('/pay-via-ajax', [SslCommerzPaymentController::class, 'payViaAjax']);

// Route::post('/success', [SslCommerzPaymentController::class, 'success']);
// Route::post('/fail', [SslCommerzPaymentController::class, 'fail']);
// Route::post('/cancel', [SslCommerzPaymentController::class, 'cancel']);

// Route::post('/ipn', [SslCommerzPaymentController::class, 'ipn']);
// //SSLCOMMERZ END












Auth::routes();

Route::get('/login',function(){
   return redirect()->to('/');
})->name('login');

Route::get('/register',function(){
   return redirect()->to('/');
})->name('register');



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['namespace'=>'App\Http\Controllers\front'], function(){


 Route::get('/','IndexController@index'); 
////mothly payment





 Route::get('/get-department/{id}','paymentControllers@Getdeparment');






    Route::group(['prefix'=>'paymented'], function(){


   Route::get('/monthlyFree','IndexController@monthlyFree')->name('Freeemonthly.index');




   Route::get('/payment-months','IndexController@monthpayment')->name('payment.mot_name');


//You need declear your success & fail route in "app\Middleware\VerifyCsrfToken.php"
Route::post('success',[\App\Http\Controllers\paymentController::class,'success'])->name('success');




   Route::post('fail','IndexController@fail')->name('fail');


   Route::get('fail','IndexController@cancel')->name('cancel');


 Route::post('ysuccess','IndexController@psuccess')->name('ysuccess');

  
   });

























 Route::get('notes/{image}','IndexController@downloadnotices')->name('down.not');




 Route::get('ALLnonitec/{image}','IndexController@note')->name('noti.donlad');





Route::get('admit-admin','IndexController@admitcssard')->name('asss.adsmitca');

Route::get('Insistute-contact','IndexController@contact')->name('con.tact');
Route::get('Insis-contact','IndexController@infocontact')->name('lo.inf');


Route::get('/payment-history','IndexController@history')->name('history.pay'); 


Route::get('/payment-history-check','IndexController@check')->name('history.check'); 

     
Route::get('/monthly','IndexController@monthly')->name('monthly.pay'); 










 Route::get('/admissions','onlineAdmissionControllers@create')->name('create');




Route::post('/online-Admissions','onlineAdmissionControllers@store')->name('admission.store');

///payment




// Route::get('payment',[\App\Http\Controllers\paymentController::class,'payment'])->name('payment');

Route::get('/payment','paymentControllers@payment')->name('payment.p');


 Route::post('/success','paymentControllers@success')->name('success');

 Route::post('fail','paymentControllers@fail')->name('fail');
  Route::get('/cancel','paymentControllers@cancel')->name('cancel');



 Route::get('print/{id}','onlineAdmissionControllers@print')->name('ad.print');


     Route::get('/AllNotices','noticeController@AllNotices')->name('AllNot.ices');

     Route::get('/AllNo/{image}','noticeController@downloadnoticpdf')->name('Aownloadnoticpdf');

       


     Route::get('/Gallary','GallaryController@GallaryController')->name('GallaryCon.troller');
    





     Route::get('/student-informations','StudentInformationControllers@StudentInformation')->name('StudentIn.formationControllers');




     Route::get('/studetions/{id}','StudentInformationControllers@SInformation')->name('StuIn.form');


     Route::get('/ormations','StudentInformationControllers@prtujf')->name('iou8ght');



     Route::get('/admissions-document','StudentInformationControllers@docu')->name('ducoment');




     Route::get('/admissions-free','StudentInformationControllers@free')->name('ducofreement');



     Route::get('/TeacherView/{id}','TeacherViewDetaillsController@index')->name('viewtecher');


     Route::get('/RulesAndRegulation','RelusReagolatorController@Rules')->name('dRegulation');





     Route::get('/Adminstions','AdministionsInfoController@index')->name('Admin.stions');
        
    
     Route::get('/headTeacher','TeacherViewDetaillsController@headTeacher')->name('headT.eacher');
        




     

    });