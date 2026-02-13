<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PropertySearch\PropertySearch; 
use App\Models\Property;

class PropertyController extends Controller
{
    public function index(Request $request)
    {

        $properties = PropertySearch::apply($request); // Apply the filters // this implies a static method

        return response()->json(['message' => 'Success!' , 'data' => $properties]); // Return the filtered results

        //return PropertySearch::apply($request);

    }

}