{{-- @ismailnakkar/ui-behaviours' copy region: a copy button's data-copy-status names its id, and the result is said
     here with the words for a copy that worked ($copied) or a refusal ($failed); both are required. The app passes the
     id and hides it with its own utility, as a class, never hidden; with no attributes it prints none, not even the
     space before them. --}}
@props(['copied', 'failed'])
<p role="status" data-copied-text="{{ $copied }}" data-copy-failed-text="{{ $failed }}"{{ $attributes->isNotEmpty() ? ' ' : '' }}{{ $attributes }}></p>