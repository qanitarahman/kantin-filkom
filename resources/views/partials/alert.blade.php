@if (session('status'))
    <div class="banner ok" role="status">
        @include('partials.ikon', ['nama' => 'centang'])
        <span>{{ session('status') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="banner" role="alert">
        @include('partials.ikon', ['nama' => 'peringatan'])
        @if (($semua ?? false) && $errors->count() > 1)
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        @else
            <span>{{ $errors->first() }}</span>
        @endif
    </div>
@endif
