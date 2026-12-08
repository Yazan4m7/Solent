@push('theme-scopes') cases-cases-index @endpush
@extends('layouts.app' ,[ 'pageSlug' => "Cases List"])
@section('content')

    @php
        $permissions = Cache::get('user'.Auth()->user()->id);
        $casesUi = trans('ui.dom');
    @endphp
    <x-page-header :title="$casesUi['Cases List'] ?? 'Cases List'"
        :subtitle="app()->getLocale() === 'ar' ? 'ابحث عن الحالات وتابع مراحل الإنتاج.' : 'Find cases and review their production status.'">
        @if (!isset($trashedCases) && !isset($isSearchResults) && (Auth::user()->is_admin || ($permissions && $permissions->contains('permission_id', 100))))
            <a href="{{ route('new-case-view') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus" aria-hidden="true"></i> {{ $casesUi['Create new case'] ?? 'Create new case' }}
            </a>
        @endif
    </x-page-header>

    @if (isset($doctorMatches) && $doctorMatches->isNotEmpty())
        <section class="solent-rail-card solent-search-doctors">
            <div class="solent-rail-card__heading"><h2>{{ __('workspace.doctor_matches') }}</h2></div>
            <div class="solent-action-rows">
                @foreach ($doctorMatches as $doctor)
                    <a href="{{ route('client-view-edit', $doctor->id) }}"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i><bdi>{{ $doctor->name }}</bdi></a>
                @endforeach
            </div>
        </section>
    @endif
    @unless (isset($trashedCases))
        @php
            $listedCases = $cases instanceof \Illuminate\Pagination\AbstractPaginator ? $cases->getCollection() : collect($cases);
            $openCount = $listedCases->filter(fn ($entry) => !$entry->actual_delivery_date)->count();
            $deliveredCount = $listedCases->count() - $openCount;
            $now = now()->format('Y-m-d H:i:s');
            $overdueCount = $listedCases->filter(fn ($entry) => !$entry->actual_delivery_date
                && $entry->getRawOriginal('initial_delivery_date') && $entry->getRawOriginal('initial_delivery_date') < $now)->count();
        @endphp
        <div class="solent-metrics">
            <x-metric-box :label="__('workspace.total_cases')" :value="$listedCases->count()" icon="fa-solid fa-briefcase" />
            <x-metric-box :label="__('workspace.open_cases')" :value="$openCount" icon="fa-regular fa-folder-open" />
            <x-metric-box :label="__('workspace.overdue')" :value="$overdueCount" :bad="$overdueCount > 0" icon="fa-regular fa-clock" />
            <x-metric-box :label="__('workspace.delivered')" :value="$deliveredCount" icon="fa-solid fa-circle-check"
                :progress="$listedCases->isNotEmpty() ? round($deliveredCount / $listedCases->count() * 100) : 0"
                :caption="__('workspace.delivery_progress')" />
        </div>
        <p class="solent-filter-context">{{ __('workspace.' . (isset($isSearchResults) ? 'search_filtered' : 'case_filtered')) }}</p>
    @endunless
    @if(!isset($isSearchResults))
        @if(!isset($trashedCases))
            @if(isset($clients))
                <form class="kt-form" method="GET" action="{{route('cases-index')}}">
                    @else
                        <form class="kt-form" method="GET" action="{{route('dentist-cases',['id' =>$id])}}">
                            <input type="hidden" class="form-control" name="id" value="{{$id}}">
                            @endif
                            <div class="container full-width list-filter-shell">
                                <div class="row solent-filter-fields">
                                    <!-- Date filtering section -->
                                    <div class="col-6 col-sm-6 col-md-3 mb-3">
                                        <div class="kt-subheader__search">
                                            <label class="solent-filter-label"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>From (Start of):</span></label>
                                            <input dir="ltr" type="date" class="form-control" name="from" value="{{$from}}">
                                        </div>
                                    </div>
                                    <div class="col-6 col-sm-6 col-md-3 mb-3">
                                        <div class="kt-subheader__search">
                                            <label class="solent-filter-label"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>To (End of):</span></label>
                                            <input dir="ltr" type="date" class="form-control" name="to" value="{{$to}}">
                                        </div>
                                    </div>

                                    <!-- New Date Column Selection -->
                                    <div class="col-6 col-sm-6 col-md-3 mb-3">
                                        <div class="kt-subheader__search">
                                            <label class="solent-filter-label"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i><span>Filter Date By:</span></label>
                                            <select class="form-control" name="date_column">
                                                <option value="initial_delivery_date" {{ isset($date_column) && $date_column == 'initial_delivery_date' ? 'selected' : '' }}>{{ trans('ui.dom')['Initial Delivery Date'] ?? 'Initial Delivery Date' }}</option>
                                                <option value="actual_delivery_date" {{ isset($date_column) && $date_column == 'actual_delivery_date' ? 'selected' : '' }}>{{ trans('ui.dom')['Actual Delivery Date'] ?? 'Actual Delivery Date' }}</option>
                                                <option value="created_at" {{ isset($date_column) && $date_column == 'created_at' ? 'selected' : '' }}>{{ trans('ui.dom')['Date Created'] ?? 'Date Created' }}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Doctor selection -->
                                    <div class="col-6 col-sm-6 col-md-3 mb-3">
                                        @if(isset($clients))
                                            <div class="su-99ff2f677f dropdown" >
                                                <label class="solent-filter-label"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i><span>Doctor:</span></label>
                                                <br>
                                                <select style="width:100%" class="selectpicker clearOnAll greyBG"
                                                        multiple
                                                        name="doctor[]" id="doctor"
                                                        data-live-search="true">
                                                        <option
                                                            value="all" {{(isset($selectedClients) && in_array("All" ,$selectedClients)) ? 'selected' : ''}}>
                                                            All
                                                        </option>
                                                        @foreach($clients as $d)
                                                            <option
                                                                value="{{$d->id}}" {{(isset($selectedClients) && in_array($d->id ,$selectedClients)) ? 'selected' : ''}}>{{$d->name}}</option>
                                                        @endforeach
                                                </select>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6 col-12 mb-3 solent-filter-submit">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search mr-1"></i> Apply Filters
                                        </button>
                                    </div>

                                </div>

                                <!-- Second row for additional filters and actions -->
                                <div class="row cases-filter-actions" style="padding-bottom:0;">
                                    <!-- Actions aligned to the right -->
                                    <div class="col-md-6 col-12 mb-3 text-right cases-filter-tools">
                                        <div class="btn-group" role="group" aria-label="Table actions">
                                            <!-- Show/Hide columns button -->
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                                        id="dropdownMenuButton" data-toggle="dropdown"
                                                        data-boundary="viewport" data-display="static"
                                                        aria-label="{{ $casesUi['Columns'] ?? 'Columns' }}"
                                                        title="{{ $casesUi['Columns'] ?? 'Columns' }}"
                                                        aria-haspopup="true"
                                                        aria-expanded="false">
                                                    <i class="fas fa-columns" aria-hidden="true"></i> <span>{{ $casesUi['Columns'] ?? 'Columns' }}</span>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right cases-columns-menu" aria-labelledby="dropdownMenuButton">
                                                    @foreach (['ID', 'Case ID', 'Doctor', 'Patient name', 'Initial Deli. Date', 'Delivered', 'Status', 'Tags', 'Date Created'] as $column => $label)
                                                        <label class="toggle-vis dropdown-item" data-column="{{ $column }}">
                                                            <input type="checkbox" class="form-check-input">
                                                            {{ $casesUi[$label] ?? $label }}
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Trash icon button - now separate from the columns button -->
                                        <a href="{{route('deleted-cases')}}" class="btn btn-outline-danger solent-filter-nav">
                                            <i class="fa-regular fa-trash-can" aria-hidden="true"></i> <span>{{ $casesUi['Deleted'] ?? 'Deleted' }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @endif
                    @endif
                    <div class="container full-width list-results-shell cases-results solent-table-frame">
                        <div class="row" style="justify-content: flex-end;">
                            <div class="col-12">
                                <table id="casesTable"
                                       class="table-striped compact sunriseTable solent-monitor-table"
                                       role="grid"
                                       style="width:100%">
                                    <thead>
                                    <tr role="row">
                                        <th>ID
                                        </th>
                                        <th>Case ID
                                        </th>
                                        <th>Doctor
                                        </th>
                                        <th>Patient</th>
                                        <th class="initDeliDateHeader">Initial Deli. Date</th>
                                        <th>Date Delivered</th>
                                        <th>Status</th>
                                        <th class="tagsHeader">Tags</th>
                                        <th>Date Created
                                        </th>

                                    </tr>
                                    </thead>

                                    <tbody>

                                    @foreach($cases  as $case)

                                        <tr role="row" class="odd clickable" data-toggle="modal"
                                            data-target="#caseActionsModal{{ $case->id }}">
                                            <td class="sorting_1 " dir="ltr">{{$case->id }}</td>
                                            <td>{{$case->case_id ?? "x"}}</td>
                                            <td>{{$case->client->name ?? "x"}}</td>
                                            <td>{{$case->patient_name ?? "x"}}</td>
                                            <td class="initDeliDateTD">{{$case->initDeliveryDate() ?? "x" }}
                                                &nbsp;&nbsp; {{$case->initDeliveryTime() ?? "x"}}</td>
                                            <td>{{$case->actualDeliveryDate()=="" ? "Not yet" : $case->actualDeliveryDate()}}
                                                &nbsp;&nbsp; {{$case->actualDeliveryTime() ?? ""}}</td>
                                            <td>
                                                @if(str_contains($case->status(), "Completed") )
                                                    <span class="badge badge-success solent-case-status-badge">
                                                                           {{$case->status()}} </span>
                                                @elseif(str_contains($case->status(), "In-Progress") || str_contains($case->status(), "Active"))
                                                    <span style="width:auto;margin: auto;"
                                                          class="su-65f9d5a3d9 badge badge-primary solent-case-status-badge">
                                                                           <span class="tooltipX"> {{str_replace("Active in","",$case->status())}}
                                                                               <span
                                                                                   class="tooltiptext">{!!  $case->getStatusToolTipHTML() !!}</span>
                                                                </span></span>
                                                @elseif(str_contains($case->status(), "Waiting"))
                                                    <span style="width:auto;margin: auto;"
                                                          class="su-65f9d5a3d9 badge badge-danger solent-case-status-badge">
                                                                @php
                                                                    $status =  preg_replace('/' . "in" . '/', "", str_replace("Waiting","",$case->status()), 1);
                                                                @endphp

                                                        {{$status}} </span>
                                                @else
                                                    <span style="width:auto;margin: auto;"
                                                          class="su-65f9d5a3d9 badge badge-warning solent-case-status-badge">
                                                                           <span class="tooltipX"> {{$case->status()}}
                                                                               <span
                                                                                   class="tooltiptext">{!!  $case->getStatusToolTipHTML() !!}</span>
                                                                </span></span>

                                                @endif

                                            </td>
                                            <td class="tagsTD">

                                                @foreach($case->tags as $tag)
                                                    @if(isset($tag->originalTagRecord))
                                                        <i title="{{$tag->originalTagRecord->text}}"
                                                           style="--table-tag-color: {{$tag->originalTagRecord->color}}"
                                                           class="solent-table-tag {{$tag->originalTagRecord->icon}}  fa-lg"></i>
                                                    @endif
                                                @endforeach
                                            </td>
                                            <td dir="ltr">{{$case->createdAtDate()}}
                                                &nbsp;&nbsp; {{$case->createdAtTime() }}</td>


                                        </tr>
                                        <div class="modal" tabindex="-1" role="dialog" id="actionsDialog{{$case->id}}">

                                            <input type="hidden" name="case_id" value="{{$case->id}}">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Case Actions</h5>

                                                        <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">

                                                        <div class="form-group row" style="margin-bottom: 0px">
                                                            <div class="form-group col-6 " style="margin-bottom: 0px">
                                                                <label for="doctor">Doctor: </label>
                                                                <h5 id="doctor"><b>{{$case->client->name}}</b></h5>
                                                            </div>
                                                            <div class="form-group col-6 " style="margin-bottom: 0px">
                                                                <label for="pat">Patient: </label>
                                                                <h5 id="pat"><b>{{$case->patient_name}}</b></h5>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="form-group row">
                                                            <div class=" col-12 ">
                                                                <label><b>Jobs:</b></label><br>


                                                                @foreach( $case->jobs as $job)

                                                                    @php
                                                                        $unit = explode(', ',$job->unit_num);
                                                                    @endphp

                                                                    <span>{{$job->unit_num}} - {{$job->jobType->name ?? "No Job Type"}} - {{$job->material->name ?? "no material"}} {{$job->color =='0' ? "":" - " .$job->color}}
                                                                        {{$job->style == 'None' ? "":" - " .$job->style}} {{isset($job->implantR) && $job->jobType->id ==6  ?( " - Implant Type: " . $job->implantR->name): "" }}<br>
                                                                                    {{isset($job->abutmentR)  && $job->jobType->id ==6  ?( " Abutment Type: " . $job->abutmentR->name): "" }} </span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        @if(count($case->notes)>0)
                                                            <hr>
                                                            <label><b>Notes:</b></label><br>
                                                            @foreach($case->notes as $note)
                                                                <div class="su-3ed28a7e17 form-control"
                                                                     style="height:fit-content;width:80%;margin-bottom: 5px;"
                                                                     disabled>

                                                                    <span
                                                                        class="noteHeader">{{'['. substr( $note->created_at,0,16) . '] [' . $note->writtenBy->name_initials . '] : ' }}</span><br>
                                                                    <span class="noteText">{{$note->note}}</span>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer fullBtnsWidth">
                                                        <div class="row"
                                                             style=" margin-right: 0px; margin-left: 0px;width:100%">

                                                            @if(!isset($trashedCases))
                                                                <div class="row">
                                                                    <!-------------------------
                                                                           ------ View Voucher ------
                                                                           -------------------------->
                                                                    <div class="col-6 padding5px">
                                                                        <a href="{{route('view-voucher',$case->id)}}">
                                                                            <button type="button" class="btn btn-info ">
                                                                                <i
                                                                                    class="fas fa-print"></i> Print
                                                                                Voucher
                                                                            </button>
                                                                        </a></div>

                                                                    <!-------------------------
                                                                    -------- View Case --------
                                                                    -------------------------->
                                                                    <div class="col-6 padding5px">
                                                                        <a href="{{route('view-case',['id' =>$case->id ,'stage' =>-2 ])}}">
                                                                            <button type="button" class="btn btn-info ">
                                                                                <i
                                                                                    class="far fa-file-alt"></i> View
                                                                                Case
                                                                            </button>
                                                                        </a></div>
                                                                </div>
                                                                <div class="row">
                                                                    <!-------------------------
                                                                    ------- LOCK CASE -------
                                                                    -------------------------->
                                                                    @if(Auth()->user()->is_admin || $permissions->contains('permission_id', 130))
                                                                        @if(!$case->locked)
                                                                            <div class="col-4 padding5px ">
                                                                                <a href="{{route('lock-case',$case->id)}}">
                                                                                    <button type="button"
                                                                                            class=" btn btn-dark "><i
                                                                                            class="fas fa-lock"></i>
                                                                                        Lock Case
                                                                                    </button>
                                                                                </a></div>
                                                                        @endif
                                                                        @if($case->locked)
                                                                            <div class="col-4 padding5px ">
                                                                                <a href="{{route('unlock-case',$case->id)}}">
                                                                                    <button type="button"
                                                                                            class=" btn btn-dark "><i
                                                                                            class="fas fa-lock-open"></i>
                                                                                        Unlock Case
                                                                                    </button>
                                                                                </a></div>
                                                                        @endif
                                                                    @endif
                                                                    @if(Auth()->user()->is_admin )

                                                                        <!-------------------------
                                                                                 ------ DELETE CASE ------
                                                                                 -------------------------->
                                                                        @if(!$case->locked)
                                                                            <div class="col-4 padding5px ">
                                                                                <a data-clientName="{{ $case->client->name }}"
                                                                                   data-patientName="{{ $case->patient_name }}"
                                                                                   style="color:red"
                                                                                   onclick="caseDelConfirmation(event )"
                                                                                   href="{{route('delete-case',$case->id)}}">
                                                                                    <button type="button"
                                                                                            class="  btn btn-danger "><i
                                                                                            class="fas fa-trash"></i>
                                                                                        Delete Case
                                                                                    </button>
                                                                                </a></div>
                                                                        @endif
                                                                    @endif
                                                                    <!-------------------------
                                                                                  -------- Edit CASE --------
                                                                                  -------------------------->
                                                                    @if(Auth()->user()->is_admin ||
                                                                    ($permissions && ($permissions->contains('permission_id', 102))) ||
                                                                    ($permissions &&
                                                                    ((!isset($case->actual_delivery_date)&& $permissions->contains('permission_id', 115)))
                                                                    || ($case->jobs[0]->stage == 1 && $permissions->contains('permission_id', 1)))
                                                                    )
                                                                        @if(!$case->locked)

                                                                            <div class="col-4 padding5px">
                                                                                <a href="{{route('edit-case-view',$case->id)}}">
                                                                                    <button type="button"
                                                                                            class="btn btn-warning "><i
                                                                                            class="fa-solid fa-pen-to-square"></i>
                                                                                        Edit Case
                                                                                    </button>
                                                                                </a></div>
                                                                        @endif
                                                                    @endif

                                                                </div>
                                                                <div class="row">
                                                                    @if (isset($case->actual_delivery_date))
                                                                        @if ((Auth()->user()->is_admin  || $permissions->contains('permission_id', 116)) && !$case->locked)
                                                                            <!-------------------------
                                                                                  ------- Reject CASE -------
                                                                                  -------------------------->
                                                                            <div class="col-4 padding5px">
                                                                                <a href="{{route('reject-case-view',$case->id )}}">
                                                                                    <button type="button"
                                                                                            class="btn btn-outline-danger">
                                                                                        <i
                                                                                            class="fas fa-times x2"></i>
                                                                                        Reject case
                                                                                    </button>
                                                                                </a></div>
                                                                        @endif
                                                                        <!-------------------------
                                                                                  ------- Repeat CASE -------
                                                                                  -------------------------->
                                                                        @if ((Auth()->user()->is_admin  || $permissions->contains('permission_id', 117))&&!$case->locked)

                                                                            <div class="col-4 padding5px">
                                                                                <a href="{{route('repeat-case-view',$case->id)}}">
                                                                                    <button type="button"
                                                                                            class="btn btn-outline-warning ">
                                                                                        <i
                                                                                            class="fas fa-undo"></i>
                                                                                        Repeat case
                                                                                    </button>
                                                                                </a></div>

                                                                        @endif
                                                                        <!-------------------------
                                                                                  ------- Modify CASE -------
                                                                                  -------------------------->
                                                                        @if ((Auth()->user()->is_admin  || $permissions->contains('permission_id', 118)) && !$case->locked)
                                                                            <div class="col-4 padding5px">
                                                                                <a href="{{route('modify-case-view',$case->id)}}">
                                                                                    <button type="button"
                                                                                            class="btn btn-outline-warning  ">
                                                                                        <i
                                                                                            class="fa fa-broom "></i>
                                                                                        Modify case
                                                                                    </button>
                                                                                </a></div>
                                                                        @endif
                                                                    @endif
                                                                </div>
                                                                <div class="row">
                                                                    <!-------------------------
                                                                    -------- REDO CASE --------
                                                                    -------------------------->
                                                                    @if($case->delivered_to_client == 1)
                                                                        @if (Auth()->user()->is_admin  || $permissions->contains('permission_id', 119))

                                                                            <div class="col-4 padding5px">
                                                                                <a href="{{route('redo-case-view',$case->id)}}">
                                                                                    <button type="button"
                                                                                            class="btn btn-outline-warning ">
                                                                                        <i
                                                                                            class="fa fa-broom "></i>
                                                                                        Redo case
                                                                                    </button>
                                                                                </a></div>
                                                                        @endif
                                                                    @endif
                                                                </div>
                                                            @else
                                                                <!-------------------------
                                                                                ------ RESTORE CASE ------
                                                                                -------------------------->
                                                                <div class="col-12 padding5px">
                                                                    <a href="{{route('restore-case',$case->id)}}">
                                                                        <button type="button" class="btn btn-danger ">
                                                                            Restore case
                                                                        </button>
                                                                    </a></div>
                                                            @endif
                                                            <div class="col-12 padding5px">
                                                                <button type="button" class="btn btn-secondary "
                                                                        data-dismiss="modal" style="width:100%">Cancel
                                                                </button>
                                                            </div>
                                                        </div>


                                                    </div>


                                                </div>
                                            </div>

                                        </div>

                                    @endforeach
                                    </tbody>

                                </table>

                            </div>
                            <div  class="su-54c2afb7ba">

                            </div>
                        </div>
                    </div>

                    </div>
                </form>

                @foreach($cases as $case)
                    <x-partiels.caseActionsModal
                        :case="$case"
                        :modalId="'caseActionsModal' . $case->id"
                        :showCaseManagement="true"
                        :trashed="isset($trashedCases)" />
                @endforeach

                @push('js')
                    {{--<script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>--}}
                    <!-- Responsive and datable js -->
                    <script type="text/javascript">
                        $(document).ready(function () {

                            $("#casesTable").DataTable({
                                "pageLength": 25,
                                "searching": true,
                                "lengthChange": true,
                                "autoWidth": false,
                                "responsive": false,
                                "dom": "<'solent-datatable-toolbar'lf>r<'solent-table-scroll't><'solent-datatable-foot'ip>",
                                "initComplete": function () {
                                    const table = this.api();
                                    const actions = document.querySelector('.cases-filter-actions');
                                    if (!actions) return;

                                    actions.querySelectorAll('.toggle-vis').forEach(option => {
                                        const checkbox = option.querySelector('input[type="checkbox"]');
                                        checkbox.checked = table.column(Number(option.dataset.column)).visible();
                                    });

                                    actions.querySelector('.cases-columns-menu').addEventListener('click', event => event.stopPropagation());

                                    actions.addEventListener('change', event => {
                                        const option = event.target.closest('.toggle-vis');
                                        if (!option) return;

                                        table.column(Number(option.dataset.column)).visible(event.target.checked);
                                    });
                                },
                                "columnDefs": [
                                    { targets: [1, 8], visible: false },
                                    { targets: [4, 7], visible: !window.matchMedia('(max-width: 768px)').matches },
                                    { targets: [2, 3], className: 'solent-table-name' }
                                ],
                                "order": []
                                //{targets: [0, 1, 8], visible: false}
                            });


                        });

                        function caseDelConfirmation(ev) {
                            ev.preventDefault();
                            var urlToRedirect = ev.currentTarget.getAttribute('href'); //use currentTarget because the click may be on the nested i tag and not a tag causing the href to be empty
                            var clientName = ev.currentTarget.getAttribute('data-clientName');
                            var patientName = ev.currentTarget.getAttribute('data-patientName');

                            //console.log(urlToRedirect); // verify if this is the right URL
                            swal.fire({
                                title: "You sure You want to delete.. </br>" + clientName + " - " + patientName,
                                text: "This will also delete related info. (invoice, photos .. etc)?",
                                icon: "warning",
                                showDenyButton: true,
                                confirmButtonText: 'Delete Case',
                                denyButtonText: 'Cancel'
                            }).then((willDelete) => {
                                if (willDelete) {
                                    window.location = urlToRedirect;
                                } else {
                                    swal.fire("Case NOT deleted.");
                                }
                            });

                        }
                    </script>

                @endpush


                    @if ($cases instanceof \Illuminate\Pagination\Paginator)
        <nav class="solent-search-pagination" aria-label="{{ __('workspace.search_pages') }}">
            {{ $cases->links('pagination::simple-bootstrap-4') }}
        </nav>
    @endif
@endsection
