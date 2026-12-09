@if ($errors->any())
    <div class="alert alert-error">
        <strong data-i18n="checkTheForm"></strong>
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
