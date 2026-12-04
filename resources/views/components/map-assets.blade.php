@if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite('resources/js/map.js')
@else
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endif
<script src="{{ asset('ui/map-layer.js') }}"></script>
