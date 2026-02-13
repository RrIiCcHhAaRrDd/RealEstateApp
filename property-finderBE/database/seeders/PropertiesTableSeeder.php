<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PropertiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Property::insert([
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '28 Meadow Cr',
                'suburb' => 'Northtown',
                'postcode' => 2000,
                'price' => 650,
                'bedrooms' => 2,
                'bathrooms' => 1, 
                'building' => 'House',
                'url' => 'house_1.jpg',
                'agent' => 'Rosanne Jacobs',
                'office' => 'Northern Realty'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '5 Country Lane',
                'suburb' => 'Northtown',
                'postcode' => 2000,
                'price' => 500,
                'bedrooms' => 3,
                'bathrooms' => 1, 
                'building' => 'House',
                'url' => 'house_2.jpg',
                'agent' => 'Rosanne Jacobs',
                'office' => 'Northern Realty'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '30 Vista st',
                'suburb' => 'Bayview',
                'postcode' => 3000,
                'price' => 1100,
                'bedrooms' => 3,
                'bathrooms' => 2, 
                'building' => 'House',
                'url' => 'house_3.jpg',
                'agent' => 'John Smith',
                'office' => 'Bayside Homes'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '25 Park St',
                'suburb' => 'Northtown',
                'postcode' => 2000,
                'price' => 650,
                'bedrooms' => 2,
                'bathrooms' => 1, 
                'building' => 'Townhouse',
                'url' => 'townhouse_1.jpg',
                'agent' => 'Rosanne Jacobs',
                'office' => 'Northern Realty'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '10 Vista St',
                'suburb' => 'Bayview',
                'postcode' => 3000,
                'price' => 950,
                'bedrooms' => 2,
                'bathrooms' => 2, 
                'building' => 'Townhouse',
                'url' => 'townhouse_2.jpg',
                'agent' => 'John Smith',
                'office' => 'Bayside Homes'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '12 Old Quarter St',
                'suburb' => 'Newcity',
                'postcode' => 1000,
                'price' => 900,
                'bedrooms' => 2,
                'bathrooms' => 2, 
                'building' => 'Townhouse',
                'url' => 'townhouse_3.jpg',
                'agent' => 'Tim Williams',
                'office' => 'Urban Hive'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '13 Beachside Dr',
                'suburb' => 'Bayview',
                'postcode' => 3000,
                'price' => 800,
                'bedrooms' => 2,
                'bathrooms' => 2, 
                'building' => 'Apartment',
                'url' => 'apartment_1.jpg',
                'agent' => 'John Smith',
                'office' => 'Bayside Homes'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '119 City St',
                'suburb' => 'Newcity',
                'postcode' => 1000,
                'price' => 1000,
                'bedrooms' => 1,
                'bathrooms' => 1, 
                'building' => 'Apartment',
                'url' => 'apartment_2.jpg',
                'agent' => 'Kelly Truong',
                'office' => 'Urban Hive'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '278 Central St',
                'suburb' => 'Newcity',
                'postcode' => 1000,
                'price' => 1200,
                'bedrooms' => 2,
                'bathrooms' => 1, 
                'building' => 'Apartment',
                'url' => 'apartment_3.jpg',
                'agent' => 'Kelly Truong',
                'office' => 'Urban Hive'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '22 Sunny Cr',
                'suburb' => 'Newcity',
                'postcode' => 1000,
                'price' => 700,
                'bedrooms' => 2,
                'bathrooms' => 1, 
                'building' => 'Unit',
                'url' => 'unit_1.jpg',
                'agent' => 'Kelly Truong',
                'office' => 'Urban Hive'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '19 Burb St',
                'suburb' => 'Northtown',
                'postcode' => 2000,
                'price' => 430,
                'bedrooms' => 1,
                'bathrooms' => 1, 
                'building' => 'Unit',
                'url' => 'unit_2.jpg',
                'agent' => 'Mark Jacobs',
                'office' => 'Northern Realty'
            ], 
            [
                'created_at' => now(),
                'updated_at' => now(),
                'address' => '7 Meadow Cr',
                'suburb' => 'Northtown',
                'postcode' => 2000,
                'price' => 400,
                'bedrooms' => 1,
                'bathrooms' => 1, 
                'building' => 'Unit',
                'url' => 'unit_3.jpg',
                'agent' => 'Mark Jabobs',
                'office' => 'Northern Realty'
            ]
        ]); 
    }
}
