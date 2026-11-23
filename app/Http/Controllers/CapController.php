<?php

namespace App\Http\Controllers;

use App\Models\Cap;
use App\Models\Mushroom;
use Illuminate\Http\Request;

class CapController extends Controller
{
    //
    public function searchCap(Request $request)
    {
        $search = $request->boolean('searchCapShape');
        $results_id = Cap::where('cap_shape', 'like', '%' . $search . '%')->get()->
        select('mushroom_id')->toArray();
        $results=Mushroom::whereIn('id',$results_id)->get();
        return view('mushrooms.index', ['mushrooms' => $results]);
    }

}
