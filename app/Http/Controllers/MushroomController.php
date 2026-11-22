<?php

namespace App\Http\Controllers;

use App\Models\Mushroom;
use DB;
use Illuminate\Http\Request;
use Laravel\Pail\ValueObjects\Origin\Console;

class MushroomController extends Controller
{
    //
    public function index()
    {
        $mushrooms = Mushroom::all();
        return view('mushrooms.index', ['mushrooms' => $mushrooms]);
    }
    public function search(Request $request)
    {
        // $name = $request->input('searchName');
        // $edible = $request->input('searchEdible');

        $results=Mushroom::when(
            request('searchName'), function($query, $searchName){
                return $query->where('name', 'like','%'.$searchName."%")->orWhere('genus_name','like','%'.$searchName."%");
            }
        )->
        when(
            request('searchEdible'), function($query, $searchEdible){
                return $query->where('edibility','like','%'.$searchEdible."%");
            }
        )->
        when(
            request('searchBruise'), function($query, $searchBruise){
                return $query->where('has_bruises','like','%'.$searchBruise."%");
            }
        )->
        when(
            request('searchSeason'), function($query, $searchSeason){
                return $query->where('season','like','%'.$searchSeason."%");
            }
        )->
        when(
            request('searchHabitat'), function($query, $searchHabitat){
                return $query->where('habitat','like','%'.$searchHabitat."%");
            }
        )->
        when(
            request('searchSporePrintColor'), function($query, $searchSporePrintColor){
                return $query->where('spore_print','like','%'.$searchSporePrintColor."%");
            }
        )->
        get();
        
        return view('mushrooms.index', ['mushrooms' => $results]);
    }
    public function searchEdible(Request $request)
    {
        $search = $request->input('search');
        print ($request->getContent());
        $results = Mushroom::where('edibility', 'like', '%' . $search . '%')->get();
        return view('mushrooms.index', ['mushrooms' => $results]);
    }
    public function filter(Request $request)
    {
        $search = $request->input('search');
        print ($request->getContent());
        $results = Mushroom::where('name', 'like', '%' . $search . '%')->
            orWhere('book_name', 'like', '%' . $search . '%')->get();
        return view('mushrooms.index', ['mushrooms' => $results]);
    }

    #return attributes

    public function info($id)
    {
        $mushroom = Mushroom::find($id);
        $capshape = [
            'b' => 'bell',
            'c' => 'conical',
            'x' => 'convex',
            'f' => 'flat',
            's' => 'sunken',
            'p' => 'spherical',
            'o' => 'others'

        ];
        $capsurface = [
            'i' => 'fibrous',
            'g' => 'grooves',
            'y' => 'scaly',
            's' => "smooth",
            'd' => 'dry',
            'h' => "shiny",
            'l' => "leathery",
            'k' => 'silky',
            't' => 'sticky',
            'w' => 'wrinkled',
            'e' => 'fleshy'
        ];
        #load from cap
        return view(
            'mushrooms.info',
            [
                'mushroom' => $mushroom,
                'capshape' => $capshape,
                'capsurface' => $capsurface
            ]
        );
    }
}
