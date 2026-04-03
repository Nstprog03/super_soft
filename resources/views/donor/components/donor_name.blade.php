<div class="d-flex align-items-center">
    <a href="{{route('donor.show',$row->id)}}">
        <div class="image image-circle image-mini me-3">
            @if($row->gender == 1)
                <img src="{{ !empty($row->image) ? url('uploads/donor-faces/' . basename($row->image)) : url('donor/male.png') }}" alt="user" class="user-img">
            @else
                <img src="{{ !empty($row->image) ? url('uploads/donor-faces/' . basename($row->image)) : url('donor/female.png') }}" alt="user" class="user-img">
            @endif
        </div>
    </a>
    <div class="d-flex flex-column">
        <a href="{{ route('donor.show',$row->id) }}" class="mb-1 text-decoration-none fs-6">
            {{$row->first_name}}
        </a>
        <span class="fs-6">{{$row->email}}</span>
    </div>
</div>
