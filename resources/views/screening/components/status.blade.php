<div class="d-flex justify-content-left">
    <span class="badge my-1 me-1 {{ getStageClassname($row->status) }}">
        {{ queueStage($row->queueStatus ? $row->queueStatus->status : '-') }}
    </span>
</div>