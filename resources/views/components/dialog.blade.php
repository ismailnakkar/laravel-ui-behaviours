{{-- UiBehaviours\View\Components\Dialog's: its defaults, which the caller's attributes replace (a class added). --}}
<dialog {{ $attributes->merge($defaults) }}>{{ $slot }}</dialog>