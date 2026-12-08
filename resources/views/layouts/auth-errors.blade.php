@if($errors->any())
    <div class="auth-errors">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif
