@push('theme-scopes') generic-invoices-list @endpush
@extends('layouts.app' ,[ 'pageSlug' => 'Invoices List' ])


@section('content')

    <x-page-header :title="trans('ui.dom')['Invoices List'] ?? 'Invoices List'"
        :subtitle="app()->getLocale() === 'ar' ? 'راجع الفواتير للفترة المحددة.' : 'Review invoices for the selected period.'" />

    @php($currencyLabel = (string) ($currencyContext['display'] ?? $currencyContext['code'] ?? 'JOD'))
    <head>

    </head>

<div class="invoice-page solent-table-frame">
    <section class="invoice-panel invoice-panel--filters" aria-label="Invoice filters">
    @if(isset($clients))
        <form class="kt-form invoice-filter-form" method="GET" action="{{route('invoices-index')}}">
    @else
        <form class="kt-form invoice-filter-form" method="GET" action="{{route('dentist-invoices',['id' =>$id])}}">
            <input type="hidden" class="form-control" name="id" value="{{$id}}">
    @endif
            <div class="invoice-filter-grid">
                <div class="invoice-filter-field">
                    <div class="kt-subheader__search">
                    <label class="solent-filter-label"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>From:</span></label>
                    <input dir="ltr" type="date" class="form-control" name="from" value="{{$from}}">
                    </div>
                </div>
                <div class="invoice-filter-field">
                    <div class="kt-subheader__search">
                    <label class="solent-filter-label"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>To:</span></label>
                    <input dir="ltr" type="date" class="form-control" name="to" value="{{$to}}">
                    </div>
                </div>
                @if(isset($clients))
                <div class="invoice-filter-field invoice-filter-field--doctor">
                    <div class="dropdown">
                        <label class="solent-filter-label"><i class="fa-solid fa-user-doctor" aria-hidden="true"></i><span>Doctor:</span></label>
                        <select style="width:100%"  class="selectpicker clearOnAll" multiple name="doctor[]" id="doctor" data-live-search="true" title="All" data-hide-disabled="true">

                            <option value="all" {{(isset($selectedClients) && $selectedClients== 'all') ? 'selected' : ''}}>All</option>
                            @foreach($clients as $d)
                                <option value="{{$d->id}}" {{(isset($selectedClients) && in_array($d->id ,$selectedClients)) ? 'selected' : ''}}>{{$d->name}}</option>
                            @endforeach

                        </select>
                    </div>
                </div>
                @endif
                <div class="invoice-filter-field invoice-filter-actions">
                    <div class="kt-form__actions">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <section class="invoice-panel invoice-panel--results" aria-label="Invoice results">
            <div class="invoice-results-summary">
                <h5 class="header-title">Total Amount:</h5>
                <h2 style=""><span class="su-ccff0e815e" dir="ltr">{{\App\View\Presenters\DisplayNumber::format($invoices->sum('amount'), 3)}}</span> <span  class="su-88b4d731d5">{{ $currencyLabel }}</span></h2>
            </div>
                                <table id="datatable" class="dataTable no-footer order-column display compact cell-border sunriseTable invoice-table" role="grid" aria-describedby="datatable_info">
                                    <thead>
                                    <tr role="row">
                                        <th>ID</th>
                                        <th>Doctor</th>
                                        <th>Patient name</th>
                                        <th>Amount</th>
                                        <th>Delivered on</th>

                      </tr>
                                    </thead>


                                    <tbody>
                                    @foreach($invoices as $invoice)
                                        @if(isset($invoice->case))
                                        <tr role="row" class="odd" onclick="window.location='{{route('view-invoice', $invoice->case->id)}}';">
                                            @else
                                            <tr role="row" class="odd" onclick="alert('This case has no invoice.');">
                                            @endif
                                            <td class="sorting_1" dir="ltr">{{$invoice->id}}</td>
                                            <td>{{$invoice->client->name}}</td>
                                            <td>{{isset($invoice->case) ? $invoice->case->patient_name :$invoice->discount_title }}</td>
                                            <td class="solent-number-cell" dir="ltr">{{\App\View\Presenters\DisplayNumber::format($invoice->amount, 3)}} {{ $currencyLabel }}</td>
                                            @if (isset($invoice->case) && isset($invoice->case->actual_delivery_date) )
                                            <td dir="ltr"> {{$invoice->case->actualDeliveryDate()}}&nbsp;&nbsp;&nbsp;&nbsp;{{$invoice->case->actualDeliveryTime()}}</td>
                                            @else
                                            <td>-</td>
                                            @endif

                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
    </section>
</div>


    @endsection


@push('js')

    <script type="text/javascript">
//        $(document).ready(function() {
//            $('#datatable').DataTable({
//                dom: 'Bfrtip',
//                buttons: [ 'csv', 'excel', 'pdf', 'print' ],
//                "pageLength": 25,
//                "searching": false,
//                "lengthChange": false,
//                "order": [[ 4, "desc" ]]
//            });
//        });
$(document).ready(function() {

        $('#datatable').dataTable({
            "fixedHeader": true,
            "colReorder": true,
            "responsive": false,
            "autoWidth": false,
            "columnDefs": [{ targets: [1, 2], className: 'solent-table-name' }],
            "sPaginationType": "full_numbers",
            "bLengthChange": true,
            "aLengthMenu": [[5, 10, 15, 20, -1], [5, 10, 15, 20, "All"]],
            "iDisplayLength": 20,
            "order": [[ 4, "desc" ]],
            "dom": "<'solent-datatable-toolbar'Bf><'solent-table-scroll't><'solent-datatable-foot'ip>",
            "bProcessing": true,
            buttons: [
                {extend: 'excel',text: 'Export Excel'}

            ]
            //{ dom: 'Bfrtip', buttons: ['colvis', 'excel', 'print'] }
            //  "bJQueryUI": true
            // "sDom": 'l<"H"Rf>t<"F"ip>'
        });
});
    </script>
    @endpush
