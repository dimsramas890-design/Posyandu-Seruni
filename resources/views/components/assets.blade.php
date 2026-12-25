@php
    $hotPath = public_path('hot');
    $manifestPath = public_path('build/manifest.json');
@endphp

@if (file_exists($hotPath))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@elseif (file_exists($manifestPath))
    @php
        $manifest = json_decode(file_get_contents($manifestPath), true);
        $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
        $jsFile = $manifest['resources/js/app.js']['file'] ?? null;
    @endphp
    @if ($cssFile)
        <link rel="stylesheet" href="{{ asset('build/' . $cssFile) }}">
    @endif
    @if ($jsFile)
        <script type="module" src="{{ asset('build/' . $jsFile) }}"></script>
    @endif
@else
    <script src="https://cdn.tailwindcss.com"></script>
@endif
