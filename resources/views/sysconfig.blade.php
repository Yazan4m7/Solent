@push('theme-scopes') sysconfig @endpush
@extends('layouts.app' ,[ 'pageSlug' => 'System Configuration' ])

@section('content')

    @php
        $permissions = Cache::get('user'.Auth()->user()->id);
    @endphp
    <div class="row" style="padding:20px;">
        <form class="kt-form" method="POST" action="{{route('update-sys-config')}}">
            @csrf

            <table >

                <tbody>
                <tr>
                    <td width="10%">
                    <div class="switch-label">
                        <span>Testing Environment</span>
                    </div>
                    </td>
                    <td>
                    <div class="switch-toggle">
                        <input type="checkbox" id="bluetooth" {{config('site_vars.environment') == 'testing' ? 'checked' : ''}}>
                        <label for="bluetooth"></label>
                    </div>
                    </td>
                </tr>
                <tr>
                    <td width="10%">
                        <div class="switch-label">
                            <span>Model Restriction</span>
                        </div>
                    </td>
                    <td>
                        <div class="switch-toggle">
                            <input type="checkbox" id="modelRestrict" {{config('site_vars.abutmentRestriction') == '1' ? 'checked' : ''}}>
                            <label for="modelRestrict"></label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td width="10%">
                        <div class="switch-label">
                            <span>Abutment Restriction</span>
                        </div>
                    </td>
                    <td>
                        <div class="switch-toggle">
                            <input type="checkbox" id="abutmentRestrict" {{config('site_vars.ModelRestriction') == '1' ? 'checked' : ''}}>
                            <label for="abutmentRestrict"></label>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
                <div class="kt-portlet__foot">
                    <div class="kt-form__actions">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="reset" class="btn btn-danger">Reset</button>
                    </div>
                </div>


        </form>
    </div>
@endsection
@push('js')
    <script>

    </script>
@endpush
