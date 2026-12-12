{{-- The dialog's title, its id the one the enclosing <x-ui-behaviours::dialog>'s aria-labelledby names. --}}
@aware(['titleId'])
<h2 id="{{ $titleId }}"{{ $attributes->isNotEmpty() ? ' ' : '' }}{{ $attributes }}>{{ $slot }}</h2>