<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\VisaType;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Liste des pays (API publique)
     */
    public function index()
    {
        $countries = Country::query()
            ->where('is_active', 1)
            ->orderBy('name_fr', 'asc')
            ->get(['id', 'code', 'name_fr', 'name_en']);

        return response()->json($countries);
    }

    /**
     * Types de visa pour un pays donné (API publique)
     * Route: /api/countries/{country_id}/visa-types
     */
    public function visaTypes($country_id)
    {
        $countryId = (int) $country_id;

        // Vérifie si le pays existe (optionnel, pour éviter queries inutiles)
        if (!Country::find($countryId)) {
            return response()->json([], 404); // Retourne vide ou erreur
        }

        $visaTypes = VisaType::query()
            ->where('country_id', $countryId)
            ->where('is_active', 1)
            ->orderBy('name_fr', 'asc')
            ->get(['id', 'code', 'name_fr', 'name_en', 'default_duration_days']);

        return response()->json($visaTypes);
    }
}