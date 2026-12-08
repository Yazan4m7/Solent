@csrf
@if (!empty($tenantDataContextToken))
    <input type="hidden" name="_data_context" value="{{ $tenantDataContextToken }}">
@endif
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
