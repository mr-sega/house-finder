<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HouseController extends Controller
{
    public function search(Request $request)
    {
        $query = DB::table('houses');


        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }


        foreach (['bedrooms', 'bathrooms', 'storeys', 'garages'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }


        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->input('price_max'));
        }


        $houses = $query->get();


        $houses->transform(function ($house) {
            $house->price = (float) $house->price;
            return $house;
        });

        return response()->json($houses);
    }
}
