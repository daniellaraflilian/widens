@if (file_exists(public_path('images/logo-widatra.png')))
    <img src="{{ asset('images/logo-widatra.png') }}" alt="PT Widatra Bhakti" {{ $attributes->merge(['class' => 'h-9 w-auto']) }}>
@else
    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-800 text-white font-semibold"<img src="{{ asset('images/logo-widatra.png') }}" alt="Logo PT Widatra Bhakti" {{ $attributes->merge(['class' => 'h-10 w-auto']) }}>/span>
@endif