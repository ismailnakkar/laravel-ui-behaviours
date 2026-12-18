{{-- An app's own toast over the package's, as an app wraps it to write its close words and icons in one place. --}}
@props(['tone', 'message', 'icon'])
<x-ui-behaviours::toast :$tone :$message close-label="Close" {{ $attributes }}><x-slot:icon><i class="{{ $icon }}"></i></x-slot:icon><x-slot:close><i class="cross"></i></x-slot:close></x-ui-behaviours::toast>