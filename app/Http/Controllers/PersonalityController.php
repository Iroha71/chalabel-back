<?php

namespace App\Http\Controllers;

use App\Models\Personality;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PersonalityController extends Controller
{
    public function index(): JsonResponse
    {
        $personalities = Personality::all();

        return response()->json($personalities, 200);
    }
}
