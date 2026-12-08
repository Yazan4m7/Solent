@push('theme-scopes') generic-screen @endpush
@extends('layout.mainlayout_blank')

@section('title')

@endsection

@section('head')
    <!-- Responsive and DataTables -->
    <meta http-equiv="refresh" content="10">

@endsection

@section('content')

    <div class="case-monitor-page">
    <span class="lastRefresh" style="">Last refresh : <b>{{now()->format('g:i A')}}</b></span>
    <div class="row case-monitor-grid">
        @php
            $stages = array('null', "Design", "Milling", "3D Printing", "Sintering Furnace", "Pressing Furnace
            ","Finishing & Build up", "Quality Control", "Delivery");
            $ui = trans('ui.dom');
        @endphp

        @foreach($stages as $stage => $stageTitle)
            @php
                if($stage ==0 ||$stage ==3 ||$stage ==7)
                continue;
            else
            $filteredCases = $casesByStage[$stage] ?? collect();

            @endphp
            <div class="col-12 col-md-6 col-xl-4 case-monitor-card">
                <div class="portlet" id="accordion{{$stage}}">
                    <div class="portlet-heading case-monitor-stage-heading">
                        <div class="case-monitor-header">
                            <h3 class="portlet-title text-white case-monitor-title" dir="auto">{{$stageTitle}}</h3>
                            <h3 class="portlet-title text-white case-monitor-count">{{$filteredCases->count()}}</h3>
                        </div>
                        <div class="portlet-widgets">

                            <span class="divider"></span>
                            <a data-toggle="collapse" data-parent="#accordion{{$stage}}" href="#bg-info{{$stage}}"></a>
                        </div>

                    </div>
                    <div id="bg-info{{$stage}}" class="panel-collapse collapse in show" style="">
                        <div class="portlet-body" style="padding-top:5px">
                            <table class="table display responsive screenTables case-monitor-table"  style="width:100%">
                                <thead>
                                <tr>
                                    <th class="idColumn" scope="col">ID</th>
                                    <th class="case-monitor-doctor-column" scope="col">{{ $ui['Doctor'] ?? 'Doctor' }}</th>
                                    <th class="case-monitor-patient-column" scope="col">{{ $ui['Patient'] ?? 'Patient' }}</th>
                                    <th class="case-monitor-date-column" scope="col">{{ $ui['Delivery date'] ?? 'Delivery date' }}</th>
                                    <th class="case-monitor-units-column" scope="col">#</th>
                                    <th class="solent-case-status-column case-monitor-status-column" scope="col">{{ $ui['Status'] ?? 'Status' }}</th>
                                    <!--  <th>Actions</th> -->
                                </tr>
                                </thead>
                                <tbody>
                                @php $flag = ""; @endphp
                                @foreach ($filteredCases as $case)
                                    @php
                                        $notReady=false;
                                    @endphp

                                    @if ($stage == 6 )
                                        @php
                                            $notReady=false;
                                            if (!$case->shouldShowForFinishing()) continue;
                                            if(!$case->allUnitsAtFinishing())
                                            $notReady=true;
                                        @endphp
                                    @endif
                                    <tr class="">
                                        <td class="idColumn"><p class="text-primary">{{$case->id}}</p></td>
                                        <td class="case-monitor-doctor-column"><p class="" dir="auto">{{$case->client->name}}</p></td>
                                        <td class="case-monitor-patient-column" style="padding:0"><p class="" dir="auto">{{$case->patient_name}}@if($notReady) <span style="float:right;line-height: 1;" class="su-ce47d0dcec">
                                                                            Not <br>
                                                                            Ready
                                                                            </span>
                                                @endif</p></td>
                                        <td class="case-monitor-date-column" style="padding:0px"><p class="" dir="ltr">{{date_format(date_create($case->initDeliveryDate()),"d-M") }}</p></td>
                                        <td class="case-monitor-units-column"><p class="">{{$case->unitsAmount($stage)}}</p></td>
                                        <td class="solent-case-status-column case-monitor-status-column">
                                            @php
                                                $status = $case->statusAt($stage);
                                                $statusLabel = $status === 'DC' ? 'Completed' : $status;
                                                $statusLabel = $ui[$statusLabel] ?? $statusLabel;
                                            @endphp

                                            @if(str_contains($status, "In-Progress") || str_contains($status, "Active") )
                                                @php
                                                    $job = $case->jobs->where("stage",$stage)->first();
                                                    if(isset($job->assignedTo))
                                                    $employee =$job->assignedTo;
                                                    elseif (isset($job->deliveryDriver))
                                                     $employee =$job->deliveryDriver;
                                                    else
                                                    $employee= null;
                                                @endphp
                                            <span class="badge badge-primary solent-case-status-badge">
                                                               <span> {{$employee != null ? $employee->name_initials : "N/A"}}
                                                               </span></span>
                                            @elseif(str_contains($status, "Assigned"))
                                                <span class="badge badge-warning solent-case-status-badge">
                                                        {{ $statusLabel }}</span>

                                            @elseif(str_contains($status, "Waiting"))
                                            <span class="badge badge-danger solent-case-status-badge">
                                                        {{ $statusLabel }}</span>
                                            @elseif($status === 'DC' || $status === 'Completed')
                                            <span class="badge badge-success solent-case-status-badge">
                                                        {{ $statusLabel }}</span>
                                            @else
                                            <span class="badge badge-warning solent-case-status-badge">
                                                             {{ $statusLabel }} </span>

                                            @endif
                                        </td>

                                    </tr>


                                @endforeach

                                </tbody>
                            </table></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Destroy any existing DataTables to prevent reinitialisation error
            $('.screenTables').each(function() {
                if ($.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable().destroy();
                }
            });

            $('.screenTables').DataTable({

                "pageLength": 25,
                "searching": false,
                "lengthChange": false,
                "ordering": false,
                "paging": false,
                "scrollY": true,
                "responsive" : false,
                "columnDefs": [
                    { targets: [0], visible: false},
                ],
            });
            $('.screenTables').each(function(i, obj){

                if ( $(obj).height() < 227) return;
                var speedOfScrollingDown =  $(obj).find('tr').length *470;
                var speedOfScrollingUp = $(obj).find('tr').length *470;
                var timeToWaitOnBottom =  2500;
                var timeToWaitOnTop =  2500;

                setTimeout(function() {
                    $(obj).parent().animate({ scrollTop:  $(obj).height() },
                        // Duration of Scrolling
                        speedOfScrollingDown);
                },timeToWaitOnBottom);

                // First scroll to TOP [ONCE]
                setTimeout(function() {
                        $(obj).parent().animate({
                                // Scroll to where:
                                scrollTop:0
                            },
                            // Duration of scrolling:
                            speedOfScrollingUp);
                    },
                    // Time to wait before scrolling back to TOP
                    timeToWaitOnTop + speedOfScrollingUp + speedOfScrollingDown + timeToWaitOnBottom);


                /* ------------------------------------------------ */
                setInterval(function(){

                    $(obj).parent().animate({ scrollTop:
                            // Position to scroll to ( do not change)
                                $(obj).height() },
                        // Speed of scrolling down
                        speedOfScrollingDown);

                    setTimeout(function() {
                        $(obj).parent().animate({scrollTop:
                                // Position to scroll to ( do not change)
                                    0},
                            // Speed of scrolling back up
                            speedOfScrollingUp);
                        // run 'setTimeOut' or Scroll to top after  xxxx milliseconds
                    },timeToWaitOnBottom+speedOfScrollingDown);

                    // Time it takes to execute code above and wait between execution (every xxxx milliseconds)
                    // increase to make it wait on top

                },timeToWaitOnTop + speedOfScrollingUp + speedOfScrollingDown + timeToWaitOnBottom);

            });


            // First scroll to bottom [ONCE]
//
//            $(".dataTables_scrollBody").animate({ scrollTop: $(".dataTables_scrollBody").height() },
//                // Duration of Scrolling
//                2000);
//
//
//            // First scroll to TOP [ONCE]
//            setTimeout(function() {
//                $('.dataTables_scrollBody').animate({
//                    // Scroll to where:
//                        scrollTop:0
//                    },
//                    // Duration of scrolling:
//                    2000);
//            },
//                // Time to wait before scrolling back to TOP
//                8000);

//            setInterval(function(){
//
//                $(".dataTables_scrollBody").animate({ scrollTop:
//                    // Position to scroll to ( do not change)
//                        $(".dataTables_scrollBody").height() },
//                    // Speed of scrolling down
//                    1000);
//
//                setTimeout(function() {
//                    $('.dataTables_scrollBody').animate({scrollTop:
//                            // Position to scroll to ( do not change)
//                            0},
//                    // Speed of scrolling back up
//                    1000);
//                    // run 'setTimeOut' or Scroll to top after  xxxx milliseconds
//                },3000);
//
//            // Time it takes to execute code above and wait between execution (every xxxx milliseconds)
//            // increase to make it wait on top
//
//            },5000);
        });
    </script>
@endsection
