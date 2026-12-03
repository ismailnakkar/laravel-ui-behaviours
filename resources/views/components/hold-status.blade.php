{{-- @ismailnakkar/ui-behaviours' status region: a declared wait's words are said here to screen readers, and cleared
     when it lets go. One per layout, printed with the page so it is in place before anything is said. The app hides it
     with its own utility, passed as a class; with no attributes it prints none, not even the space before them. --}}
<p role="status" data-hold-status{{ $attributes->isNotEmpty() ? ' ' : '' }}{{ $attributes }}></p>