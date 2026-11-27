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


 
 


// Route::get('shiplu',function(){

//     echo "admin route";
// });

  


Route::get('/admin-login', [App\Http\Controllers\Auth\LoginController::class, 'adminLogin'])->name('admin.login');

//Route::get('/admin/home', [App\Http\Controllers\HomeController::class, 'admin'])->name('admin.home')->middleware('is_admin');



Route::group(['namespace'=>'App\Http\Controllers\Admin', 'middleware' =>'is_admin'], function(){
    Route::get('/admin/home','Admincontrollers@admin')->name('admin.home');
    Route::get('/admin/logout','Admincontrollers@logout')->name('admin.logout');
    Route::get('/admin/password/change','Admincontrollers@PasswordChange')->name('admin.password.change');
    Route::post('/admin/password/update','Admincontrollers@PasswordUpdate')->name('admin.password.update');

 Route::group(['prefix'=>'year'], function(){
      Route::get('/','yearController@index')->name('yeartpi.index');
       Route::post('/store','yearController@store')->name('yearController.store');
       Route::get('/delete/{id}','yearController@destroy')->name('yearController.delete');

       Route::get('/edit/{id}','yearController@edit')->name('sk.edit');

       Route::POST('/update/{id}','yearController@update')->name('year.update');





  
   });






 Route::group(['prefix'=>'class'], function(){
       Route::get('/','classCrontroller@index')->name('class.index');
       Route::post('/store','classCrontroller@store')->name('class.store');
       Route::get('/delete/{id}','classCrontroller@destroy')->name('class.delete');

       Route::get('/edit/{id}','classCrontroller@edit')->name('class.edit');

        Route::POST('/update/{id}','classCrontroller@update')->name('class.update');



Route::get('/activeclass/{id}','classCrontroller@Aactiveclass');

Route::get('/deactivclass/{id}', 'classCrontroller@deactiveclass');



  
   });







 Route::group(['prefix'=>'shift'], function(){
        Route::get('/','shiftCrontroller@index')->name('Shift.index');

        Route::post('/store','shiftCrontroller@store')->name('Shiftert.store');
        Route::get('/delete/{id}','shiftCrontroller@destroy')->name('shiftde.delete');

        Route::get('/edit/{id}','shiftCrontroller@edit')->name('shifter.edit');

         Route::POST('/update/{id}','shiftCrontroller@update')->name('shiftyu.update');





  
   });







 Route::group(['prefix'=>'group'], function(){
        Route::get('/','groupCrontroller@index')->name('group.index');

         Route::post('/store','groupCrontroller@store')->name('groups.store');
         Route::get('/delete/{id}','groupCrontroller@destroy')->name('group.delete');

         Route::get('/edit/{id}','groupCrontroller@edit')->name('grouped.edit');

    Route::POST('/update/{id}','groupCrontroller@update')->name('group_ider.update');





  
   });




 Route::group(['prefix'=>'AssingMonthlyFee'], function(){
        Route::get('/','AssignsFeeController@index')->name('AssignsFeeController.index');
         Route::get('/create','AssignsFeeController@create')->name('AssignsFee.create');

         Route::post('/store','AssignsFeeController@store')->name('AssignsFeeController.store');
     Route::get('/delete/{id}','AssignsFeeController@destroy')->name('AssignsFee.delete');

          Route::get('/edit/{id}','AssignsFeeController@edit')->name('Assign.Assigns');

     Route::POST('/update/{id}','AssignsFeeController@update')->name('Ass.update');





  
   });










 Route::group(['prefix'=>'monthlyFreeCollection'], function(){
        Route::get('/','AssignsFeeController@collectionindex')->name('collectionindex.index');

             Route::get('/freecreate','AssignsFeeController@freecreate')->name('Afreecreate');

         Route::post('/monthly-store','AssignsFeeController@monthlystore')->name('monthlystor');

    Route::get('/list','AssignsFeeController@collectlist')->name('list');
  Route::get('/listcheck','AssignsFeeController@listcheck')->name('listcheck');

  Route::get('printlist/{Monthly_free}','AssignsFeeController@printlist')->name('printlist');


     Route::get('/delete/{id}','AssignsFeeController@printlistdelecte')->name('printlist.delete');





  
   });










 Route::group(['prefix'=>'subject'], function(){
        Route::get('/','subjectController@index')->name('subjectController.index');

        Route::post('/store','subjectController@store')->name('subjectController.store');
        Route::get('/delete/{id}','subjectController@destroy')->name('rtdelete');

        Route::get('/edit/{id}','subjectController@edit')->name('subjectC.edit');

         Route::POST('/update/{id}','subjectController@update')->name('subje.update');





  
   });
































































 Route::group(['prefix'=>'assingsubject'], function(){
        Route::get('/','AssingSubjectController@index')->name('AssingSubjectController.index');

        Route::get('/create','AssingSubjectController@create')->name('Ass.create');


        Route::post('/store','AssingSubjectController@store')->name('Ass.store');



        Route::get('/delete/{id}','AssingSubjectController@destroy')->name('destroy.io');

      




  
   });












 Route::group(['prefix'=>'admission'], function(){
        Route::get('/online-Admissions-free-details','admissionsControllers@index')->name('details.index');

       Route::get('/online-Admissions-details','admissionsControllers@Admissions')->name('Admissions.index');


       Route::get('/online-Admissions/{id}','admissionsControllers@delete')->name('online.io');

       Route::get('/online-pay/{id}','admissionsControllers@serdelete')->name('paymet.io');



  Route::get('/offline-Admissions','OfflineAdmissionsController@offline')->name('offline.index');


 Route::get('/cretifacate/{id}','OfflineAdmissionsController@certificatet')->name('certifi.stud');


      


  Route::get('/create-Admissions','OfflineAdmissionsController@create')->name('createOffline.index');


  Route::post('/store','OfflineAdmissionsController@store')->name('dgd.store');


       Route::get('/offline-Admission-delete/{id}','OfflineAdmissionsController@ddddelete')->name('ofdelete.io');
      
       Route::get('/edit/{id}','OfflineAdmissionsController@edit')->name('of.edit');

       Route::post('/update/{id}','OfflineAdmissionsController@update')->name('uy.update');


Route::get('/print','admissionsControllers@print')->name('pay.print');

 Route::get('/pri/{id}','admissionsControllers@alprint')->name('po.print');
 Route::get('/onprint/{id}','admissionsControllers@onlineadmissionprint')->name('onadprint');


  
   });









 Route::group(['prefix'=>'RollGranarate'], function(){
        Route::get('/','RollGeanarageController@index')->name('RollGeanarag.index');

        Route::get('/tyter','RollGeanarageController@create')->name('sdf.dyfr');

  Route::post('/store', 'RollGeanarageController@store')->name('roll.store');

       Route::get('/promot','RollGeanarageController@promot')->name('RollGeanarag.promot');

       Route::get('/edit/{id}','RollGeanarageController@editer')->name('et.edit');

       Route::post('/update/{id}','RollGeanarageController@wertupdate')->name('yyuuy.update');

      
  

 Route::get('/bdpayment', 'RollGeanarageController@sdpayment')->name('paymentgetwayBDController.index');

 Route::post('/Aamarpay', 'RollGeanarageController@Aamarpay')->name('Aamarpay.store');


  
   });

























 Route::group(['prefix'=>'studentExamFree'], function(){


Route::get('/','StudentFeeCollectionsController@ssindex')->name('Studindex');




Route::post('/store','StudentFeeCollectionsController@store')->name('exa.store');


      
        Route::get('/editexamtype/{id}','StudentFeeCollectionsController@edit')->name('editexamtype');


      
        Route::post('/update/{id}','StudentFeeCollectionsController@update')->name('eaxtyupdate');

////assingexam freee


Route::get('/assing','StudentFeeCollectionsController@eamtyindex')->name('examStudindex');


Route::get('/examTypecreate','StudentFeeCollectionsController@examTypecreate')->name('examFreeas.create');


    Route::get('/treeef/{id}','StudentFeeCollectionsController@destroy')->name('rttpi');





Route::post('/asStore','StudentFeeCollectionsController@asStore')->name('Assigexaert.store');

Route::get('/delete/{id}','StudentFeeCollectionsController@deleteexam')->name('trexam');

//////Free Collection


Route::get('/Collection','StudentFeeCollectionsController@erCollection')->name('frCollection');


Route::get('/feeeCollection','StudentFeeCollectionsController@feeertCollection')->name('gtdsghgs');  



Route::post('/ExamfeeeCollection','StudentFeeCollectionsController@exameertCollection')->name('exam.store');

//////check exam freee



Route::get('/check','StudentFeeCollectionsController@check')->name('checkExamFree');




Route::get('/checklist','StudentFeeCollectionsController@listcheck')->name('checkEx.list');



  
   });








 Route::group(['prefix'=>'studentgetpoint'], function(){
        Route::get('/','getpointController@index')->name('getpointConer.index');

        Route::get('/create','getpointController@create')->name('getpointController.create');


        Route::post('/store','getpointController@store')->name('getpointC.store');
     Route::get('/edit/{id}','getpointController@edit')->name('getpointController.edit');

       Route::post('/update/{id}','getpointController@update')->name('getpointController.update');


        // Route::get('/delete/{id}','AssingSubjectController@destroy')->name('destroy.io');

      




  
   });

 


////////////////////mark
 Route::get('/get-mark/{id}','markController@Getmark');


 Route::group(['prefix'=>'mark'], function(){
        Route::get('/','markController@index')->name('markController.index');


        

        Route::get('/search','markController@search')->name('markController.search');


        Route::post('/store','markController@store')->name('markontroller');
 Route::get('/update','markController@update')->name('markController.update');


        Route::get('/searchupdate','markController@searchupdate')->name('mar.update');


        Route::post('/spiupdate','markController@spiupdate')->name('spiupdate.pou');

     // Route::get('/edit/{id}','getpointController@edit')->name('getpointController.edit');

     //   Route::post('/update/{id}','getpointController@update')->name('getpointController.update');


        // Route::get('/delete/{id}','AssingSubjectController@destroy')->name('destroy.io');

      




  
   });






 Route::group(['prefix'=>'marksheet'], function(){
        Route::get('/','marksheetController@index')->name('marksheetController.index');
      Route::get('/marksheet','marksheetController@marksheet')->name('marksheetCo.marksheet');



      




  
   });


       Route::group(['prefix'=>'AllResultstudent'], function(){
        Route::get('/','ResultAllController@index')->name('ResultAllController.index');
          Route::get('/result','ResultAllController@result')->name('ResultAllController.reult');

  
   });




     Route::group(['prefix'=>'studentidcard'], function(){
        Route::get('/','StudentIdCardController@index')->name('StudentIdCardController.index');
         Route::get('/student-id-card','StudentIdCardController@idcard')->name('StudentIdCard.card');

  
   });




     Route::group(['prefix'=>'AddEmployee'], function(){
        Route::get('/','DesignutreController@index')->name('DesignutreController.index');
      Route::post('/store','DesignutreController@store')->name('DesignutreController.store');

 Route::get('delete/{id}','DesignutreController@delete')->name('DesignutreCon.delete');
Route::get('edit/{id}','DesignutreController@edit')->name('DesignutreCon.edit');

      Route::post('update/{id}','DesignutreController@update')->name('DesignutreController.update');



  
   });










   Route::group(['prefix'=>'employeeCreate'], function(){
        Route::get('/','EmployeeController@index')->name('EmployeeController.index');
         Route::get('/create','EmployeeController@create')->name('EmployeeController.create');

   Route::post('/store','EmployeeController@store')->name('store.sdgd');

       Route::get('edit/{id}','EmployeeController@edit')->name('edit.sddwed');


   Route::post('update/{id}','EmployeeController@update')->name('update.em');
      Route::get('delete/{id}','EmployeeController@delete')->name('delete.delete');


       Route::get('print/{id}','EmployeeController@print')->name('print.print');









       Route::get('increamentSalary/{id}','EmployeeController@increamentSalary')->name('increamentSalary.print');


   Route::post('increament/{id}','EmployeeController@increament')->name('update.increament');

  
   });







      Route::group(['prefix'=>'EmployeeLeave'], function(){
        Route::get('/','EmployeeLeaveController@index')->name('EmployeeLeaveController.index');

         Route::get('/create','EmployeeLeaveController@create')->name('EmployeeLeaveController.create');


         Route::post('/store','EmployeeLeaveController@store')->name('EmployeeLea.store');
       

  
   });






















     Route::group(['prefix'=>'EmployeeAttandances'], function(){
        Route::get('/','AttandancesControllerEmployee@index')->name('AttandancesControployee.index');


          Route::get('/create','AttandancesControllerEmployee@create')->name('AttandancesControployee.create');



          Route::post('/store','AttandancesControllerEmployee@store')->name('Attandences.store');
    


     
     

  
   });





       Route::group(['prefix'=>'EmployeeSalary'], function(){
        Route::get('/','EmployeeSalaryController@index')->name('EmployeeSalaryController.index');



         Route::get('/create','EmployeeSalaryController@create')->name('EmployeeSalaryController.create');


          Route::get('/salary','EmployeeSalaryController@salary')->name('EmployeeSalaryController.salary');


          Route::post('/store','EmployeeSalaryController@store')->name('EmployeeSalr.store');

  
   });







////othercost
           Route::group(['prefix'=>'Othercost'], function(){
    Route::get('/','otherCostController@index')->name('otherCostController.index');
           Route::post('/store','otherCostController@store')->name('otherCostController.store'); 

  
   });

////Employee Report
           Route::group(['prefix'=>'EmployeeReport'], function(){


    Route::get('/','ReportEmployeeController@index')->name('ReportEmployeeController.index');



Route::get('/ereport','ReportEmployeeController@eRepoet')->name('ReportEmer.eRepoet');









  

  
   });

///ClassRooms



    Route::group(['prefix'=>'ClassRooms'], function(){


    Route::get('/','classRoomController@index')->name('TclassRoomController');

   
    Route::post('/store','classRoomController@store')->name('TclassRoomController.store');
 Route::get('/delete/{id}','classRoomController@delete')->name('TclassRoomCont.delete');

    Route::get('/edit/{id}','classRoomController@edit')->name('TclassRoomController.edit');


 Route::post('/update/{id}','classRoomController@update')->name('TclassRoom.update');







  
             });




///TimeTable

 Route::get('/get-idno/{id}','TimeTableControllers@teacherid');


    Route::group(['prefix'=>'TimeTable'], function(){


    Route::get('/','TimeTableControllers@index')->name('TimeTaContro.inde');

     Route::get('/create','TimeTableControllers@create')->name('TimeTaContro.create');

     Route::post('/store','TimeTableControllers@store')->name('TimeTaControstore');

    Route::get('/routing','TimeTableControllers@routing')->name('TimeTaCrouting');






    Route::get('/rout/{id}','TimeTableControllers@delete')->name('TimeTaCro.uting');

  
             });






    Route::group(['prefix'=>'studentAttandancesReport'], function(){


    Route::get('/','studentAttandancesController@index')->name('studentAtController');


    Route::get('/SReport','studentAttandancesController@Repoet')->name('studentAt.Controller');

    Route::get('/student-Attandances-List','studentAttandancesController@studentAttandancesList')->name('List.Controller');


    Route::get('/studentAtta','studentAttandancesController@studentAttandat')->name('Li.roller');


  
             });






 Route::group(['prefix'=>'notices'], function(){

   Route::get('/','noticesControllers@index')->name('notices.Controllers');

   Route::get('/create','noticesControllers@create')->name('ertryy.createControllers');

    Route::post('/store','noticesControllers@store')->name('teConstore');




Route::get('/activenotice/{id}','noticesControllers@activenotice');

Route::get('/deactivenotices/{id}', 'noticesControllers@noativenotice');

Route::get('/delete/{id}', 'noticesControllers@delete')->name('no.tices');


  
             });




 Route::group(['prefix'=>'Institute'], function(){

   Route::get('/','InstituteControllers@index')->name('Insti.tuteControllers');

    Route::get('/create','InstituteControllers@create')->name('Insticr.eate');
  Route::post('/store','InstituteControllers@store')->name('store.eat');

Route::get('/activephoto/{id}','InstituteControllers@activephoto');

Route::get('/deactivephoto/{id}', 'InstituteControllers@noativephoto');

Route::get('/delete/{id}', 'InstituteControllers@delete')->name('nInstituteCos');



  
             });










 Route::get('/get-head/{id}','HeadTeacherController@hedteacherid');

  Route::group(['prefix'=>'HeadTeacher'], function(){

   Route::get('/','HeadTeacherController@index')->name('head.index');

 
    Route::get('/create','HeadTeacherController@create')->name('HeadTeacher.create');


      Route::post('/store','HeadTeacherController@store')->name('headiu.store');

 Route::get('/activeHeadTeacher/{id}','HeadTeacherController@AactiveHead');

 Route::get('/deactiveHeadTeacher/{id}', 'HeadTeacherController@donoativHead');


 Route::get('/delete/{id}', 'HeadTeacherController@delete')->name('destory.dhead');




  
             });




























  Route::group(['prefix'=>'Video'], function(){

   Route::get('/','videoControllers@index')->name('video.lers');

 
   Route::get('/create','videoControllers@create')->name('vido.create');
     Route::post('/store','videoControllers@store')->name('vidostore');

Route::get('/activevideo/{id}','videoControllers@Aactivevideo');

Route::get('/deactivevideo/{id}', 'videoControllers@donoativevideo');
Route::get('/delete/{id}', 'videoControllers@delete')->name('vi.ds');



  
             });
















  Route::group(['prefix'=>'pincipals'], function(){

   Route::get('/','FrontentControllers@index')->name('FrontentCon.trollers');

 
   Route::get('/create','FrontentControllers@create')->name('prin.create');


    Route::post('/store','FrontentControllers@store')->name('principalstore');

 Route::get('/activeprincipla/{id}','FrontentControllers@Aactiveprincipla');

 Route::get('/deactiveprincipla/{id}', 'FrontentControllers@detiveprincipla');
////vices principal status

 Route::get('/activevicesprincipla/{id}','FrontentControllers@activevices');

 Route::get('/deactivevicesprincipla/{id}', 'FrontentControllers@deactivices');

 Route::get('/delete/{id}', 'FrontentControllers@delete')->name('pin.gh');



  
             });




     
////admitcartganarated




  Route::group(['prefix'=>'assingadmitcard'], function(){

   Route::get('/','admitcartcontroller@index')->name('admitcard');

 
    Route::get('/admitcardassings','admitcartcontroller@search')->name('search.admit');
     Route::post('/store','admitcartcontroller@store')->name('admit.sub');




Route::get('/status','admitcartcontroller@cardadmitactive')->name('activeadmitcard');  


 Route::post('/admitstatus','admitcartcontroller@statusstore')->name('admit.status');




Route::get('/addelete','admitcartcontroller@dindex')->name('d.imhh'); 


Route::get('/destroySearch','admitcartcontroller@destroyty')->name('destroyadmin'); 

 Route::get('/delete', 'admitcartcontroller@delete')->name('add.deleted');



// Route::get('/activevideo/{id}','videoControllers@Aactivevideo');

// Route::get('/deactivevideo/{id}', 'videoControllers@donoativevideo');
// Route::get('/delete/{id}', 'videoControllers@delete')->name('vi.ds');



  
             });
















  Route::group(['prefix'=>'admitcardDownload'], function(){

   Route::get('/','AdmitcarddownloadController@index')->name('admit.dowln');

 
     Route::get('/admitdownload','AdmitcarddownloadController@search')->name('st.admitdown');











  
             });






  Route::group(['prefix'=>'AllStudentList'], function(){

   Route::get('/','AllListStudentController@index')->name('AlllistStudent');

 


   Route::get('/AllstudentList','AllListStudentController@search')->name('liststudent.search');









  
             });









  Route::group(['prefix'=>'UserRoleAdmin'], function(){

    Route::get('/','roleController@index')->name('userrole');

 
 Route::get('/create','roleController@create')->name('us.createrole');

   
 
 Route::post('/roleadd','roleController@addrolestore')->name('rustore');

 
 Route::get('/delete/{id}','roleController@delete')->name('delete.cedidelete');
 Route::get('/edit/{id}','roleController@edit')->name('edit.cediterole');
 Route::post('/update/{id}','roleController@update')->name('upd.cedole');




  
             });














  
    });