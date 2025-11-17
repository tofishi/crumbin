<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;
class UserController extends Controller
{
    


    public function report() {
         
        $locations =  Location::get();
        return view('admin.reports.create',compact('locations'));

        }
   


}
