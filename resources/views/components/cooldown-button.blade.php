{{-- The protocol needs <template data-idle-label> to be the button's first child, so the label follows the opening tag with
     nothing between. The defaults are escaped already, so the merge leaves them as they are. --}}
<button {{ $attributes->merge($defaults, escape: false) }}><x-ui-behaviours::waiting-label :label="$waitingLabel">{{ $slot }}</x-ui-behaviours::waiting-label></button>