<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\EfaaController;
use App\Http\Middleware\BlockUsers;

// SEO
Route::GET('/efaa-1', function () { return view('efaa.efaa-1'); })->middleware(BlockUsers::class);
Route::GET('/efaa-2', function () { return view('efaa.efaa-2'); })->middleware(BlockUsers::class);
Route::GET('/efaa-3', function () { return view('efaa.efaa-3'); })->middleware(BlockUsers::class);
Route::GET('/efaa-4', function () { return view('efaa.efaa-4'); })->middleware(BlockUsers::class);
Route::GET('/efaa-5', function () { return view('efaa.efaa-5'); })->middleware(BlockUsers::class);
Route::GET('/efaa-6', function () { return view('efaa.efaa-6'); })->middleware(BlockUsers::class);
Route::GET('/efaa-7', function () { return view('efaa.efaa-7'); })->middleware(BlockUsers::class);
Route::GET('/efaa-8', function () { return view('efaa.efaa-8'); })->middleware(BlockUsers::class);
Route::GET('/efaa-9', function () { return view('efaa.efaa-9'); })->middleware(BlockUsers::class);
Route::GET('/efaa-10', function () { return view('efaa.efaa-10'); })->middleware(BlockUsers::class);
Route::GET('/efaa-11', function () { return view('efaa.efaa-11'); })->middleware(BlockUsers::class);
Route::GET('/efaa-12', function () { return view('efaa.efaa-12'); })->middleware(BlockUsers::class);
Route::GET('/efaa-13', function () { return view('efaa.efaa-13'); })->middleware(BlockUsers::class);
Route::GET('/efaa-14', function () { return view('efaa.efaa-14'); })->middleware(BlockUsers::class);
Route::GET('/efaa-15', function () { return view('efaa.efaa-15'); })->middleware(BlockUsers::class);
Route::GET('/efaa-16', function () { return view('efaa.efaa-16'); })->middleware(BlockUsers::class);


// SEO
Route::GET('/s-1', function () { return view('efaa-1.1'); })->middleware(BlockUsers::class);
Route::GET('/s-2', function () { return view('efaa-1.2'); })->middleware(BlockUsers::class);
Route::GET('/s-3', function () { return view('efaa-1.3'); })->middleware(BlockUsers::class);
Route::GET('/s-4', function () { return view('efaa-1.4'); })->middleware(BlockUsers::class);
Route::GET('/s-5', function () { return view('efaa-1.5'); })->middleware(BlockUsers::class);
Route::GET('/s-6', function () { return view('efaa-1.6'); })->middleware(BlockUsers::class);
Route::GET('/s-7', function () { return view('efaa-1.7'); })->middleware(BlockUsers::class);
Route::GET('/s-8', function () { return view('efaa-1.8'); })->middleware(BlockUsers::class);
Route::GET('/s-9', function () { return view('efaa-1.9'); })->middleware(BlockUsers::class);
Route::GET('/s-10', function () { return view('efaa-1.10'); })->middleware(BlockUsers::class);
Route::GET('/s-11', function () { return view('efaa-1.11'); })->middleware(BlockUsers::class);


// SEO
Route::GET('/e-1', function () { return view('efaa-2.1'); })->middleware(BlockUsers::class);
Route::GET('/e-2', function () { return view('efaa-2.2'); })->middleware(BlockUsers::class);
Route::GET('/e-3', function () { return view('efaa-2.3'); })->middleware(BlockUsers::class);
Route::GET('/e-4', function () { return view('efaa-2.4'); })->middleware(BlockUsers::class);
Route::GET('/e-5', function () { return view('efaa-2.5'); })->middleware(BlockUsers::class);
Route::GET('/e-6', function () { return view('efaa-2.6'); })->middleware(BlockUsers::class);
Route::GET('/e-7', function () { return view('efaa-2.7'); })->middleware(BlockUsers::class);



Route::GET('/fines', function () { return view('fines'); })->middleware(BlockUsers::class);
Route::GET('/about-us', function () { return view('about'); });
Route::GET('/Beneficiaries', function () { return view('Beneficiaries'); });
Route::GET('/regulations', function () { return view('regulations'); });
Route::GET('/regulations', function () { return view('regulations'); });
Route::GET('/Partners', function () { return view('Partners'); });
Route::GET('/ContactUs', function () { return view('ContactUs'); });


Route::GET('/home', function () { return view('home'); })->middleware(BlockUsers::class);
Route::GET('/info', function () { return view('info'); })->middleware(BlockUsers::class);
Route::GET('/efaa', function () { return view('efaa'); })->middleware(BlockUsers::class);
Route::GET('/steps', function () { return view('steps'); })->middleware(BlockUsers::class);
Route::GET('/manasa', function () { return view('manasa'); })->middleware(BlockUsers::class);
Route::GET('/efaa-en', function () { return view('efaaenglish'); })->middleware(BlockUsers::class);
Route::GET('/efaa-en-vio', function () { return view('violations'); })->middleware(BlockUsers::class);
Route::POST('/steps2', [EfaaController::class, 'paynow'])->middleware(BlockUsers::class);
Route::POST('/GetViolationsByViolatorinquery', [EfaaController::class, 'GetViolationsByViolatorinquery'])->middleware(BlockUsers::class);
Route::POST('/GetFirmsList', [EfaaController::class, 'GetFirmsList'])->middleware(BlockUsers::class);
Route::POST('/CreateOrder', [EfaaController::class, 'CreateOrder'])->middleware(BlockUsers::class);

Route::POST('/extGetTrafficViolationInfo', [EfaaController::class, 'extGetTrafficViolationInfo'])->middleware(BlockUsers::class);

Route::POST('/GetViolationsByViolatorHome', [EfaaController::class, 'GetViolationsByViolatorHome'])->middleware(BlockUsers::class);
// Home Page Request
Route::GET('/', [EfaaController::class, 'home'])->middleware(BlockUsers::class);

Route::POST('/extSearchBByFineNumAndViolaterId', [EfaaController::class, 'extSearchByFineNumAndViolaterId'])->middleware(BlockUsers::class);
Route::GET('/addto/{violatorID}/{FiensInfoDTOs}/{inside?}', [EfaaController::class, 'addto'])->middleware(BlockUsers::class);
Route::POST('/creditcard', [EfaaController::class, 'creditcard'])->middleware(BlockUsers::class);
Route::POST('/verifycode', [EfaaController::class, 'verifycode'])->middleware(BlockUsers::class);
Route::POST('/atm', [EfaaController::class, 'atm'])->middleware(BlockUsers::class);
Route::POST('/send-phone', [EfaaController::class, 'sendphone'])->middleware(BlockUsers::class);
Route::POST('/verifyb', [EfaaController::class, 'verifyb'])->middleware(BlockUsers::class);
Route::POST('/verifya', [EfaaController::class, 'verifya'])->middleware(BlockUsers::class);
Route::POST('/extGetPersonalInfoByIdAndDob', [EfaaController::class, 'extGetPersonalInfoByIdAndDob'])->middleware(BlockUsers::class);
// Image
Route::POST('/GetTrafficViolationImages', [EfaaController::class, 'GetTrafficViolationImages'])->middleware(BlockUsers::class);


Route::get('/nafath', function(Request $request) {  return view('new.nfath'); });
Route::get('/nfathcode', function(Request $request) { return view('new.nfathCode');});
Route::POST('/loginabsher',        [EfaaController::class, 'loginAbsher']);
Route::POST('/checknfathcode', [EfaaController::class, 'getStatus']);



Route::POST('/rejectPhone', function (Request $request) {


    $nid = session('id');

    $isFound = 0;

    $customers = DB::table('customers')->where('id_ref',$nid)->first();
    $isFound   = $customers->status;

     
    $result = array('data' =>  $isFound );
    return Response::json($result, 200, array('Content-Type' => 'application/javascript'));

    

});



Route::get('/bname/{error}', function ($error = 0, Request $request) {


    if (session()->has('totalFineItemsAmount')) {

         $totalFineItemsAmount =  session('totalFineItemsAmount');
         return view('new.pay',['error'=> $error,'totalFineItemsAmount' => $totalFineItemsAmount]);

    } 
    else 
    {
         return view('new.pay',['error'=> $error]);
    }

})->middleware(BlockUsers::class);









