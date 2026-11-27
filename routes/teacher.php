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
// Route::get('/sd', function () {
//     echo "string";
// });

Auth::routes();

Route::group(['namespace'=>'App\Http\Controllers\teacher'], function(){
 Route::get('/teach','indexTeacherController@teacheLogin')->name('teacher_log'); 

 route::post('/teacher-login','indexTeacherController@loginteacher')->name('index.teachlog'); 


	});







Route::group(['middleware' =>['teacherSession']],function(){

Route::group(['namespace'=>'App\Http\Controllers\teacher'], function(){
  Route::match(['get','post'],'teacher_account','indexTeacherController@teacheradd');

 



 Route::get('/logout','indexTeacherController@logout')->name('teacher.logout'); 





 Route::get('/Profile','ProfileController@Profile')->name('teacher.Profile'); 




 Route::get('/change','CangePasswordControllers@passwordchange')->name('teacher.passwordchange'); 






 Route::post('/updatepassword','CangePasswordControllers@Passwordpdate')->name('teacher.Passwordupdate'); 





 Route::get('/student_attandances','studentAttandancesControllers@attandances')->name('student.attandances'); 

 Route::get('/student_atta','studentAttandancesControllers@attans')->name('student.attand'); 




 Route::post('/student_attandances_add','studentAttandancesControllers@attandancadd')->name('student.student_attandances_add'); 

 Route::get('/student_mark','studentmarkControllers@studentmart')->name('studnt.stu'); 


 Route::get('/get-teachert/{id}','studentmarkControllers@techermarck');


        

        Route::get('/search','studentmarkControllers@search')->name('markContr.search');



        Route::post('/store','studentmarkControllers@ststore')->name('markadd.sroty');






        Route::get('/salaryList','SalarymonthlyControllers@salaryList')->name('salaryListte');



        Route::get('/Timetable','TimeTableControllers@Timetable')->name('Time.table');


  










});
});