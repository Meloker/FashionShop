@if($errors->any())
    <div align="center" class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div align="center" class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
