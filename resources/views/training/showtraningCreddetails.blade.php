@extends('layouts.app')
@section('title')
    {{$title}}
@endsection
@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{$title}}</h1>
            @if($type == 1)
            <a class="btn btn-primary ms-auto"
               href="{{ route('setting.trainingCred',0) }}">Trainee Credentials
           </a>
           @else
           <a class="btn btn-primary ms-auto"
               href="{{ route('setting.trainingCred',1) }}">Trainee Completed Credentials
           </a>
           @endif
        </div>
        <div class="card">
            <div class="card-body">
                <form id="submitForm" action="{{ route('setting.traningdetailsstore') }}" method="POST">
                    @csrf

                    @php
                        $userRole = auth()->user()->roles; // Assuming you have role information in your user model
                        foreach($userRole as $role){
                            $rolesarr[] = $role->name;
                        }
                    @endphp
                    
                    @if(!empty($formGroupForms))
                        @foreach($formGroupForms as $formGroup)
                            @if(empty($formGroup['form_group_name']))
                                @continue
                            @endif
                            <h4 class="accordion-header borderd-h2" id="headingSOP{{$formGroup['form_group_id']}}" style="  border: solid 1px #e5e7eb;">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSOP{{$formGroup['form_group_id']}}" aria-expanded="true" aria-controls="collapseSOP{{$formGroup['form_group_id']}}">
                                {{$formGroup['form_group_name']}}
                            </button>
                        </h4>
                        <div id="collapseSOP{{$formGroup['form_group_id']}}" class="accordion-collapse collapse" aria-labelledby="headingSOP{{$formGroup['form_group_id']}}" data-bs-parent="#accordionExample">
                            <table class="table" id="trainingTable" name="trainingTable">
                                <thead>
                                    <tr>
                                        <th width="70%">Form Name</th>
                                        <th width="10%">Action</th>
                                        <th width="10%">User Training Status</th>
                                        @if(in_array('management', $rolesarr) || in_array('super_admin', $rolesarr))
                                            <th>Management Review</th>
                                        @endif
                                        @if(in_array('qa', $rolesarr) || in_array('super_admin', $rolesarr))
                                            <th>QA Review</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody id="trainingDataBody">
                                    @php $srno = 1; @endphp 
                                    @foreach($formGroup['data'] as $formGroupForm)
                                            <tr>
                                                <input type="hidden" name="selectedForms[]" value="{{ $formGroupForm['id'] }}">
                                                <td>
                                                    {{ $formGroupForm['form_name'] }}
                                                    @isset($formGroupForm['form_submissions_id'])
                                                        <span class="badge bg-blue-300">Submitted</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @isset($formGroupForm['form_submissions_id'])
                                                        <!-- Completed form: Use the eye icon for viewing -->
                                                        <a target="_blank" href="{{ route('forms.submissions.show', $formGroupForm['form_submissions_id'] ) }}" class="">
                                                            <i class="fa fa-eye"></i> <!-- Eye icon for viewing completed forms -->
                                                        </a>
                                                    @else
                                                        <!-- Incomplete form: Use pencil icon for filling out -->
                                                        <a target="_blank" href="{{ url('admin/forms/'.$formGroupForm['form_id'].'/training/'.$formGroupForm['id']) }}">
                                                            <i class="fa fa-pencil"></i> <!-- Pencil icon for filling out incomplete forms -->
                                                        </a>
                                                    @endif
                                                </td>
                                                @if($formGroupForm['traning_status'] == 1)
                                                <td
                                                    style="background-color: rgba(173, 216, 230, 0.5);">
                                                    Completed
                                                </td>
                                                @else
                                                <td
                                                    style="background-color: rgba(255, 192, 203, 0.5);">
                                                    Not Completed
                                                </td>
                                                @endif
                                                @if(in_array('management', $rolesarr) || in_array('super_admin', $rolesarr))
                                                <td>
                                                    @if($formGroupForm['qa_management_review'] == 1)
                                                        Approved
                                                    @elseif($formGroupForm['qa_management_review'] == 0)
                                                        Rejected
                                                    @else
                                                        Form is pending
                                                    @endif
                                                </td>
                                                @endif
                                                @if(in_array('qa', $rolesarr) || in_array('super_admin', $rolesarr))
                                                <td>
                                                        @if($formGroupForm['qa_review'] == 1)
                                                            Approved
                                                        @elseif($formGroupForm['qa_review'] == 0)
                                                            Rejected
                                                        @else
                                                            Form is pending
                                                        @endif
                                                </td>
                                                @endif
                                            </tr>
                                        @php $srno++; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endforeach
                        <br>
                        <br>
                        <input type="hidden" name="userId" value="{{ $userId }}">
                    @else
                        <h2 class="text-center">There is no training right now!</h2>
                    @endif
                    <?php /* <button type="submit" class="btn btn-primary">Submit</button> */ ?>
                </form>

            </div>
        </div>
    </div>

@endsection