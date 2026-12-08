@push('theme-scopes') cases-cases-viewonly @endpush
@extends('layouts.app' ,[ 'pageSlug' => $viewCase])

@section('content')
    @php
        $ui = trans('ui.dom');
    @endphp
    <link rel="stylesheet" href="{{asset('assets/css/lightgallery.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/jquery.imagesloader.css')}}" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/lightgallery/1.3.9/css/lightgallery.min.css" rel="stylesheet">


    @php
        $jobs = $jobs ?? (($stage == -2 || $stage > 5) ? $case->jobs : $case->jobs->where('stage', $stage));
        $jobs = $jobs->values();
        $deliveryDateTime = $case->initial_delivery_date
            ? \Carbon\Carbon::parse(str_replace('T', ' ', $case->initial_delivery_date))
            : null;
        $caseTone = $case->actual_delivery_date || $case->delivered_to_client ? 'success' : ($deliveryDateTime?->isPast() ? 'danger' : 'warning');
        $caseStatus = __('workspace.' . ['success' => 'delivered', 'danger' => 'overdue', 'warning' => 'pending'][$caseTone]);
        $caseNumber = $case->case_id ?: $case->id;
        $caseDoctor = $case->client?->name;
        $caseDate = $deliveryDateTime?->format('Y-m-d H:i');
        $caseDetails = [
            ['icon' => 'fa-regular fa-calendar', 'label' => __('workspace.scheduled'), 'value' => $caseDate, 'ltr' => true],
            ['icon' => 'fa-solid fa-hashtag', 'label' => __('workspace.case_id'), 'value' => $caseNumber, 'ltr' => true],
            ['icon' => 'fa-solid fa-user-doctor', 'label' => __('workspace.doctor'), 'value' => $caseDoctor],
            ['icon' => 'fa-solid fa-list', 'label' => __('workspace.jobs'), 'value' => number_format($jobs->count()), 'ltr' => true],
        ];
        $printLabelData = [
            'caseId' => $case->case_id,
            'doctor' => $caseDoctor,
            'patient' => $case->patient_name,
            'deliveryDate' => $deliveryDateTime ? $deliveryDateTime->format('d-M') : '',
            'deliveryTime' => $deliveryDateTime ? $deliveryDateTime->format('g:i a') : '',
            'jobs' => $jobs->map(function ($job) {
                $units = array_filter(array_map('trim', explode(',', $job->unit_num ?? '')));
                return [
                    'jobType' => $job->jobType->name ?? '',
                    'material' => $job->material->name ?? '',
                    'color' => $job->color ? trim($job->color) : '-',
                    'quantity' => count($units) ?: 0,
                ];
            })->values(),
        ];
    @endphp


    <x-detail-heading icon="fa-solid fa-briefcase" :label="__('workspace.case')" :title="$case->patient_name ?: $caseNumber"
        :status="$caseStatus" :tone="$caseTone" :facts="array_slice($caseDetails, 0, 3)">
        @if ($case->actual_delivery_date)
            <a href="{{ route('print-invoice', $case->id) }}" class="btn btn-primary solent-outlined-action">{{ __('workspace.print_invoice') }}</a>
        @endif
        @if (auth()->user()->is_admin || Cache::get('user' . auth()->id())?->contains('permission_id', 103))
            <a href="{{ route('cases-index') }}" class="btn btn-secondary">{{ __('workspace.cases') }}</a>
        @endif
    </x-detail-heading>
    @if ($caseTone === 'danger')
        <x-record-alert :title="__('workspace.overdue_case')" :message="__('workspace.overdue_hint')">
            @if (auth()->user()->is_admin || Cache::get('user' . auth()->id())?->contains('permission_id', 109))
                <a class="btn btn-secondary" href="{{ route('delivery-schedule') }}">{{ __('workspace.view_overdue') }}</a>
            @endif
        </x-record-alert>
    @endif
    <div class="solent-detail-layout">
        <div class="solent-detail-main">
            <div class="card solent-view-case">
    <div class="kt-form noteform solent-view-case__body">
    <!-- CASE INFO -->

        <div class="row solent-view-case__details-grid">
            <div class="col-md-3 col-xs-6 col-l-3 col-xl-3">
                <div class="col-md-12 col-xs-12"><label>Doctor:</label></div>
                <div class="col-md-12 col-xs-12">


                    <bdi class="solent-print-value">{{ $case->client?->name ?? '—' }}</bdi>
                    <select  class="selectpicker"  name="doctor"  data-container="body" data-live-search="true"  title="Select a doctor" disabled  >
                        @foreach($clients as $client)
                            <option value="{{$client->id}}" {{$case->client->id == $client->id ? "selected" : ""}} >{{$client->name}}</option>
                        @endforeach

                    </select>

                </div> </div>
            <div class="col-md-3  col-xs-6 col-l-3  col-xl-3">
                <div class="col-md-12 col-xs-12"><label>{{ $ui['Patient name:'] ?? 'Patient name:' }}</label></div>
                <div class="col-md-12 col-xs-12"><bdi class="solent-print-value">{{ $case->patient_name }}</bdi><input class="form-control" type="text" name="patient_name" value="{{$case->patient_name}}" disabled /></div>
            </div>
            <div class="col-md-3  col-xs-6 col-l-3  col-xl-3">
                <div class="col-md-6 col-xs-12"><label>{{ $ui['Case ID:'] ?? 'Case ID:' }}</label></div>
                <div class="col-md-12 col-xs-12">

                    <bdi dir="ltr">{{$case->case_id}}</bdi>

                </div>

            </div>

        </div>

<br/>
        <div class="row solent-view-case__details-grid">

            <div class="col-md-4  col-xs-6 col-l-2  col-xl-3">
                <div class="col-md-12 col-xs-12"><label>{{ $ui['Delivery Date:'] ?? 'Delivery Date:' }}</label></div>
                <div class="col-md-12 col-xs-12">
                    <bdi class="solent-print-value" dir="ltr">{{ $caseDate ?: '—' }}</bdi>
                    <input dir="ltr" class="form-control SDTP" name="delivery_date"  type="text"   value="{{$case->initial_delivery_date}}" required disabled/>
                </div>
            </div>
            <div class="col-md-4  col-xs-6 col-l-2  col-xl-3">
                <div class="col-md-12 col-xs-12"><label>Tags:</label></div>
                <div class="col-md-12 col-xs-12">
                    <bdi class="solent-print-value">{{ collect($tags)->whereIn('id', $tagsAsArray)->pluck('text')->implode(', ') ?: '—' }}</bdi>
                    <select class="select selectpicker" name="tags[]" multiple data-mdb-placeholder="Tags" multiple disabled>
                        @foreach($tags as $tag)
                            <option style="color:{{$tag->color}}" value="{{$tag->id}}" {{in_array($tag->id ,$tagsAsArray) ? 'selected' : ''}}>{{$tag->text}}</option>
                        @endforeach
                    </select>

                </div>
            </div>
            <div class="col-md-4 col-xs-6 col-l-2 col-xl-3">
                <div class="col-md-12 col-xs-12"><label>Impression Type:</label></div>
                <div class="col-md-12 col-xs-12">
                    <bdi class="solent-print-value">{{ collect($impressionTypes)->firstWhere('id', $case->impression_type)?->name ?? '—' }}</bdi>
                    <select  class="form-control" name="impression_type" type="text"  data-container="body" data-live-search="true" title="Select impression" data-hide-disabled="true" disabled >

                        @foreach($impressionTypes as $impression)
                            <option value="{{$impression->id}}" {{ $impression->id == $case->impression_type ? ' selected' : ' ' }}>
                                {{$impression->name}}
                            </option>
                        @endforeach
                    </select></div>
            </div>
        </div>


        <!-- JOB INFO ICON-->
        <br>
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h5 class="kt-portlet__head-title">
                    <i class="fa  fa-suitcase"  style="width:3%"></i> Job information
                </h5>
            </div>
        </div>
        <hr>


        <!-- JOBS REPEATER -->

        <div  id="kt_repeater_1" style=" padding-right: 15px">
            <div  data-repeater-list="repeat">
                <div data-repeater-item>
                    <div class="form-group form-group ">
                        <div data-repeater-list="repeat" class="col-12">
                                <table id="tech-companies-1" class="table sunriseTable table-striped jobsTable">
                                    <thead>
                                    <tr>
                                        <th id="tech-companies-1-col-0">Unit Num</th>

                                        <th data-priority="3" id="tech-companies-1-col-2">Job Type</th>
                                        <th data-priority="1" id="tech-companies-1-col-3">Material</th>
                                        <th data-priority="3" id="tech-companies-1-col-4">Color</th>
                                        <th data-priority="3" id="tech-companies-1-col-5">Style</th>
                                        <th data-priority="3" id="tech-companies-1-col-5">Status</th>
                                        <th data-priority="6" id="tech-companies-1-col-6">Others</th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($jobs as $job)

                                        @php
                                            $unit = explode(', ',$job->unit_num);
                                        @endphp
                                    <tr >

                                        <th colspan="1" data-columns="tech-companies-1-col-0">{{$job->unit_num}}</th>

                                        <td data-priority="3" colspan="1" data-columns="tech-companies-1-col-2">{{$job->jobType->name}}</td>
                                        <td data-priority="1" colspan="1" data-columns="tech-companies-1-col-3">{{$job->material->name}}</td>
                                        <td data-priority="3" colspan="1" data-columns="tech-companies-1-col-4">{{$job->color =='0' ? "No color":$job->color}}</td>
                                        <td data-priority="3" colspan="1" data-columns="tech-companies-1-col-5">{{$job->style }}</td>
                                        <td data-priority="3" colspan="1" data-columns="tech-companies-1-col-5">
                                            <b  class="su-96139094e9">{{$job->status()}}</b>
                                        </td>
                                        <td data-priority="6" colspan="1" data-columns="tech-companies-1-col-6">
                                            @if(isset($job->abutmentDelivery))
                                                @foreach($job->abutmentDelivery as $delivery)
                                                    <span>{{$delivery->implant->name?? "None" }}{{' - ' . $delivery->abutment->name?? "None" }}{{ ' - ' . $delivery->code?? "None"}} </span>
                                                    <br>

                                                @endforeach
                                            @else
                                                <span>"Err" </span>
                                            @endif

                                            @if(isset($job->originalJob))
                                            @if(isset($job->originalJob->abutmentDelivery))
                                                @foreach($job->originalJob->abutmentDelivery as $delivery)
                                                    <span>{{$delivery->implant->name?? "None" }}{{' - ' . $delivery->abutment->name?? "None" }}{{ ' - ' . $delivery->code?? "None"}} </span>
                                                    <br>

                                                @endforeach
                                            @else
                                                <span>"Err" </span>
                                            @endif
                                            @endif

                                           @if(isset($job->abutmentR)  && $job->jobType->id ==6)
                                                <span>   Abutment Type:  {{$job->abutmentR->name}} <br></span>
                                            @endif
                                        @if($job->has_been_rejected) <span  class="su-3a81ea3f00"><b>PARTIALLY/ FULLY</b></span> <span  class="su-90ad96210e"><b>REJECTED</b></span> @endif
                                                @if($job->is_repeat)  <span  class="su-90ad96210e"><b>REPEAT</b></span> @endif
                                                @if($job->is_modification)<span  class="su-90ad96210e"><b>MODIFICATION</b></span>@endif
                                                @if($job->is_redo)<span  class="su-90ad96210e"><b>REDO</b></span>@endif
                                        @if(isset($job->redone_job_id))<span  class="su-90ad96210e"><b>HAS A REDO JOB BELOW</b></span>@endif
                                        </td>
                                        @if($job->is_rejection) <td class="reOverlay">REJECTION</td> @endif
                                        @if(isset($job->modified_job_id)) <td class="reOverlay">COMPLETED & UNDER MODIFICATION BELOW</td> @endif

                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                        </div>
                    </div>
                </div>
            </div>
           <!-- <a href="javascript:;" data-repeater-create="" class="btn btn-info  btn-sm" id="addJobBtn" >
                <i class="fa fa-plus-square"></i> Add
            </a> -->
        </div>

        <br>
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h5 class="kt-portlet__head-title">
                    <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                    {{ $ui['Case History'] ?? 'Case History' }}
                </h5>
            </div>
        </div>
        <hr>
        <!-- HISTORY -->
        <div class="historyTable">
        <table class="sunriseTable table sunriseTable table-striped " >
            <thead>
            <tr>
                <th>Stage</th>
                <th>Employee</th>
                <th>Started On</th>
                <th>Finished On</th>
            </tr>
            </thead>
            <tbody>
            @php
                $stages = array('Design','Milling','3D Printing','Sintering','Pressing','Finishing','QC'    );
            $i=1;
            @endphp
            @foreach ($stages as $key => $value)
                <tr>
                    <td class="stageName">{{$value}}</td>
                    @php $log = $case->logs->where('stage',$i)->where("is_completion",1)->first(); @endphp
                    @if($case->logs->where('stage',$i)->where('stage',$i)->first() !== null)
                    <td>{{$case->logs->where('stage',$i)->where("is_completion",1)->first() ? $case->logs->where('stage',$i)->where("is_completion",1)->first()->user->fullName() : " - "}}</td>
                    <td>{{$case->logs->where('stage',$i)->where("is_completion",0)->first() ? substr($case->logs->where('stage',$i)->where("is_completion",0)->first()->created_at,0,16) : " - "}}</td>
                    <td>{{$case->logs->where('stage',$i)->where("is_completion",1)->first() ? substr($case->logs->where('stage',$i)->where("is_completion",1)->first()->created_at,0,16) : " - "}}</td>
                    @else
                    <td>-</td><td>-</td><td>-</td>
                    @endif
                </tr>
                @php $i = $i+1; @endphp
            @endforeach
            <tr>
                <td class="stageName">Delivery</td>
                @php
                    $deliveryCompletionLog = $case->logs->where('stage', 8)->where('is_completion', 1)->first();
                    $deliveryStartLog = $case->logs->where('stage', 8)->where('is_completion', 0)->first()
                        ?: $case->logs->where('stage', 8)->where('is_completion', 3)->first();
                @endphp
                @if($deliveryCompletionLog !== null)
                    <td>{{optional($deliveryCompletionLog->user)->fullName() ?: '-'}}</td>
                    <td>{{$deliveryStartLog ? substr($deliveryStartLog->created_at, 0, 16) : '-'}}</td>
                    <td>{{substr($deliveryCompletionLog->created_at, 0, 16)}}</td>
                @else
                    <td>-</td><td>-</td><td>-</td>
                @endif
            </tr>


            </tbody>
        </table>
        </div>

        <div class="solent-view-case__timeline-scroll" dir="ltr">
        <div class="Timeline">

            <svg height="5" width="10">
                <line x1="0" y1="0" x2="10" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>

            <div class="event1">
                <div class="event1Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            DESIGN
                            <div class="MonthYear">{{$case->logs->where('stage',1)->where("is_completion",1)->first() ? substr($case->logs->where('stage',1)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>
                    <div class="eventTitle">{{$case->logs->where('stage',1)->where("is_completion",1)->first() ? $case->logs->where('stage',1)->first()->user->name_initials : "-"}}</div>
                </div>


                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>
                {{--<div class="time">9 : 27 AM</div>--}}

            </div>

            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>
            <div class="event2">

                <div class="event2Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            MILLING
                            <div class="MonthYear">{{$case->logs->where('stage',2)->where("is_completion",1)->first() ? substr($case->logs->where('stage',2)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>
                    <div class="eventTitle">{{$case->logs->where('stage',2)->where("is_completion",1)->first() ? $case->logs->where('stage',2)->first()->user->name_initials : "-"}}</div>
                </div>

                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>

            </div>

            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>
            <div class="event1">
                <div class="event1Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            3D Printing
                            <div class="MonthYear">{{$case->logs->where('stage',3)->where("is_completion",1)->first() ? substr($case->logs->where('stage',3)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>
                    <div class="eventTitle">{{$case->logs->where('stage',3)->where("is_completion",1)->first() ? $case->logs->where('stage',3)->first()->user->name_initials : "-"}}</div>
                </div>

                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>


            </div>

            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>
            <div class="event2">

                <div class="event2Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            Sintering
                            <div class="MonthYear">{{$case->logs->where('stage',4)->where("is_completion",1)->first() ? substr($case->logs->where('stage',4)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>
                    <div class="eventTitle">{{$case->logs->where('stage',4)->where("is_completion",1)->first() ? $case->logs->where('stage',4)->first()->user->name_initials : "-"}}</div>
                </div>

                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>

            </div>

            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>
            <div class="event1">
                <div class="event1Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            Pressing
                            <div class="MonthYear">{{$case->logs->where('stage',5)->where("is_completion",1)->first() ? substr($case->logs->where('stage',5)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>
                    <div class="eventTitle">{{$case->logs->where('stage',5)->where("is_completion",1)->first() ? $case->logs->where('stage',5)->first()->user->name_initials : "-"}}</div>
                </div>

                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>


            </div>

            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>
            <div class="event2">

                <div class="event2Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            Finishing
                            <div class="MonthYear">{{$case->logs->where('stage',6)->where("is_completion",1)->first() ? substr($case->logs->where('stage',6)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>
                    <div class="eventTitle">
                        {{$case->logs->where('stage',6)->where("is_completion",1)->first() ? $case->logs->where('stage',6)->first()->user->name_initials : "-"}}</div>
                  </div>


                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>

            </div>

            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>
            <div class="event1">
                <div class="event1Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            QC
                            <div class="MonthYear">{{$case->logs->where('stage',7)->where("is_completion",1)->first() ? substr($case->logs->where('stage',7)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>
                    <div class="eventTitle">{{$case->logs->where('stage',7)->where("is_completion",1)->first() ? $case->logs->where('stage',7)->first()->user->name_initials : "-"}}</div>
                </div>

                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>

            </div>
            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>
            <div class="event2">

                <div class="event2Bubble">
                    <div class="eventTime">

                        <div class="Day">
                            Delivery
                            <div class="MonthYear">{{$case->logs->where('stage',8)->where("is_completion",1)->first() ? substr($case->logs->where('stage',8)->where("is_completion",1)->first()->created_at,0,16) : "-"}}</div>
                        </div>
                    </div>

                    <div class="eventTitle">
                        @if ( $case->logs->where('stage',8)->where("is_completion",1)->first() !== null)
                        {{ $case->logs->where('stage',8)->where("is_completion",1)->first()->user->name_initials }}
                        @elseif ($case->logs->where('stage',8)->where("is_completion",3)->first() !== null)
                        {{ $case->logs->where('stage',8)->where("is_completion",3)->first()->user->name_initials }}
                        @else
                        -
                        @endif
                    </div>
                </div>

                <svg height="20" width="20">
                    <circle cx="10" cy="11" r="5" fill="#004165" />
                </svg>

            </div>
            <svg height="5" width="100">
                <line x1="0" y1="0" x2="100" y2="0" style="stroke:#004165;stroke-width:5" />
                Sorry, your browser does not support inline SVG.
            </svg>

        </div>
        </div>


        <!-- NOTES SECTION -->
        <br>
        <div class="kt-portlet__head">
            <div class="kt-portlet__head-label">
                <h5 class="kt-portlet__head-title">
                    <i class="fa fa-sticky-note" style="width:2%"></i> Additional information
                </h5>
            </div>
        </div>
        <hr>
        <br>
        <div class="form-group solent-view-case__additional">
            <label >Notes:</label>

            @foreach($case->notes as $note)

                <div class="form-control solent-view-case__note" disabled>

                    <span class="noteHeader">{{'['. substr( $note->created_at,0,16) . '] [' . $note->writtenBy->name_initials . '] : ' }}</span><br> <span class="noteText">{{$note->note}}</span>
                </div>
            @endforeach

            <form  style="" class="noteform " method="POST" enctype="multipart/form-data"   action="{{route('new-note')}}">
                @csrf
                <div class="row solent-view-case__note-form-row">
                    <input type="hidden" name="case_id_for_note" value ="{{$case->id}}">
                    <div class="col-md-6 col-xs-6">
                        <input class="form-control" type="text" name="newNote" placeholder="{{ $ui['Add a note'] ?? 'Add a note' }}" />
                    </div>

                    <div class="col-md-3 col-xs-3" style="margin: 0px">
                    <button type="submit" class="btn btn-primary">{{ $ui['Add note'] ?? 'Add note' }}</button>
                    </div>


                </div>
                </form>
            <br><br>
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h5 class="kt-portlet__head-title">
                        <i class="fa fa-paperclip" aria-hidden="true"></i>
                        {{ $ui['Attachments:'] ?? 'Attachments:' }}
                    </h5>
                </div>
            </div>
            <hr>
        <!-- Photos SECTION -->
        <div class="container" style="margin-top:10px;">

            <div class="demo-gallery">
                <ul id="lightgallery" class="list-unstyled row">
                    @foreach($case->photos as $photo)
                        <li class="col-xs-6 col-sm-4 col-md-2 col-lg-2" data-responsive="{{asset($photo->path)}}" data-src="{{asset($photo->path)}}">
                            <a href="">
                                <img class="img-responsive" src="{{asset($photo->path)}}">
                            </a>
                        </li>
                    @endforeach

                </ul>
            </div>
        </div>

        <br>
        {{--<div class="form-group form-group-last">--}}
            {{--<label for="images">Add Photos:</label>--}}
            {{--<input required type="file" id="images" class="form-control" name="images[]" placeholder="address" multiple disabled>--}}
        {{--</div>--}}
        </div>
    </div>

    </div>


        </div>
        <x-detail-rail :status="$caseStatus" :tone="$caseTone" :rows="$caseDetails">
            <div class="solent-view-case__toolbar solent-action-tiles">
        <button type="button" class="btn btn-secondary printMiniLabelBtn" onclick="PrintMinimizedLabel()">
            <i class="fa-solid fa-tag" aria-hidden="true"></i>
            {{ $ui['Print Mini Label'] ?? 'Print Mini Label' }}
        </button>
        <button type="button" class="btn btn-secondary" onclick="PrintLabel()">
            <i class="fa-solid fa-tag" aria-hidden="true"></i>
            {{ $ui['Print Label'] ?? 'Print Label' }}
        </button>
        <a class="btn btn-secondary" href="{{ route('case.box-sticker', $case->id) }}" target="_blank" rel="noopener">
            <i class="fa-solid fa-tag" aria-hidden="true"></i>
            {{ app()->getLocale() === 'ar' ? 'طباعة ملصق الصندوق' : 'Print Box Sticker' }}
        </a>
    </div>
            @if (auth()->user()->is_admin || Cache::get('user' . auth()->id())?->contains('permission_id', 109))
                <div class="solent-action-rows">
                    <a href="{{ route('delivery-schedule') }}"><i class="fa-solid fa-truck" aria-hidden="true"></i>{{ __('workspace.delivery_schedule') }}</a>
                </div>
            @endif
        </x-detail-rail>
    </div>

@endsection
@push('js')

    <script>

        $(document).ready(function () {

            $('#lightgallery').lightGallery();

        });

        window.casePrintData = @json($printLabelData);

    </script>

    @include('cases.partials.case-printing')
@endpush
