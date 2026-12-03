<?php

namespace App\Http\Controllers;

use App\Models\Mushroom;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $filters = $request->validate([
            'searchName' => ['nullable', 'string', 'max:100'],
            'searchEdible' => ['nullable', Rule::in(['e', 'i', 'p'])],
            'searchBruise' => ['nullable', Rule::in(['0', '1'])],
            'searchSeason' => ['nullable', Rule::in(['s', 'u', 'a', 'w'])],
            'searchHabitat' => ['nullable', Rule::in(['g', 'l', 'm', 'p', 'h', 'u', 'w', 'd'])],
            'searchSporePrintColor' => ['nullable', Rule::in(['n', 'b', 'g', 'r', 'p', 'u', 'e', 'w', 'y', 'l', 'o', 'k', 'f', '?'])],
        ]);

        $mushrooms = Mushroom::query()
            ->when($filters['searchName'] ?? null, function (Builder $query, string $searchName) {
                $query->where(function (Builder $query) use ($searchName) {
                    $query->where('name', 'like', '%' . $searchName . '%')
                        ->orWhere('genus_name', 'like', '%' . $searchName . '%');
                });
            })
            ->when($filters['searchEdible'] ?? null, function (Builder $query, string $edibility) {
                $query->where('edibility', $edibility);
            })
            ->when(
                array_key_exists('searchBruise', $filters) && $filters['searchBruise'] !== null,
                function (Builder $query) use ($filters) {
                    $query->where('has_bruises', $filters['searchBruise']);
                }
            )
            ->when($filters['searchSeason'] ?? null, function (Builder $query, string $season) {
                $query->whereJsonContains('season', $season);
            })
            ->when($filters['searchHabitat'] ?? null, function (Builder $query, string $habitat) {
                $query->whereJsonContains('habitat', $habitat);
            })
            ->when($filters['searchSporePrintColor'] ?? null, function (Builder $query, string $color) {
                $query->whereJsonContains('spore_print', $color);
            })
            ->get();

        return view('mushrooms.index', ['mushrooms' => $mushrooms]);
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
