<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VisaTypeController extends Controller
{
    public function show(string $type, Request $request)
    {
        // Placeholder simple : retourne une vue (à créer) ou un texte
        // return view('front.visa-types.show', compact('type'));

        return response()->view('front.visa-types.show', [
            'type' => $type,
        ]);
    }
}