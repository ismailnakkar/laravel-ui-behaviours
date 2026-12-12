{{-- An app's own modal over the package's dialog, as an app wraps it to keep its classes in one place. --}}
@props(['id', 'title', 'openOnLoad' => false])
<x-ui-behaviours::dialog :id="$id" :open-on-load="$openOnLoad" {{ $attributes->merge(['class' => 'app-modal']) }}><header><x-ui-behaviours::dialog-title>{{ $title }}</x-ui-behaviours::dialog-title></header>{{ $slot }}</x-ui-behaviours::dialog>