<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Display the explore/listing page.
     */
    public function index(Request $request)
    {
        $query = Property::available()->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->ofType($request->input('type'));
        }

        if ($request->filled('district')) {
            $query->inDistrict($request->input('district'));
        }

        $properties = $query->paginate(12);

        return view('explore', compact('properties'));
    }

    /**
     * Display a single property detail page.
     */
    public function show(Property $property)
    {
        return view('property', compact('property'));
    }
}
