<div>
    @if($row->status != 4 )
        @php
            $results = DB::select('
                SELECT screening_visitors.*,queue_statuses.status as queueStatus
                FROM screening_visitors
                INNER JOIN queue_statuses ON screening_visitors.visitId = queue_statuses.visitId
                WHERE screening_visitors.visitId = ?', [$row->visitId]);
        @endphp
        
        @if($row->queueStatus && $row->queueStatus->status >=3)
        <a target="_blank" href="{{ route('front.survey.review',[ 'slug' =>'kiosk', 'visitId' => $row->visitId ])  }}" title="{{__('messages.common.view_review_kiosk')}}" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fa-solid fa-eye"></i>
        </a>
        @if($row->queueStatus && $row->queueStatus->status < 6)
        <a href="{{ route('donor.screening',['slug'=>'medical-screening','visitId' => $row->visitId ])  }}" title="Start Medical Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fa-solid fa-medkit"></i>
        </a>
        @endif
        @endif
        @if($row->queueStatus && $row->queueStatus->status ==1)
            <!-- <a target="_blank" href="{{ route('front.survey.wizard', [ 'slug' =>'kiosk'])  }}" title="{{__('messages.common.view_kiosk')}}" class="btn px-1 text-info fs-3 ps-0 me-2">
                <i class="fa-solid fa-paper"></i>
            </a> -->
            <!-- <a target="_blank" href="{{ route('front.survey.cjquestions', [ 'slug' =>'kiosk'])  }}" title="{{__('messages.common.view_kiosk')}}" class="btn px-1 text-info fs-3 ps-0 me-2">
                <i class="fa-solid fa-paper"></i>
            </a> -->
            <a target="_blank" href="{{ route('front.survey.cjquestions', ['slug' =>'kiosk', 'visitId' => $row->visitId]) }}" title="{{__('messages.common.view_kiosk')}}" class="btn px-1 text-info fs-3 ps-0 me-2">
                <i class="fa-solid fa-paper"></i>
            </a>

        @endif
        
        @if($row->queueStatus && $row->queueStatus->status >=6)
            <a href="{{ route('donor.screening',['slug'=>'medical-screening','visitId' => $row->visitId ])  }}" title="View Medical Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fa-solid fa-medkit"></i>
            </a>
            <a href="{{ route('screening.printLabel')  }}?id={{$row->visitId}}" title="Print Label" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fa-solid fa-print"></i>
            </a>
            @if($row->queueStatus->status < 9)
                @if( $row->return_visitor == 0)
                    <a href="{{ route('donor.screening',['slug'=>'physical','visitId' => $row->visitId ])  }}" title="Start Physical Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
                        <i class="fa-solid fa-child"></i>
                    </a>
                @endif
                @if( $row->return_visitor == 1)
                    <a href="{{ route('donor.screening',['slug'=>'phlebotomy','visitId' => $row->visitId ])  }}" title="Start Phlebotomy Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
                        <i class="fa-solid fa-vials"></i>
                    </a>
                @endif
            @endif
        @endif
        @if($row->queueStatus && $row->queueStatus->status >=9)
            @if( $row->return_visitor == 0)
                <a href="{{ route('donor.screening',['slug'=>'physical','visitId' => $row->visitId ])  }}" title="View Physical Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
                    <i class="fa-solid fa-child"></i>
                </a>
            @endif

                <a href="{{ route('donor.screening',['slug'=>'phlebotomy','visitId' => $row->visitId ])  }}" title="Start Phlebotomy Screening" class="btn px-1 text-info fs-3 ps-0 me-2">
                <i class="fa-solid fa-vials"></i>
            </a>
        @endif

        <a href="{{ route('screening.screeningresult', ['visitId' => $row->visitId]) }}" title="Screening Result" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fa-solid fa-file-alt"></i>
        </a>
        <a href="{{ route('screening.lab_result', ['visitId' => $row->visitId]) }}" title="Lab Result" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fa-solid fa-flask"></i> <!-- Assuming a flask icon represents Lab Result -->
        </a>
        <?php /*<a href="{{ route('screening.worksheet', ['visitId' => $row->visitId]) }}" title="Collection Worksheet" class="btn px-1 text-success fs-3 ps-0 me-2">
            <i class="fa-solid fa-tasks"></i>
        </a>

        <a href="{{ route('screening.unitinventoryinfo', ['visitId' => $row->visitId]) }}" title="Unit Inventory Information" class="btn px-1 text-warning fs-3 ps-0 me-2">
            <i class="fa-solid fa-archive"></i>
        </a>*/ ?>
        @if($row->queueStatus && $row->queueStatus->status >= 11)
            <a href="{{ route('screening.paymentstagelog',['visitId' => $row->visitId ]) }}" title="Stage Payment" class="btn px-1 text-info fs-3 ps-0 me-2">
                <i class="fa-solid fa fa-dollar"></i>
            </a>
        @endif
        @if(empty($row->manifest_id) && \Carbon\Carbon::parse($row->created_at)->diffInDays(now()) > 14)
            <a href="{{ route('screening.pandingtestresult',['visitId' => $row->visitId ]) }}" title="Flagged result: Haven't received the results more than 14 days" class="btn px-1 text-warning fs-3 ps-0 me-2">
                <i class="fa-solid fa fa-warning"></i>
            </a>
        @endif
    @else
        <span class="badge my-1 me-1 bg-warning">Visitor Inactive</span>
        <a href="{{ route('screening.screeningresult', ['visitId' => $row->visitId]) }}" title="Screening Result" class="btn px-1 text-info fs-3 ps-0 me-2">
            <i class="fa-solid fa-file-alt"></i>
        </a>
    @endif
</div>