<?php

namespace App\Http\Controllers;

use App\PropertySearch\PropertySearch;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request) //index method is from the controller resource, and it is used to display a listing of the resource. $request is used to get the data from the request, and it is used to filter the properties based on the search criteria.
        {

            $properties = PropertySearch::apply($request); // Apply the filters // this implies a static method

            return response()->json(['message' => 'Success!Apply', 'data' => $properties]); // Return the filtered results
            //dd($query->toSql(), $query->getBindings()); //debugging the query if needed, this will show the raw SQL query and the bindings used in the query. This is useful for debugging and optimizing the query.

        }

        public function show($id)
        {
        $property = PropertySearch::find($id); // this is controller logic to find a property by its id, and return the details of the property. This is a static method call to the PropertySearch model, which is used to find a property by its id.

        if (!$property) {
            return response()->json(['message' => 'Property not found'], 404);
        }

        return response()->json(['message' => 'Success!,id', 'data' => $property]); // Return the property detailss
    }


}
