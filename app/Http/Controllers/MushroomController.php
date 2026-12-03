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

        $results = Mushroom::when(
            request('searchName'),
            function ($query, $searchName) {
                return $query->where('name', 'like', '%' . $searchName . "%")->orWhere('genus_name', 'like', '%' . $searchName . "%");
            }
        )->
            when(
                request('searchEdible'),
                function ($query, $searchEdible) {
                    return $query->where('edibility', 'like', '%' . $searchEdible . "%");
                }
            )->
            when(
                request('searchBruise'),
                function ($query, $searchBruise) {
                    return $query->where('has_bruises', 'like', '%' . $searchBruise . "%");
                }
            )->
            when(
                request('searchSeason'),
                function ($query, $searchSeason) {
                    return $query->where('season', 'like', '%' . $searchSeason . "%");
                }
            )->
            when(
                request('searchHabitat'),
                function ($query, $searchHabitat) {
                    return $query->where('habitat', 'like', '%' . $searchHabitat . "%");
                }
            )->
            when(
                request('searchSporePrintColor'),
                function ($query, $searchSporePrintColor) {
                    return $query->where('spore_print', 'like', '%' . $searchSporePrintColor . "%");
                }
            )->
            get();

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
        $capshape=include('C:\xampp\htdocs\mushrooms\database\data\label_maps.php');

        // $capshape = [
        //     'b' => 'bell',
        //     'c' => 'conical',
        //     'x' => 'convex',
        //     'f' => 'flat',
        //     's' => 'sunken',
        //     'p' => 'spherical',
        //     'o' => 'others',
        //     'd'=> 'depressed',
        //     '?'=>'indeterminate',
        //     'e'=>'elongated',
        //     'r'=>'branching'

        // ];
        $capsurface = [
            'f'=>'none',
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
            'e' => 'fleshy',
            '?'=>'indeterminate'
        ];
        $available_colors = [
            'n' => 'brown',
            'b' => 'buff',
            "g" => 'gray',
            'r' => 'green',
            'p' => 'pink',
            'u' => 'purple',
            'e' => 'red',
            'w' => 'white',
            'y' => 'yellow',
            'l' => 'blue',
            'o' => 'orange',
            'k' => 'black',
            'f'=>'none',
            '?'=>'indeterminate'
        ];
        $gillAttachment=[
            'a' => 'adnate',
            'x'=>'adnexed',
            'd'=>'decurrent',
            'e'=> 'free',
            's'=>'sinuate',
            'p'=>'pores',
            'f'=>'none',
            '?'=>'unknown'
        ];
        $gillSpacing=[
            'c'=>'close',
            'd'=>'distant',
            '?'=>'indeterminate',
            'f'=>'No gills'
        ];

        $stemRoot=[
            'b'=>'bulbous',
            's'=>'swollen',
            'c'=>'club',
            'u'=>'cup',
            'e'=>'equal',
            'z'=>'rhizomorphs',
            'r'=>'rooted',
            '?'=>'indeterminate',
            'f'=>'indeterminate'
        ];
        $ringType=[
            'c'=>'cobwebby',
            'e'=>'evanescent',
            'r'=>'flaring',
            'g'=>'grooved',
            'l'=>'large',
            'p'=>'pendant',
            's'=>'sheathing',
            'z'=>'zone',
            'y'=>'scaly',
            'm'=>'movable',
            'n'=>'none',
            '?'=>'unknown',
            'f'=>'indeterminate'
        ];
        $veilType=[
        'u'=>'universal',
        'p'=>'partial',
        '?'=>'indeterminate'
        ];

        $habitats=[
            'g'=>'grasses',
            'l'=>'leaves',
            'm'=>'meadows',
            'p'=>'paths',
            'h'=>'heaths',
            'u'=>'urban',
            'w'=>'waste',
            'd'=>'woods',
            '?'=> 'indeterminate'
        ];

        #load from cap
        return view(
            'mushrooms.info',
            [
                'mushroom' => $mushroom,
                'capshape' => $capshape,
                'capsurface' => $capsurface,
                'available_colors'=>$available_colors,
                'gillA'=>$gillAttachment,
                'gillSpacing'=>$gillSpacing,
                'stemRoot'=>$stemRoot,
                'ringType'=>$ringType,
                'veilType'=>$veilType,
                'habitats'=>$habitats
            ]
        );
    }
}
