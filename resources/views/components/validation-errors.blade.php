@if ($errors->any())
    <section role="alert" class="validation-errors">
        <h2>Periksa kembali isian Anda</h2>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </section>
@endif
