<?php

namespace App\Http\Livewire;

use App\Models\ScreeningVisitor;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Column;

class ScreeningVisitorTable extends LivewireTableComponent
{
    protected $model = ScreeningVisitor::class;
    public bool $showButtonOnHeader = true;
    public string $buttonComponent = 'screening.components.add_button';
    protected $listeners = ['refresh' => '$refresh', 'resetPage'];

    public ?string $stage = null; // Public property to store the stage parameter
    public ?string $records = null; // Public property to store the stage parameter

    public function mount(): void
    {
        $this->stage = request()->query('stage', null); // Get the stage query parameter
        $this->records = request()->query('records', null); // Get the stage query parameter
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id')
            ->setDefaultSort('created_at', 'desc')
            ->setQueryStringStatus(true);

        $this->setThAttributes(function (Column $column) {
            if ($column->isField('id')) {
                return [
                    'class' => 'text-center',
                ];
            }

            return [];
        });

        $this->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
            if ($columnIndex == '4') {
                return [
                    'class' => 'text-left',
                ];
            }

            return [];
        });
    }

    /**
     * @return array
     */
    public function columns(): array
    {
        return [
            Column::make(__('messages.screening.name'), 'donor.first_name')->view('screening.components.donor_name')->searchable()->sortable(),
            Column::make(__('messages.screening.donorid'), 'donor.donorID')->searchable()->sortable(),
            Column::make(__('messages.screening.visitorid'), 'visitId')->searchable()->sortable(),
            Column::make(__('messages.screening.cstatus'), 'status')->view('screening.components.status')->searchable()->sortable(),
            Column::make(__('messages.screening.visitat'), 'visit_datetime')->view('screening.components.visit_datetime')->searchable()->sortable(),
            Column::make(__('messages.common.action'), 'id')->view('screening.components.action'),
        ];
    }

    /**
     * @return Builder
     */
    public function builder(): Builder
    {
        $stage = $this->stage; // Use the stage property
        $records = $this->records;

        if (!empty($records) && $stage == 'payment') {
            return ScreeningVisitor::select('screening_visitors.*')
                ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
                ->whereDate('screening_visitors.visit_datetime', Carbon::now())
                ->where('queue_statuses.status', '=', 15)
                ->where('screening_visitors.visitor_active_status', '!=', 1);
        }

        if ($stage === 'phlebotomy') {
            return ScreeningVisitor::select('screening_visitors.*')
                ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
                ->whereIn('queue_statuses.status', [10, 11, 12])
                ->where('screening_visitors.visitor_active_status', '!=', 1);
        }

        if ($stage === 'physical') {
            return ScreeningVisitor::select('screening_visitors.*')
                ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
                ->whereIn('queue_statuses.status', [7, 8, 9])
                ->where('screening_visitors.visitor_active_status', '!=', 1);
        }

        if ($stage == 'payment') {
            return ScreeningVisitor::select('screening_visitors.*')
                ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
                ->where('queue_statuses.status', '=', 15)
                ->where('screening_visitors.visitor_active_status', '!=', 1);
        }


        if (!empty($records)) {
            return ScreeningVisitor::select('screening_visitors.*')
                ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
                ->whereDate('screening_visitors.visit_datetime', Carbon::now())
                ->where('queue_statuses.status', '!=', 15)
                ->where('screening_visitors.visitor_active_status', '!=', 1);
        }

        return ScreeningVisitor::select('screening_visitors.*')
            ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
            ->where('queue_statuses.status', '!=', 15)
            ->where('screening_visitors.visitor_active_status', '!=', 1);
    }
}
