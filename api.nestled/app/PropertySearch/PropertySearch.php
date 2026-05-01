<?php

namespace app\PropertySearch;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;

class PropertySearch extends Model
{
    protected $table = 'properties';
    public static function apply(Request $filters) // an instance method
    {
        $property = (new Property)->newQuery();
        /* Instead of doing — $user = (new User)->newQuery(); you can just do $user = User::query(); */

        if($filters->has('search')){
            $searchTerm = $filters->input('search');
            $parts = explode(',',$searchTerm);
            foreach ($parts as $part) {
                $value = strtolower(trim($part));
                if (empty($value)) continue;
                // This creates a nested "AND" group
                    $property->where(function ($query) use ($value) {
                        $loweredValue = strtolower($value);

                        $query->whereRaw('LOWER(address) LIKE ?', ['%'.$loweredValue.'%'])
                            ->orWhereRaw('LOWER(suburb) LIKE ?', ['%'.$loweredValue.'%'])
                            ->orWhereRaw('LOWER(postcode) LIKE ?', ['%'.$loweredValue.'%']);

                    });
            }
        
        }

        if ($filters->has('address')) {
            $address = $filters->input('address');
            $property->whereRaw('LOWER(address) LIKE ?', ['%'.strtolower($address).'%']); // a "contains" search, also case-insensitive
        }

        if ($filters->has('building')) {
            $propertyType = $filters->input('building');
            $property->where('building', $propertyType);
        }

        if ($filters->has('priceMin') && ! $filters->has('priceMax')) {
            $priceMin = $filters->input('priceMin');
            $priceMax = $filters->input('priceMax');
            if (! is_numeric($priceMin)) {
                return response()->json(['error' => 'Invalid price value'], 400);
            }
            $property->where('price', '>=', $priceMin);
        }

        if ($filters->has('priceMax') && ! $filters->has('priceMin')) {
            $priceMin = $filters->input('priceMin');
            $priceMax = $filters->input('priceMax');
            if (! is_numeric($priceMax)) {
                return response()->json(['error' => 'Invalid price value'], 400);
            }
            $property->where('price', '<=', $priceMax);
        }

        if ($filters->has('priceMin') && $filters->has('priceMax')) {
            $priceMin = $filters->input('priceMin');
            $priceMax = $filters->input('priceMax');
            if (! is_numeric($priceMin) && ! is_numeric($priceMax)) {
                return response()->json(['error' => 'Invalid price value'], 400);
            }
            $property->whereBetween('price', [$priceMin, $priceMax]);
        }

        if ($filters->has('bedrooms')) {
            $bedrooms = $filters->input('bedrooms');
            if (! is_numeric($bedrooms)) {
                return response()->json(['error' => 'Invalid bedrooms value'], 400);
            }
            $property->where('bedrooms', '>=', $bedrooms);
        }
        if ($filters->has('bathrooms')) {
            $bathrooms = $filters->input('bathrooms');
            if (! is_numeric($bathrooms)) {
                return response()->json(['error' => 'Invalid bathrooms value'], 400);
            }
            $property->where('bathrooms', '>=', $bathrooms);
        }

        return $property->get();
    }
}
