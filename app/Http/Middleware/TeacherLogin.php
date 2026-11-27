<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Session;
class TeacherLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         if(empty(Session::has('teacherSession'))){


        return redirect('/teacher');
        //teacher create route in login pages
      }      //our session name is teacher okay






        return $next($request);
    }
}
