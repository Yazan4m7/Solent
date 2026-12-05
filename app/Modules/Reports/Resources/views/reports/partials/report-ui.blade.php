@push('theme-scopes') reports-reports-partials-report-ui @endpush


@push('js')
    <script>
        $(function () {
            window.setTimeout(function () {
                if ($.fn.selectpicker) {
                    $('.report-filters .selectpicker').selectpicker('refresh');
                }
                if (!$.fn.DataTable) {
                    return;
                }

                function normalizeReportTable(table) {
                    var $table = $(table);
                    var $bodyHeader = $table.find('tbody > tr.tableHeaderRow').first();

                    if (!$bodyHeader.length) {
                        return;
                    }

                    var $thead = $table.children('thead');
                    if (!$thead.length) {
                        $thead = $('<thead></thead>').prependTo($table);
                    }

                    $thead.append($bodyHeader);
                }

                $('table.report-table').not('#datatable').each(function () {
                    if ($.fn.DataTable.isDataTable(this)) {
                        return;
                    }

                    normalizeReportTable(this);

                    $(this).DataTable({
                        autoWidth: false,
                        buttons: window.solentDataTableButtons ? window.solentDataTableButtons(false) : [],
                        info: false,
                        lengthChange: false,
                        ordering: false,
                        paging: false,
                        searching: true,
                        dom: "<'report-datatable-toolbar'Bf>rt",
                        language: Object.assign({}, window.SolentI18n?.dataTables || {}, {
                            search: '',
                            searchPlaceholder: @json(trans('ui.dom')['Search report...'] ?? 'Search report...')
                        })
                    });
                });
            }, 0);
        });
    </script>
@endpush
