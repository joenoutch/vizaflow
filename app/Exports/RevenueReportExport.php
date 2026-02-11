<?php

namespace App\Exports;

use App\Models\Payment;
use App\Exports\RevenueReportExport;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Filament\Tables\Actions\Action;

class RevenueReportExport implements FromView, FromCollection, WithHeadings, WithMapping, WithColumnFormatting
{
    public function __construct(
        protected ?int $agencyId = null,
        protected ?string $dateFrom = null,
        protected ?string $dateTo = null,
    ) {
    }

	protected function getTableHeaderActions(): array
	{
		return [
			Action::make('export_revenue_excel')
				->label('Exporter Excel')
				->icon('heroicon-o-arrow-down-tray')
				->action(function () {
					$state = $this->form->getState();

					$agencyId  = $state['agency_id']  ?? null;
					$dateFrom = $state['dateFrom'] ?? null; // adapte si tu utilises 'date_from'
					$dateTo   = $state['dateTo']   ?? null; // idem

					return Excel::download(
						new RevenueReportExport($agencyId, $dateFrom, $dateTo),
						'ca_par_agence.xlsx'
					);
				}),
			// éventuellement un export CSV similaire…
		];
	}

	public function collection(): Collection
    {
        $query = Payment::query()
            ->join('agencies', 'payments.agency_id', '=', 'agencies.id')
            ->selectRaw('
                agencies.name AS agency_name,
                SUM(payments.amount) AS total_revenue
            ')
            // ⚠ Adapte la condition de statut à tes valeurs réelles : "completed", "paid", etc.
            ->where('payments.status', 'completed')
            ->when($this->agencyId, fn ($q) => $q->where('payments.agency_id', $this->agencyId))
            ->when($this->startDate, fn ($q) => $q->whereDate('payments.paid_at', '>=', $this->startDate))
            ->when($this->endDate, fn ($q) => $q->whereDate('payments.paid_at', '<=', $this->endDate))
            ->groupBy('agencies.id', 'agencies.name')
            ->orderBy('agencies.name');

        $rows = $query->get();

        // Total global du CA
        $totalGlobal = $rows->sum('total_revenue');

        // On renvoie une collection de tableaux, plus une ligne "TOTAL GLOBAL"
        $collection = $rows->map(function ($row) {
            return [
                'agency_name'    => $row->agency_name,
                'total_revenue'  => (float) $row->total_revenue,
            ];
        });

        $collection->push([
            'agency_name'   => 'TOTAL GLOBAL',
            'total_revenue' => (float) $totalGlobal,
        ]);

        return $collection;
    }
	
	public function headings(): array
    {
        return [
            'Agence',
            'CA généré (XAF)',
        ];
    }

    public function map($row): array
    {
        return [
            $row['agency_name'],
            $row['total_revenue'],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER_00,
        ];
    }

    public function view(): View
    {
        $query = Payment::query()
            ->where('status', 'paid'); // adapte si ton statut est différent

        if (! empty($this->agencyId)) {
            $query->where('agency_id', $this->agencyId);
        }

        if (! empty($this->dateFrom)) {
            $query->whereDate('paid_at', '>=', $this->dateFrom);
        }

        if (! empty($this->dateTo)) {
            $query->whereDate('paid_at', '<=', $this->dateTo);
        }

        $rows = $query
            ->selectRaw('agency_id')
            ->selectRaw('COUNT(*) AS payments_count')
            ->selectRaw('SUM(amount) AS total_amount')
            ->groupBy('agency_id')
            ->with('agency')
            ->orderBy('agency_id')
            ->get();

        return view('exports.revenue-report', [
            'rows'     => $rows,
            'dateFrom' => $this->dateFrom,
            'dateTo'   => $this->dateTo,
        ]);
    }
}
