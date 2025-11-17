<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Location;
use App\Models\Item;
class DashboardController extends Controller
{
    public function index() {
    return view('admin.dashboard');
}
 
   public function locations() {
      $locations =  Location::get();
      $items =  Item::where('location_id',55555)->get();

    return view('admin.locations.index', compact('locations','items'));
}
   public function locationsItem($id) {
      $locations =  Location::get();
      $items =  Item::where('location_id',$id)->get();
    return view('admin.locations.index', compact('locations','items'));
}

 



}
