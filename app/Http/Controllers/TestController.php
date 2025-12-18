<?php

namespace App\Http\Controllers;

use App\Http\Resources\TestResource;
use App\Models\Test;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        return Inertia::render('Welcome', [
            'data' => Test::when($search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%');
            })->paginate(10),
            'search' => $search,
        ]);
    }
}
