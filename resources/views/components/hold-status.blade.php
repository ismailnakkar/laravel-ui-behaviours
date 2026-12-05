{{-- With no attributes it prints none, not even the space before them, so the bare element matches the frozen
     markup. --}}
<p role="status" data-hold-status{{ $attributes->isNotEmpty() ? ' ' : '' }}{{ $attributes }}></p>