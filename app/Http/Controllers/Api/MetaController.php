<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\VisaType;
use Illuminate\Http\Request;

class MetaController extends Controller
{
    public function countries(Request $request)
    {
        $countries = Country::where('is_active', true)
            ->orderBy('name_fr')
            ->get()
            ->map(fn (Country $c) => [
                'id'   => $c->id,
                'code' => $c->code,
                'name' => $c->name, // getter bilingue
            ]);

        return response()->json($countries);
    }

    public function visaTypes(Request $request)
    {
        $countryId = $request->query('country_id');

        $query = VisaType::where('is_active', true);

        if ($countryId) {
            $query->where('country_id', $countryId);
        }

        $visaTypes = $query
            ->orderBy('name_fr')
            ->get()
            ->map(fn (VisaType $vt) => [
                'id'         => $vt->id,
                'countryId'  => $vt->country_id,
                'code'       => $vt->code,
                'name'       => $vt->name, // bilingue
                'duration'   => $vt->default_duration_days,
                'needsRdv'   => $vt->requires_appointment,
            ]);

        return response()->json($visaTypes);
    }
}
