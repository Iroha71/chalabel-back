<?php

namespace App\Http\Controllers;

use App\Models\Personality;
use Illuminate\Http\JsonResponse;

class PersonalityController extends Controller
{
    public function index(): JsonResponse
    {
        $personalities = Personality::all();

        return response()->json(['data' => $personalities], 200);
    }
}
