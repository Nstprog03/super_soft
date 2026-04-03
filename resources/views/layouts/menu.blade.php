@php $styleCss = 'style' @endphp
<div class="no-record text-center d-none">{{ __('messages.no_matching_records_found') }}</div>
    <li class="nav-item {{ Request::is('admin/dashboard*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page"
           href="{{ route('admin.dashboard') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa fa-digital-tachograph"></i></span>
            <span class="aside-menu-title">{{ __('messages.dashboard') }}</span>
        </a>
    </li>
    @if(Auth::user()->type == 6 || Auth::user()->type == 5)
        <li class="nav-item {{ Request::is('admin/commLog*') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center py-4" href="{{ route('nurse.comm.list') }}">
                <span class="aside-menu-icon pe-3"><i class="fas fa-comment"></i></span>
                <span class="aside-menu-title">{{ __('Comm Logs') }}</span>
            </a>
        </li>
    @endif

@if(Auth::user()->type == 13)    
    <li class="nav-item {{ Request::is('admin/home-biologics*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" href="{{ route('homebiologics') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-biohazard"></i></span>
            <span class="aside-menu-title">{{ __('Home Biologics') }}</span>
        </a>
    </li>
    <li class="nav-item {{ Request::is('admin/equipments*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#equipmentDropdown" aria-expanded="false">
            <span class="aside-menu-icon pe-3"><i class="fas fa-laptop-medical"></i></span>
            <span class="aside-menu-title">{{ __('messages.equipments') }}</span>
            <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
        </a>

        <ul class="submenu collapse" id="equipmentDropdown">
            <li class="nav-item {{ Request::is('admin/equipments*') ? 'active' : '' }}">
                <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('equipments.index') }}">
                    <span class="aside-menu-icon pe-3"><i class="fas fa-laptop-medical"></i></span>
                    <span class="aside-menu-title">All Equipment</span>
                </a>
            </li>
            
            <li class="nav-item {{ Request::is('admin/equipments-issues*') ? 'active' : '' }}">
                <a class="nav-link d-flex align-items-center py-4" href="{{ route('equipmentsIssues') }}">
                    <span class="aside-menu-icon pe-3"><i class="fa-solid fa-upload"></i></span>
                    <span class="aside-menu-title">All Equipment Issues</span>
                </a>
            </li>
        </ul>
    </li>
@elseif(Auth::user()->id == 20)
    <li class="nav-item {{ Request::is('admin/patient-notes*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" href="{{ route('patientnotes.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-sticky-note"></i></span>
            <span class="aside-menu-title">{{ __('Patient Comm Notes') }}</span>
        </a>
    </li>
    <!-- Add Patient Files Upload Menu Item -->
    <li class="nav-item {{ Request::is('admin/patient-files*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" href="{{ route('patientfiles.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-file-upload"></i></span>
            <span class="aside-menu-title">{{ __('Patient Files') }}</span>
        </a>
    </li>
    <!-- Add Patient Profile Menu Item -->
    <li class="nav-item {{ Request::is('admin/patient-profile*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" href="{{ route('patientprofile.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
            <span class="aside-menu-title">{{ __('Patient Profile') }}</span>
        </a>
    </li>
@else
        @can('manage_queue')
            <li class="nav-item {{ Request::is('admin/queue*') ? 'active' : '' }}">
                <a class="nav-link d-flex align-items-center py-4" href="{{ route('queue.index') }}">
                    <span class="aside-menu-icon pe-3"><i class="fas fa-clock"></i></span>
                    <span class="aside-menu-title">{{ __('messages.queues') }}</span>
                </a>
            </li>
        @endcan

        <li class="nav-item {{ Request::is('all-issues') || Request::is('visitorcollectionissuetask/*') || Request::is('collectionissuedetails/*') || Request::is('admin/donorcollectionissueloglist') || Request::is('admin/donorcollectionissueloglist/*') || Request::is('viewcollectionissue-donortasklog/*') ? 'active' : '' }}">
                <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#issuesDropdown" aria-expanded="true">
                    <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
                    <span class="aside-menu-title">All Issues</span>
                    <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <ul class="submenu collapse {{ Request::is('all-issues') || Request::is('visitorcollectionissuetask/*') || Request::is('collectionissuedetails/*') || Request::is('admin/donorcollectionissueloglist') || Request::is('admin/donorcollectionissueloglist/*') || Request::is('viewcollectionissue-donortasklog/*') ? 'show' : '' }}" id="issuesDropdown">
                    <li class="nav-item {{ Request::is('all-issues') || Request::is('visitorcollectionissuetask/*') || Request::is('collectionissuedetails/*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('collectionexceptionevent') }}">
                            <span class="aside-menu-icon pe-3">
                                <svg class="svg-inline--fa fa-triangle-exclamation" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="triangle-exclamation" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M506.3 417l-213.3-364c-16.33-28-57.54-28-73.98 0l-213.2 364C-10.59 444.9 9.849 480 42.74 480h426.6C502.1 480 522.6 445 506.3 417zM232 168c0-13.25 10.75-24 24-24S280 154.8 280 168v128c0 13.25-10.75 24-23.1 24S232 309.3 232 296V168zM256 416c-17.36 0-31.44-14.08-31.44-31.44c0-17.36 14.07-31.44 31.44-31.44s31.44 14.08 31.44 31.44C287.4 401.9 273.4 416 256 416z"></path></svg>
                            </span>
                            <span class="aside-menu-title">Issues</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/donorcollectionissueloglist') || Request::is('admin/donorcollectionissueloglist/*') || Request::is('viewcollectionissue-donortasklog/*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('donor.donorcollectionissueloglist') }}">
                        <!-- <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('issue.showallissue') }}"> -->
                            <span class="aside-menu-icon pe-3">
                                <svg class="svg-inline--fa fa-triangle-exclamation" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="triangle-exclamation" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M506.3 417l-213.3-364c-16.33-28-57.54-28-73.98 0l-213.2 364C-10.59 444.9 9.849 480 42.74 480h426.6C502.1 480 522.6 445 506.3 417zM232 168c0-13.25 10.75-24 24-24S280 154.8 280 168v128c0 13.25-10.75 24-23.1 24S232 309.3 232 296V168zM256 416c-17.36 0-31.44-14.08-31.44-31.44c0-17.36 14.07-31.44 31.44-31.44s31.44 14.08 31.44 31.44C287.4 401.9 273.4 416 256 416z"></path></svg>
                            </span>
                            <span class="aside-menu-title">All Issues</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/equipments-issues*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" href="{{ route('equipmentsIssues') }}">
                            <span class="aside-menu-icon pe-3"><i class="fa-solid fa-upload"></i></span>
                            <span class="aside-menu-title">All Equipment Issues</span>
                        </a>
                    </li>
                </ul>
            </li>

        

        <li class="nav-item {{ (Request::is('deviation') || Request::is('deviation/*') || Request::is('admin/capa') || Request::is('admin/capa/*')) ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#deviationDropdown" aria-expanded="false">
                <span class="aside-menu-icon pe-3">@if(!Auth::user()->dark_mode)
                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="19" height="19" viewBox="0 0 172 172" style="fill:black;">
                        <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
                            <path d="M0,172v-172h172v172z" fill="none"></path>
                            <g fill="black">
                                <path d="M21.5,21.5v129h64.5v-32.25v-64.5v-32.25zM86,53.75c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25c-17.7805,0 -32.25,14.4695 -32.25,32.25zM118.25,86c-17.7805,0 -32.25,14.4695 -32.25,32.25c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25z"></path>
                            </g>
                        </g>
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="19" height="19" viewBox="0 0 172 172" style="fill:black;">
                        <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
                            <path d="M0,172v-172h172v172z" fill="none"></path>
                            <g fill="#ffffff">
                                <path d="M21.5,21.5v129h64.5v-32.25v-64.5v-32.25zM86,53.75c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25c-17.7805,0 -32.25,14.4695 -32.25,32.25zM118.25,86c-17.7805,0 -32.25,14.4695 -32.25,32.25c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25z"></path>
                            </g>
                        </g>
                    </svg>
                @endif</span>
                <span class="aside-menu-title">Deviations</span>
                <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
            </a>
            <ul class="submenu collapse {{ (Request::is('deviation') || Request::is('deviation/*') || Request::is('admin/capa') || Request::is('admin/capa/*')) ? 'show' : '' }}" id="deviationDropdown">
                <li class="nav-item {{ (Request::is('deviation') || Request::is('deviation/*')) ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('deviation') }}">
                        <span class="aside-menu-icon pe-3">@if(!Auth::user()->dark_mode)
                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="19" height="19" viewBox="0 0 172 172" style="fill:black;">
                                <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
                                    <path d="M0,172v-172h172v172z" fill="none"></path>
                                    <g fill="black">
                                        <path d="M21.5,21.5v129h64.5v-32.25v-64.5v-32.25zM86,53.75c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25c-17.7805,0 -32.25,14.4695 -32.25,32.25zM118.25,86c-17.7805,0 -32.25,14.4695 -32.25,32.25c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25z"></path>
                                    </g>
                                </g>
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="19" height="19" viewBox="0 0 172 172" style="fill:black;">
                                <g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal">
                                    <path d="M0,172v-172h172v172z" fill="none"></path>
                                    <g fill="#ffffff">
                                        <path d="M21.5,21.5v129h64.5v-32.25v-64.5v-32.25zM86,53.75c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25c-17.7805,0 -32.25,14.4695 -32.25,32.25zM118.25,86c-17.7805,0 -32.25,14.4695 -32.25,32.25c0,17.7805 14.4695,32.25 32.25,32.25c17.7805,0 32.25,-14.4695 32.25,-32.25c0,-17.7805 -14.4695,-32.25 -32.25,-32.25z"></path>
                                    </g>
                                </g>
                            </svg>
                        @endif</span>
                        <span class="aside-menu-title">Deviations</span>
                    </a>
                </li>
                <li class="nav-item {{ (Request::is('admin/capa') || Request::is('admin/capa/*')) ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4 " href="{{ url('admin/capa') }}">
                        <span class="aside-menu-icon pe-3"><i class="fa-solid fa-vials"></i></span>
                        <span class="aside-menu-title">CAPAs</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- @foreach(['Visitors'] as $each)
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="javascript:void(0)">
                <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
                <span class="aside-menu-title">{{$each}}</span>
            </a>
        </li>
        @endforeach -->
        @can('manage_donor') 
            @can('manage_donor_inventory') 
            @can('manage_queue')
                <li class="nav-item {{ Request::is('admin/donor/*') || Request::is('admin/inventory/*') || Request::is('admin/queue/*') || Request::is('admin/sample/*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#donorDropdown" aria-expanded="false">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-donate"></i></span>
                        <span class="aside-menu-title">{{ __('messages.donors') }}</span>
                        <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                    </a>
                    <ul class="submenu collapse" id="donorDropdown">
                        <li class="nav-item {{ Request::is('admin/donor/*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.index') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-donate"></i></span>
                                <span class="aside-menu-title">{{ __('Donor List') }}</span>
                            </a>
                        </li>
                        <!-- <li class="nav-item {{ Request::is('admin/collection-issue-task-log*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.donorcollectionissueloglist') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-tasks"></i></span>
                                <span class="aside-menu-title">{{ __('Collection Issue Task Log') }}</span>
                            </a>
                        </li> -->
                        <!-- <li class="nav-item {{ Request::is('admin/donor-result-parameters*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('setting.donor_result_parameters_list') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-cogs"></i></span>
                                <span class="aside-menu-title">{{ __('Donor Result Parameters List') }}</span>
                            </a>
                        </li> -->

                        <!-- <li class="nav-item {{ Request::is('admin/queue*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('queue.index') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-clock"></i></span>
                                <span class="aside-menu-title">{{ __('messages.queues') }}</span>
                            </a>
                        </li> -->
                        <!-- <li class="nav-item {{ Request::is('admin/sample*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.sampleList') }}">
                                <span class="aside-menu-icon pe-3"><i class="fa-solid fa-vials"></i></span>
                                <span class="aside-menu-title">{{ __('messages.samples') }}</span>
                            </a>
                        </li> -->
                        <li class="nav-item {{ Request::is('admin/sample/*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.sampleList') }}">
                                <span class="aside-menu-icon pe-3"><i class="fa-solid fa-vials"></i></span>
                                <span class="aside-menu-title">{{ __('messages.samples') }}</span>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('admin/donor-result/*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.donorresultlist') }}">
                                <span class="aside-menu-icon pe-3"><i class="fa-solid fa-upload"></i></span>
                                <span class="aside-menu-title">{{ __('Donor Result') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endcan
            @endcan
        @endcan
        <!-- <li class="nav-item {{ Request::is('admin/sample*') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.sampleList') }}">
                <span class="aside-menu-icon pe-3"><i class="fa-solid fa-vials"></i></span>
                <span class="aside-menu-title">{{ __('messages.samples') }}</span>
            </a>
        </li> -->
        @can('manage_donor_inventory') 
            @can('manage_consumable_items_inventory') 
                <li class="nav-item {{ Request::is('admin/inventory/*') || Request::is('admin/consumable-items-inventory/*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#inventoryDropdown" aria-expanded="false">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-boxes"></i></span>
                        <span class="aside-menu-title">{{ __('Inventory') }}</span>
                        <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                    </a>
                    <ul class="submenu collapse" id="inventoryDropdown">
                        <li class="nav-item {{ Request::is('admin/inventory/*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.inventory') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-boxes"></i></span>
                                <span class="aside-menu-title">{{ __('messages.donor_inventory') }}</span>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('admin/consumable-items-inventory/*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('consumable-items-inventory.index') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-boxes"></i></span>
                                <span class="aside-menu-title">{{ __('messages.consumable_items_inventory') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endcan
        @endcan
        @can('manage_equipments')
            <li class="nav-item {{ Request::is('admin/equipments*') ? 'active' : '' }}">
                <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#equipmentDropdown" aria-expanded="false">
                    <span class="aside-menu-icon pe-3"><i class="fas fa-laptop-medical"></i></span>
                    <span class="aside-menu-title">Equipment</span>
                    <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                </a>   

                <ul class="submenu collapse" id="equipmentDropdown">
                    <li class="nav-item {{ Request::is('admin/equipments*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('equipments.index') }}">
                            <span class="aside-menu-icon pe-3"><i class="fas fa-laptop-medical"></i></span>
                            <span class="aside-menu-title">All Equipment</span>
                        </a>
                    </li>

                    <li class="nav-item {{ Request::is('admin/equipment-type*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('equipmentType') }}">
                            <span class="aside-menu-icon pe-3"><i class="fas fa-laptop-medical"></i></span>
                            <span class="aside-menu-title">Equipment Type</span>
                        </a>
                    </li>
                    
                    <li class="nav-item {{ Request::is('admin/equipments-issues*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" href="{{ route('equipmentsIssues') }}">
                            <span class="aside-menu-icon pe-3"><i class="fa-solid fa-upload"></i></span>
                            <span class="aside-menu-title">All Equipment Issues</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endcan
        @can('manage_forms') 
            @can('manage_questions') 
            @can('manage_question_categories')
                <li class="nav-item {{ Request::is('admin/forms*') || Request::is('admin/search*') || Request::is('admin/questions*') || Request::is('admin/question-categories*') || Request::is('admin/forms-submissions*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#formsDropdown" aria-expanded="false">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                        <span class="aside-menu-title">{{ __('Hypersign') }}</span>
                        <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                    </a>
                    <ul class="submenu collapse" id="formsDropdown">
                        <li class="nav-item {{ Request::is('admin/forms*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('forms.index') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                                <span class="aside-menu-title">{{ __('messages.forms') }}</span>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('admin/search*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('forms.search') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                                <span class="aside-menu-title">{{ __('Search Form') }}</span>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('admin/forms*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('forms.old_forms') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                                <span class="aside-menu-title">Forms Old</span>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('admin/form-upload*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('forms.formupload') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-upload"></i></span>
                                <span class="aside-menu-title">{{ __('Form Upload') }}</span>
                            </a>
                        </li>
                        @if(Auth::user()->type == 12 || Auth::user()->type == 8 || Auth::user()->type == 11)
                            <li class="nav-item {{ Request::is('admin/forms-submissions*') ? 'active' : '' }}">
                                <a class="nav-link d-flex align-items-center py-4" href="{{ route('forms.submissions') }}">
                                    <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                                    <span class="aside-menu-title">{{ __('messages.forms_submissions') }}</span>
                                </a>
                            </li>
                        @endif
                        <li class="nav-item {{ Request::is('admin/questions*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('questions.index') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-question-circle"></i></span>
                                <span class="aside-menu-title">{{ __('messages.questions') }}</span>
                            </a>
                        </li>
                        <li class="nav-item {{ Request::is('admin/question-categories*') ? 'active' : '' }}">
                            <a class="nav-link d-flex align-items-center py-4" href="{{ route('question-categories.index') }}">
                                <span class="aside-menu-icon pe-3"><i class="fas fa-question-circle"></i></span>
                                <span class="aside-menu-title">{{ __('messages.question_categories') }}</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endcan
            @endcan
        @endcan

        <li class="nav-item {{ Request::is('admin/dailyreports') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center py-4" aria-current="page"
               href="{{ route('admin.dailyreports') }}">
                <span class="aside-menu-icon pe-3"><i class="fas fa fa-file"></i></span>
                <span class="aside-menu-title">{{ __('Daily Reports') }}</span>
            </a>
        </li>

        <li class="nav-item {{ Request::is('admin/settings/*') ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#settingsDropdown" aria-expanded="false">
                <span class="aside-menu-icon pe-3"><i class="fas fa-cogs"></i></span>
                <span class="aside-menu-title">{{ __('messages.settings') }}</span>
                <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
            </a>
            <ul class="submenu collapse" id="settingsDropdown">

                <!-- <li class="nav-item {{ Request::is('admin/body-parameters*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('screening.bodyparameters') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-cogs"></i></span>
                        <span class="aside-menu-title">{{ __('Body Parameters') }}</span>
                    </a>
                </li> -->
                
                <li class="nav-item {{ Request::is('deferral-code-matrix') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('setting.deferral_code_matrix') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-cogs"></i></span>
                        <span class="aside-menu-title">{{ __('Deferral Code Matrix') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('donor-body-test-parameters') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('setting.body_parameters_list') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-cogs"></i></span>
                        <span class="aside-menu-title">{{ __('Donor Test Parameters') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('collection-exceptions') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('setting.collectionexception') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-exclamation-circle"></i></span>
                        <span class="aside-menu-title">{{ __('Collection Exception') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/collection-events*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('setting.collectionevent') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-calendar-alt"></i></span>
                        <span class="aside-menu-title">{{ __('Collection Event') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/collection-issue*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('setting.collectionissue') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-exclamation-triangle"></i></span>
                        <span class="aside-menu-title">{{ __('Issue Management Tab') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/ethnicity*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('ethnicity.index') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
                        <span class="aside-menu-title">{{ __('messages.ethnicities') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/epad-signature*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('epad.epadlink_signature') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-pen-alt"></i></span>
                        <span class="aside-menu-title">{{ __('Epad Signature') }}</span>
                    </a>
                </li>


                <li class="nav-item {{ Request::is('admin/form-group*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('setting.formgrouplist') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                        <span class="aside-menu-title">{{ __('Form Group') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/issues*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('issue.issuetype') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-exclamation-triangle"></i></span>
                        <span class="aside-menu-title">{{ __('Issue Type') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/whitelist-IP*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('whitelist-IP.index') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-laptop-house"></i></span>
                        <span class="aside-menu-title">{{ __('messages.whitelist_ip.whitelist_ip') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/language*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('language.index') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-language"></i></span>
                        <span class="aside-menu-title">{{ __('messages.languages') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/kiosk-questions*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('kioskQuestions.kioskQuestionsList') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-question"></i></span>
                        <span class="aside-menu-title">{{ __('Kiosk Questions') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/sftp*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('manifest_results_sftp_list') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                        <span class="aside-menu-title">{{ __('Manifest Results') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/notes*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('note.notetype') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-sticky-note"></i></span>
                        <span class="aside-menu-title">{{ __('Note Type') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/panel-testing*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('donor.panelTestinglist') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-flask"></i></span>
                        <span class="aside-menu-title">{{ __('Panel Testing') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/qualities*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('qualities.index') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
                        <span class="aside-menu-title">{{ __('messages.qualities') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/roles*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('roles.index') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
                        <span class="aside-menu-title">{{ __('messages.roles') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/sftp*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('equipment.sftp') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                        <span class="aside-menu-title">{{ __('SFTP') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/street*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('street.streetList') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-road"></i></span>
                        <span class="aside-menu-title">{{ __('Street') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/staffs*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('staffs.index') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
                        <span class="aside-menu-title">{{ __('messages.staffs') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/samplesubmissionformate*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('equipment.samplesubmissionformate') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
                        <span class="aside-menu-title">{{ __('Sample Submission') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/new-task*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('task.tasklist') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-tasks"></i></span>
                        <span class="aside-menu-title">{{ __('Task List') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('admin/zipcode*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('zipcode.zipcodeList') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-map-marker-alt"></i></span>
                        <span class="aside-menu-title">{{ __('Zipcode') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        
        <li class="nav-item {{ (Request::is('traininglist') || Request::is('traininglist/*') || Request::is('trainingCred/*')) ? 'active' : '' }}">
            <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#credentialsDropdown" aria-expanded="false">
                <span class="aside-menu-icon pe-3"><i class="fas fa-cogs"></i></span>
                <span class="aside-menu-title">Credentials</span>
                <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
            </a>
            <ul class="submenu collapse {{ (Request::is('traininglist') || Request::is('traininglist/*') || Request::is('trainingCred/*')) ? 'show' : '' }}" id="credentialsDropdown">

                <li class="nav-item {{ (Request::is('traininglist') || Request::is('traininglist/*')) ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('setting.traininglist') }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-chalkboard-teacher"></i></span>
                        <span class="aside-menu-title">{{ __('Training') }}</span>
                    </a>
                </li>

                <li class="nav-item {{ Request::is('trainingCred/*') ? 'active' : '' }}">
                    <a class="nav-link d-flex align-items-center py-4" href="{{ route('setting.trainingCred',0) }}">
                        <span class="aside-menu-icon pe-3"><i class="fas fa-chalkboard-teacher"></i></span>
                        <span class="aside-menu-title">{{ __('Trainee Credentials') }}</span>
                    </a>
                </li>
            </ul>
        </li>

        @if(Auth::user()->type == 11 || Auth::user()->type == 8)
            <li class="nav-item {{ Request::is('admin/hr/*') ? 'active' : '' }}">
                <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#hrManagementDropdown" aria-expanded="true">
                    <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
                    <span class="aside-menu-title">Appointments</span>
                    <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <ul class="submenu collapse {{ Request::is('admin/hr/*') ? 'show' : '' }}" id="hrManagementDropdown">
                    <li class="nav-item {{ Request::is('admin/hr/new-applicants') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" href="{{ route('new_applicants.list') }}">
                            <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
                            <span class="aside-menu-title">New applicants</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/hr/signup-donors') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" href="{{ url('admin/hr/signup-donors') }}">
                            <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
                            <span class="aside-menu-title">Signup Donors</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="nav-item {{ Request::is('admin/user') || Request::is('admin/staff_moods') ? 'active' : '' }}">
                <a class="nav-link d-flex align-items-center py-4" href="#" data-bs-toggle="collapse" data-bs-target="#userManagementDropdown" aria-expanded="false">
                    <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
                    <span class="aside-menu-title">{{ __('User Management') }}</span>
                    <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                </a>
                <ul class="submenu collapse {{ Request::is('admin/user') || Request::is('admin/staff_moods') ? 'show' : '' }}" id="userManagementDropdown">
                    <li class="nav-item {{ Request::is('admin/user') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" href="{{ route('users.list') }}">
                            <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
                            <span class="aside-menu-title">{{ __('Users') }}</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/staff_moods') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" href="{{ url('admin/staff_moods') }}">
                            <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
                            <span class="aside-menu-title">Staff Moods</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Request::is('admin/users_logged_in') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center py-4" href="{{ url('admin/users_logged_in') }}">
                            <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
                            <span class="aside-menu-title">Logged in users</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif



<!-- @can('manage_roles')
    <li class="nav-item {{ Request::is('admin/roles*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('roles.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-user"></i></span>
            <span class="aside-menu-title">{{ __('messages.roles') }}</span>
        </a>
    </li>
@endcan

@can('manage_whitelist_IP')
    <li class="nav-item {{ Request::is('admin/whitelist-IP*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('whitelist-IP.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-laptop-house"></i></span>
            <span class="aside-menu-title">{{ __('messages.whitelist_ip.whitelist_ip') }}</span>
        </a>
    </li>
@endcan -->

<!-- @can('manage_staff')
    <li class="nav-item {{ Request::is('admin/staffs*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('staffs.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
            <span class="aside-menu-title">{{ __('messages.staffs') }}</span>
        </a>
    </li>
@endcan -->



<!-- @can('manage_quality')
    <li class="nav-item {{ Request::is('admin/qualities*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('qualities.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
            <span class="aside-menu-title">{{ __('messages.qualities') }}</span>
        </a>
    </li>
@endcan -->

<!-- @can('manage_donor')
    <li class="nav-item {{ Request::is('admin/donor*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('donor.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-donate"></i></span>
            <span class="aside-menu-title">{{ __('messages.donors') }}</span>
        </a>
    </li>
@endcan

@can('manage_donor_inventory')
    <li class="nav-item {{ Request::is('admin/inventory*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('donor.inventory') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-boxes"></i></span>
            <span class="aside-menu-title">{{ __('messages.donor_inventory') }}</span>
        </a>
    </li>
@endcan -->

<!-- @can('manage_consumable_items_inventory')
    <li class="nav-item {{ Request::is('admin/consumable-items-inventory*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('consumable-items-inventory.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-boxes"></i></span>
            <span class="aside-menu-title">{{ __('messages.consumable_items_inventory') }}</span>
        </a>
    </li>
@endcan -->


<!-- @can('manage_queue')
    <li class="nav-item {{ Request::is('admin/queue*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('queue.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-clock"></i></span>
            <span class="aside-menu-title">{{ __('messages.queues') }}</span>
        </a>
    </li>
    <li class="nav-item {{ Request::is('admin/sample*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('donor.sampleList') }}">
            <span class="aside-menu-icon pe-3"><i class="fa-solid fa-vials"></i></span>
            <span class="aside-menu-title">{{ __('messages.samples') }}</span>
        </a>
    </li>
@endcan -->




<!-- @can('manage_ethnicity')
    <li class="nav-item {{ Request::is('admin/ethnicity*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('ethnicity.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-users"></i></span>
            <span class="aside-menu-title">{{ __('messages.ethnicities') }}</span>
        </a>
    </li>
@endcan -->
<!-- @can('manage_language')
    <li class="nav-item {{ Request::is('admin/language*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('language.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-language"></i></span>
            <span class="aside-menu-title">{{ __('messages.languages') }}</span>
        </a>
    </li>
@endcan -->

<!-- @can('manage_questions')
    <li class="nav-item {{ Request::is('admin/questions*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('questions.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-question-circle"></i></span>
            <span class="aside-menu-title">{{ __('messages.questions') }}</span>
        </a>
    </li>
@endcan

@can('manage_question_categories')
    <li class="nav-item {{ Request::is('admin/question-categories*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('question-categories.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-question-circle"></i></span>
            <span class="aside-menu-title">{{ __('messages.question_categories') }}</span>
        </a>
    </li>
@endcan -->


<!-- @can('manage_forms')
    <li class="nav-item {{ Request::is('admin/forms') || Request::is('admin/forms/*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('forms.index') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
            <span class="aside-menu-title">{{ __('messages.forms') }}</span>
        </a>
    </li>
    <li class="nav-item {{ Request::is('admin/forms-submissions*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('forms.submissions') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
            <span class="aside-menu-title">{{ __('messages.forms_submissions') }}</span>
        </a>
    </li>
    <li class="nav-item {{ Request::is('admin/sftp*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('equipment.sftp') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
            <span class="aside-menu-title">{{ __('SFTP') }}</span>
        </a>
    </li>
@endcan -->






<!-- <li class="nav-item {{ Request::is('admin/sftp*') ? 'active' : '' }}">
        <a class="nav-link d-flex align-items-center py-4" aria-current="page" href="{{ route('equipment.sftp') }}">
            <span class="aside-menu-icon pe-3"><i class="fas fa-file-pen"></i></span>
            <span class="aside-menu-title">{{ __('SFTP') }}</span>
        </a>
    </li> -->
@endif
