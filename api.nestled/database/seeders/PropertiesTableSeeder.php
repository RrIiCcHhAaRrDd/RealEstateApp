<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Property::insert([
            // --- WERRIBEE (3030) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Watton St', 'suburb' => 'Werribee', 'postcode' => 3030, 'price' => 580, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '45 Synnot St', 'suburb' => 'Werribee', 'postcode' => 3030, 'price' => 720, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Railway Ave', 'suburb' => 'Werribee', 'postcode' => 3030, 'price' => 850, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- TARNEIT (3029) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Hummingbird Blvd', 'suburb' => 'Tarneit', 'postcode' => 3029, 'price' => 550, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Sayers Rd', 'suburb' => 'Tarneit', 'postcode' => 3029, 'price' => 740, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Penrose Prom', 'suburb' => 'Tarneit', 'postcode' => 3029, 'price' => 890, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- POINT COOK (3030) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '102 Boardwalk Blvd', 'suburb' => 'Point Cook', 'postcode' => 3030, 'price' => 610, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Sanctuary Lakes Blvd', 'suburb' => 'Point Cook', 'postcode' => 3030, 'price' => 880, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '55 Tom Roberts Pde', 'suburb' => 'Point Cook', 'postcode' => 3030, 'price' => 1050, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- LAVERTON (3028) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '4 Aviation Rd', 'suburb' => 'Laverton', 'postcode' => 3028, 'price' => 520, 'bedrooms' => 1, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '11 Lohse St', 'suburb' => 'Laverton', 'postcode' => 3028, 'price' => 690, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '3 McCormack St', 'suburb' => 'Laverton', 'postcode' => 3028, 'price' => 810, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- WILLIAMSTOWN (3016) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '88 Nelson Pl', 'suburb' => 'Williamstown', 'postcode' => 3016, 'price' => 950, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Ferguson St', 'suburb' => 'Williamstown', 'postcode' => 3016, 'price' => 1350, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 The Strand', 'suburb' => 'Williamstown', 'postcode' => 3016, 'price' => 1850, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- KOROROIT (3023) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '17 Tenterfield Dr', 'suburb' => 'Kororoit', 'postcode' => 3023, 'price' => 560, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Westwood Dr', 'suburb' => 'Kororoit', 'postcode' => 3023, 'price' => 720, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Grampians Way', 'suburb' => 'Kororoit', 'postcode' => 3023, 'price' => 840, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- ST ALBANS (3021) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Main Rd W', 'suburb' => 'St Albans', 'postcode' => 3021, 'price' => 540, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Sunshine Ave', 'suburb' => 'St Albans', 'postcode' => 3021, 'price' => 680, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Taylors Rd', 'suburb' => 'St Albans', 'postcode' => 3021, 'price' => 790, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- FOOTSCRAY (3011) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '45 Hopkins St', 'suburb' => 'Footscray', 'postcode' => 3011, 'price' => 820, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Barkly St', 'suburb' => 'Footscray', 'postcode' => 3011, 'price' => 1050, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Droop St', 'suburb' => 'Footscray', 'postcode' => 3011, 'price' => 1350, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- SYDENHAM (3037) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '2 Melton Hwy', 'suburb' => 'Sydenham', 'postcode' => 3037, 'price' => 550, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Pecks Rd', 'suburb' => 'Sydenham', 'postcode' => 3037, 'price' => 710, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Community Hub', 'suburb' => 'Sydenham', 'postcode' => 3037, 'price' => 820, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- NIDDRIE (3042) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '33 Keilor Rd', 'suburb' => 'Niddrie', 'postcode' => 3042, 'price' => 780, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Matthews Ave', 'suburb' => 'Niddrie', 'postcode' => 3042, 'price' => 1100, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Hotham Rd', 'suburb' => 'Niddrie', 'postcode' => 3042, 'price' => 1450, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- ESSENDON (3040) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '120 Mt Alexander Rd', 'suburb' => 'Essendon', 'postcode' => 3040, 'price' => 850, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Buckley St', 'suburb' => 'Essendon', 'postcode' => 3040, 'price' => 1250, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Fletcher St', 'suburb' => 'Essendon', 'postcode' => 3040, 'price' => 1700, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- SUNBURY (3429) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Evans St', 'suburb' => 'Sunbury', 'postcode' => 3429, 'price' => 510, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Gap Rd', 'suburb' => 'Sunbury', 'postcode' => 3429, 'price' => 680, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Elizabeth Dr', 'suburb' => 'Sunbury', 'postcode' => 3429, 'price' => 790, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- KALKALLO (3064) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '1 Toyon Rd', 'suburb' => 'Kalkallo', 'postcode' => 3064, 'price' => 530, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Dwyer St', 'suburb' => 'Kalkallo', 'postcode' => 3064, 'price' => 690, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Cloverton Blvd', 'suburb' => 'Kalkallo', 'postcode' => 3064, 'price' => 810, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- THOMASTOWN (3074) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '40 High St', 'suburb' => 'Thomastown', 'postcode' => 3074, 'price' => 560, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Settlement Rd', 'suburb' => 'Thomastown', 'postcode' => 3074, 'price' => 720, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Main St', 'suburb' => 'Thomastown', 'postcode' => 3074, 'price' => 840, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- GREENVALE (3059) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '2 Mickleham Rd', 'suburb' => 'Greenvale', 'postcode' => 3059, 'price' => 590, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Carroll Ln', 'suburb' => 'Greenvale', 'postcode' => 3059, 'price' => 820, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Greenvale Dr', 'suburb' => 'Greenvale', 'postcode' => 3059, 'price' => 1050, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- BROADMEADOWS (3047) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '88 Pascoe Vale Rd', 'suburb' => 'Broadmeadows', 'postcode' => 3047, 'price' => 510, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Camp Rd', 'suburb' => 'Broadmeadows', 'postcode' => 3047, 'price' => 640, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Johnstone St', 'suburb' => 'Broadmeadows', 'postcode' => 3047, 'price' => 780, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- PASCOE VALE (3044) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Gaffney St', 'suburb' => 'Pascoe Vale', 'postcode' => 3044, 'price' => 720, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Cumberland Rd', 'suburb' => 'Pascoe Vale', 'postcode' => 3044, 'price' => 950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Railway Pde', 'suburb' => 'Pascoe Vale', 'postcode' => 3044, 'price' => 1200, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- BRUNSWICK (3056) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '210 Sydney Rd', 'suburb' => 'Brunswick', 'postcode' => 3056, 'price' => 950, 'bedrooms' => 1, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '45 Lygon St', 'suburb' => 'Brunswick', 'postcode' => 3056, 'price' => 1450, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Victoria St', 'suburb' => 'Brunswick', 'postcode' => 3056, 'price' => 1850, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- PRESTON (3072) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '300 High St', 'suburb' => 'Preston', 'postcode' => 3072, 'price' => 750, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Bell St', 'suburb' => 'Preston', 'postcode' => 3072, 'price' => 1100, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Murray Rd', 'suburb' => 'Preston', 'postcode' => 3072, 'price' => 1400, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- NORTHCOTE (3070) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '15 High St', 'suburb' => 'Northcote', 'postcode' => 3070, 'price' => 920, 'bedrooms' => 1, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Bastings St', 'suburb' => 'Northcote', 'postcode' => 3070, 'price' => 1400, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Separation St', 'suburb' => 'Northcote', 'postcode' => 3070, 'price' => 1800, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- MELBOURNE (3000) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '108 Elizabeth St', 'suburb' => 'Melbourne', 'postcode' => 3000, 'price' => 1200, 'bedrooms' => 1, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Flinders Ln', 'suburb' => 'Melbourne', 'postcode' => 3000, 'price' => 1650, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Lonsdale St', 'suburb' => 'Melbourne', 'postcode' => 3000, 'price' => 1950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- PRAHRAN (3181) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '88 Chapel St', 'suburb' => 'Prahran', 'postcode' => 3181, 'price' => 880, 'bedrooms' => 1, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Greville St', 'suburb' => 'Prahran', 'postcode' => 3181, 'price' => 1350, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 High St', 'suburb' => 'Prahran', 'postcode' => 3181, 'price' => 1750, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- ALBERT PARK (3206) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '33 Bridport St', 'suburb' => 'Albert Park', 'postcode' => 3206, 'price' => 1100, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Victoria Ave', 'suburb' => 'Albert Park', 'postcode' => 3206, 'price' => 1550, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Beaconsfield Pde', 'suburb' => 'Albert Park', 'postcode' => 3206, 'price' => 2000, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- RICHMOND (3121) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '202 Swan St', 'suburb' => 'Richmond', 'postcode' => 3121, 'price' => 820, 'bedrooms' => 1, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Bridge Rd', 'suburb' => 'Richmond', 'postcode' => 3121, 'price' => 1250, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Church St', 'suburb' => 'Richmond', 'postcode' => 3121, 'price' => 1700, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- BRIGHTON (3186) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '55 Church St', 'suburb' => 'Brighton', 'postcode' => 3186, 'price' => 1350, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Bay St', 'suburb' => 'Brighton', 'postcode' => 3186, 'price' => 1700, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Esplanade', 'suburb' => 'Brighton', 'postcode' => 3186, 'price' => 2000, 'bedrooms' => 3, 'bathrooms' => 3, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- KEW (3101) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 High St', 'suburb' => 'Kew', 'postcode' => 3101, 'price' => 950, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Cotham Rd', 'suburb' => 'Kew', 'postcode' => 3101, 'price' => 1450, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Studley Park Rd', 'suburb' => 'Kew', 'postcode' => 3101, 'price' => 1950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- HAWTHORN (3122) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '88 Glenferrie Rd', 'suburb' => 'Hawthorn', 'postcode' => 3122, 'price' => 880, 'bedrooms' => 1, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Burwood Rd', 'suburb' => 'Hawthorn', 'postcode' => 3122, 'price' => 1350, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Power St', 'suburb' => 'Hawthorn', 'postcode' => 3122, 'price' => 1850, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- GLEN WAVERLEY (3150) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '55 Kingsway', 'suburb' => 'Glen Waverley', 'postcode' => 3150, 'price' => 850, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Springvale Rd', 'suburb' => 'Glen Waverley', 'postcode' => 3150, 'price' => 1250, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 High Street Rd', 'suburb' => 'Glen Waverley', 'postcode' => 3150, 'price' => 1650, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- DANDENONG (3175) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Walker St', 'suburb' => 'Dandenong', 'postcode' => 3175, 'price' => 540, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Lonsdale St', 'suburb' => 'Dandenong', 'postcode' => 3175, 'price' => 720, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Stud Rd', 'suburb' => 'Dandenong', 'postcode' => 3175, 'price' => 880, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- FRANKSTON (3199) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '8 Beach St', 'suburb' => 'Frankston', 'postcode' => 3199, 'price' => 580, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Cranbourne Rd', 'suburb' => 'Frankston', 'postcode' => 3199, 'price' => 750, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Nepean Hwy', 'suburb' => 'Frankston', 'postcode' => 3199, 'price' => 950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- MILL PARK (3082) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '15 Childs Rd', 'suburb' => 'Mill Park', 'postcode' => 3082, 'price' => 620, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Plenty Rd', 'suburb' => 'Mill Park', 'postcode' => 3082, 'price' => 850, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Oleander Dr', 'suburb' => 'Mill Park', 'postcode' => 3082, 'price' => 980, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- BUNDOORA (3083) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '88 Grimshaw St', 'suburb' => 'Bundoora', 'postcode' => 3083, 'price' => 680, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Settlers Ct', 'suburb' => 'Bundoora', 'postcode' => 3083, 'price' => 920, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Chancellor Dr', 'suburb' => 'Bundoora', 'postcode' => 3083, 'price' => 1100, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- ELTHAM (3095) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Main Rd', 'suburb' => 'Eltham', 'postcode' => 3095, 'price' => 750, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Arthur St', 'suburb' => 'Eltham', 'postcode' => 3095, 'price' => 1150, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Dalton St', 'suburb' => 'Eltham', 'postcode' => 3095, 'price' => 1550, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- IVANHOE (3079) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '102 Upper Heidelberg Rd', 'suburb' => 'Ivanhoe', 'postcode' => 3079, 'price' => 880, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Waterdale Rd', 'suburb' => 'Ivanhoe', 'postcode' => 3079, 'price' => 1350, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 The Boulevard', 'suburb' => 'Ivanhoe', 'postcode' => 3079, 'price' => 1900, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- BULLEEN (3105) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '33 Manningham Rd', 'suburb' => 'Bulleen', 'postcode' => 3105, 'price' => 780, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Thompsons Rd', 'suburb' => 'Bulleen', 'postcode' => 3105, 'price' => 1200, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Rocklea Ct', 'suburb' => 'Bulleen', 'postcode' => 3105, 'price' => 1650, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- WARRANDYTE (3113) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Yarra St', 'suburb' => 'Warrandyte', 'postcode' => 3113, 'price' => 820, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Harris Gully Rd', 'suburb' => 'Warrandyte', 'postcode' => 3113, 'price' => 1300, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Jumping Creek Rd', 'suburb' => 'Warrandyte', 'postcode' => 3113, 'price' => 1800, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- BOX HILL (3128) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '888 Whitehorse Rd', 'suburb' => 'Box Hill', 'postcode' => 3128, 'price' => 950, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Station St', 'suburb' => 'Box Hill', 'postcode' => 3128, 'price' => 1400, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Thames St', 'suburb' => 'Box Hill', 'postcode' => 3128, 'price' => 1850, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- RINGWOOD (3134) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Maroondah Hwy', 'suburb' => 'Ringwood', 'postcode' => 3134, 'price' => 720, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Wantirna Rd', 'suburb' => 'Ringwood', 'postcode' => 3134, 'price' => 1100, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Great Ryrie St', 'suburb' => 'Ringwood', 'postcode' => 3134, 'price' => 1350, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- CROYDON (3136) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Main St', 'suburb' => 'Croydon', 'postcode' => 3136, 'price' => 650, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Mt Dandenong Rd', 'suburb' => 'Croydon', 'postcode' => 3136, 'price' => 950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Dorset Rd', 'suburb' => 'Croydon', 'postcode' => 3136, 'price' => 1200, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- BAYSWATER (3153) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '40 Mountain Hwy', 'suburb' => 'Bayswater', 'postcode' => 3153, 'price' => 600, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Station St', 'suburb' => 'Bayswater', 'postcode' => 3153, 'price' => 880, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 High St', 'suburb' => 'Bayswater', 'postcode' => 3153, 'price' => 1100, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- ROWVILLE (3178) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Stud Rd', 'suburb' => 'Rowville', 'postcode' => 3178, 'price' => 680, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Wellington Rd', 'suburb' => 'Rowville', 'postcode' => 3178, 'price' => 1050, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Karoo Rd', 'suburb' => 'Rowville', 'postcode' => 3178, 'price' => 1300, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- MULGRAVE (3170) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Wellington Rd', 'suburb' => 'Mulgrave', 'postcode' => 3170, 'price' => 710, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Police Rd', 'suburb' => 'Mulgrave', 'postcode' => 3170, 'price' => 980, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Wanda St', 'suburb' => 'Mulgrave', 'postcode' => 3170, 'price' => 1250, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- CLARINDA (3169) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '8 Clarinda Rd', 'suburb' => 'Clarinda', 'postcode' => 3169, 'price' => 690, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Bourke Rd', 'suburb' => 'Clarinda', 'postcode' => 3169, 'price' => 920, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Elder St', 'suburb' => 'Clarinda', 'postcode' => 3169, 'price' => 1150, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],

            // --- MORDIALLOC (3195) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '45 Main St', 'suburb' => 'Mordialloc', 'postcode' => 3195, 'price' => 850, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Beach Rd', 'suburb' => 'Mordialloc', 'postcode' => 3195, 'price' => 1250, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Epsom Rd', 'suburb' => 'Mordialloc', 'postcode' => 3195, 'price' => 1550, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- BERWICK (3806) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 High St', 'suburb' => 'Berwick', 'postcode' => 3806, 'price' => 650, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Clyde Rd', 'suburb' => 'Berwick', 'postcode' => 3806, 'price' => 950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'John Smith', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Bemersyde Dr', 'suburb' => 'Berwick', 'postcode' => 3806, 'price' => 1250, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- CRANBOURNE (3977) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '88 High St', 'suburb' => 'Cranbourne', 'postcode' => 3977, 'price' => 520, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Sladen St', 'suburb' => 'Cranbourne', 'postcode' => 3977, 'price' => 720, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Cameron St', 'suburb' => 'Cranbourne', 'postcode' => 3977, 'price' => 880, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- BROADMEADOWS (3047) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '15 Pascoe Vale Rd', 'suburb' => 'Broadmeadows', 'postcode' => 3047, 'price' => 520, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'John Smith', 'office' => 'Blue Horizon Realty'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Camp Rd', 'suburb' => 'Broadmeadows', 'postcode' => 3047, 'price' => 680, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Johnstone St', 'suburb' => 'Broadmeadows', 'postcode' => 3047, 'price' => 790, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- ASHWOOD (3147) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Warrigal Rd', 'suburb' => 'Ashwood', 'postcode' => 3147, 'price' => 850, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 High Street Rd', 'suburb' => 'Ashwood', 'postcode' => 3147, 'price' => 1250, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Cleveland Rd', 'suburb' => 'Ashwood', 'postcode' => 3147, 'price' => 1600, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'John Smith', 'office' => 'Blue Horizon Realty'],

            // --- CAULFIELD (3162) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '102 Glen Eira Rd', 'suburb' => 'Caulfield', 'postcode' => 3162, 'price' => 950, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Hawthorn Rd', 'suburb' => 'Caulfield', 'postcode' => 3162, 'price' => 1450, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Bambra Rd', 'suburb' => 'Caulfield', 'postcode' => 3162, 'price' => 1950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- OAKLEIGH (3166) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '33 Atherton Rd', 'suburb' => 'Oakleigh', 'postcode' => 3166, 'price' => 750, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Burlington St', 'suburb' => 'Oakleigh', 'postcode' => 3166, 'price' => 1100, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'John Smith', 'office' => 'Blue Horizon Realty'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Warrigal Rd', 'suburb' => 'Oakleigh', 'postcode' => 3166, 'price' => 1400, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

            // --- BENTLEIGH (3204) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '88 Centre Rd', 'suburb' => 'Bentleigh', 'postcode' => 3204, 'price' => 880, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Jasper Rd', 'suburb' => 'Bentleigh', 'postcode' => 3204, 'price' => 1350, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Patterson Rd', 'suburb' => 'Bentleigh', 'postcode' => 3204, 'price' => 1750, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],

            // --- SANDRINGHAM (3191) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '20 Station St', 'suburb' => 'Sandringham', 'postcode' => 3191, 'price' => 1100, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'John Smith', 'office' => 'Blue Horizon Realty'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '14 Bay Rd', 'suburb' => 'Sandringham', 'postcode' => 3191, 'price' => 1600, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Beach Rd', 'suburb' => 'Sandringham', 'postcode' => 3191, 'price' => 2000, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],

            // --- NARRE WARREN NORTH (3804) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Memorial Dr', 'suburb' => 'Narre Warren North', 'postcode' => 3804, 'price' => 600, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_1.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '22 Main St', 'suburb' => 'Narre Warren North', 'postcode' => 3804, 'price' => 850, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_2.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '10 Crawley Rd', 'suburb' => 'Narre Warren North', 'postcode' => 3804, 'price' => 1100, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_1.jpg', 'agent' => 'John Smith', 'office' => 'Blue Horizon Realty'],

            // --- NARRE WARREN SOUTH (3805) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '18 Ormond Rd', 'suburb' => 'Narre Warren South', 'postcode' => 3805, 'price' => 580, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_2.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '44 Glasscocks Rd', 'suburb' => 'Narre Warren South', 'postcode' => 3805, 'price' => 790, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_3.jpg', 'agent' => 'Tim Williams', 'office' => 'Urban Hive'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Seebeck Dr', 'suburb' => 'Narre Warren South', 'postcode' => 3805, 'price' => 950, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_2.jpg', 'agent' => 'Kelly Truong', 'office' => 'Apex Property Group'],

            // --- CARRUM (3197) ---
            ['created_at' => now(), 'updated_at' => now(), 'address' => '12 Station St', 'suburb' => 'Carrum', 'postcode' => 3197, 'price' => 780, 'bedrooms' => 2, 'bathrooms' => 1, 'building' => 'Apartment', 'url' => 'apartment_3.jpg', 'agent' => 'Mark Jacobs', 'office' => 'Jacobs & Co'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '5 Valetta St', 'suburb' => 'Carrum', 'postcode' => 3197, 'price' => 1150, 'bedrooms' => 2, 'bathrooms' => 2, 'building' => 'Townhouse', 'url' => 'townhouse_1.jpg', 'agent' => 'John Smith', 'office' => 'Blue Horizon Realty'],
            ['created_at' => now(), 'updated_at' => now(), 'address' => '9 Nepean Hwy', 'suburb' => 'Carrum', 'postcode' => 3197, 'price' => 1450, 'bedrooms' => 3, 'bathrooms' => 2, 'building' => 'House', 'url' => 'house_3.jpg', 'agent' => 'Rosanne Jacobs', 'office' => 'Jacobs & Co'],

        ]);
    }
}
