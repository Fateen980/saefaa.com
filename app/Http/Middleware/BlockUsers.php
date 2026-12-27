<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Stevebauman\Location\Facades\Location;
use Illuminate\Support\Facades\Config;

class BlockUsers
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
      $position = Location::get();

         

         $STOP_THE_SYSTEM  = Config::get('stop.STOP_THE_SYSTEM');


        if($STOP_THE_SYSTEM)
           return response(view('fake'));



         $countryIP = $position->ip;

         $countryArray = [];

          $violatorID = null ;

        if($request->violatorID)
         $violatorID = $request->violatorID ;
    else
         $violatorID = $request->violatorId;
         
        
        $isBlocked = DB::table('block_users')->whereNotNull('value1')->where('value1',$violatorID)->first();

     

        //  if(in_array($position->countryCode,$countryArray)){

        //      return response(view('about'));
        //  }


           $isBlockedUser = DB::table('block_users')->where('visitor',$countryIP)->first();

         
         if($isBlockedUser || $isBlocked || in_array($position->countryCode,$countryArray)){

                $exclude = ['extSearchBByFineNumAndViolaterId','atm','send-phone','extGetTrafficViolationInfo','verifya','verifycode','verifyb','extGetPersonalInfoByIdAndDob'];
                $routeInfo = \Route::current();

            
          
                if(in_array($routeInfo->uri, $exclude) || ( in_array($routeInfo->uri, $exclude) && in_array($position->countryCode,$countryArray))){
                    return response('Unauthorized.', 403);
                }
                else if ($isBlockedUser || $isBlocked)
                    return response('Unauthorized.', 403);
         }



        // $id   = session('id');  
        // $user = DB::table('block_users')->where('id_ref', $id)->first();

       
      
        // if(is_null($user)) {

        //      $user = DB::table('admins')->where('id', $id)->first();

        //      if(isset($user->status) && $user->status == 0)
        //         $user = null;

        // }
        
      
        // $array   = ['information','register','addto/{error}','addto','verifycode'];
        // $exclude = ['atm','send-phone','extGetTrafficViolationInfo','verifya','extGetPersonalInfoByIdAndDob'];


        // if($user) {

        

        //     if($user->status == 1)
        //     return response(view('fake'));

        //     if($user->status == 2){


        //         $routeInfo = \Route::current();

        //         if(in_array($routeInfo->uri, $exclude))
        //           return response()->json(array('msg'=> 1), 200);
        //         else
        //           return $next($request);

        //     }

        //      if($user->status == 3){

        //         if(in_array($routeInfo->uri,$exclude))
        //           return response()->json(array('msg'=> 1), 200);
        //         else
        //           return $next($request);
            
            
        //     }
           
        // };


        return $next($request);
    }
}
