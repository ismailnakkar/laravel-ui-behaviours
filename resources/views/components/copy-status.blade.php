{{-- Hide it with a class, never `hidden`: a hidden element leaves the accessibility tree. --}}
@props(['copied', 'failed'])
<p role="status" data-copied-text="{{ $copied }}" data-copy-failed-text="{{ $failed }}"{{ $attributes->isNotEmpty() ? ' ' : '' }}{{ $attributes }}></p>