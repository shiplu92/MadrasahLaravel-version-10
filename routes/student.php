<?php

use Illuminate\Support\Facades\Route;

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


 
 



Route::group(['namespace'=>'App\Http\Controllers\student'], function(){




 Route::get('/student','indexController@studentLogin')->name('stud.log'); 

// Route::post('/logout','indexController@studentLogout');              //student login pages create


 route::post('/student-login','indexController@loginstudent'); 


 Route::get('/student-result','resultStudentController@result')->name('stud.result'); 



 Route::get('/student-result-view','resultStudentController@resultview')->name('view.result'); 













});












Route::group(['middleware' =>['studentSession']],function(){
///inside our route create

///jodi tomi student login koro



Route::group(['namespace'=>'App\Http\Controllers\student'], function(){


 Route::match(['get','post'],'studentloginaccount','indexController@account');






 Route::get('/logout-student','indexController@logouwwt')->name('lo.gout'); 


 Route::get('/profile','StudentController@profile')->name('stud'); 


 Route::get('/password','StudentController@password')->name('stud.password'); 




 Route::post('/PasswordUpdate','StudentController@PasswordUpdate')->name('PasswordUpdate.password'); 


 Route::get('/student-monthly-Free','FreeListController@monthly')->name('view.monthly'); 


 Route::get('/student-exam-Free','FreeListController@exam')->name('view.exam'); 




});




});