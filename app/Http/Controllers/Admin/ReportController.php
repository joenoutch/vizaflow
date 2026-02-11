<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ApplicationsExport;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Application;
use App\Models\Country;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct()
    {
        // Permissions Spatie (adapter aux noms exacts que tu as définis)
        $this->middleware('can:reports.view')->only('applications');
        $this->middleware('can:reports.export')->only('exportApplications');
    }

    /**
     * Page de rapport : filtrage + liste.
     */
    public function applications(Request $request)
    {
        $agencies = Agency::orderBy('name')->get();
        $countries = Country::orderBy('name')->get();

        $query = Application::query()->with(['agency', 'country', 'user']);

        if ($request->filled('agency_id')) {
            $query->where('agency_id', $request->integer('agency_id'));
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->integer('country_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date('date_to'));
        }

        $applications = $query->paginate(25)->withQueryString();

        return view('admin.reports.applications', [
            'agencies'     => $agencies,
            'countries'    => $countries,
            'applications' => $applications,
            'filters'      => [
                'agency_id' => $request->input('agency_id'),
                'country_id'=> $request->input('country_id'),
                'date_from' => $request->input('date_from'),
                'date_to'   => $request->input('date_to'),
            ],
        ]);
    }

    /**
     * Export CSV / Excel des applications filtrées.
     */
    public function exportApplications(Request $request, string $format = 'xlsx'): BinaryFileResponse
    {
        $agencyId  = $request->filled('agency_id')  ? $request->integer('agency_id')  : null;
        $countryId = $request->filled('country_id') ? $request->integer('country_id') : null;
        $dateFrom  = $request->input('date_from');
        $dateTo    = $request->input('date_to');

        $export = new ApplicationsExport($agencyId, $countryId, $dateFrom, $dateTo);

        $fileName = 'applications_' . now()->format('Ymd_His');

        if ($format === 'csv') {
            $fileName .= '.csv';

            return Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::CSV, [
                'Content-Type' => 'text/csv',
            ]);
        }

        // Format par défaut : Excel
        $fileName .= '.xlsx';

        return Excel::download($export, $fileName);
    }
}
