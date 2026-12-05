{{-- The content of a button printed by DeclaredWait::busy() with a labelledBy wait, or by DeclaredWait::countdown()
     (its label from countdownLabel()): the button's own label kept in @ismailnakkar/ui-behaviours'
     <template data-idle-label>, its first child, then the waiting label (the label prop) as text, as a hold with a
     waiting label leaves it, so the button's label comes back when the labelled wait lets go.
     The button's label (the slot) is printed as given: it may hold markup, such as an icon. An empty waiting label is
     none, as an empty data-waiting-label: the button's label prints alone. --}}
@props(['label'])
@if ($label === null || $label === '')
{{ $slot }}@else
<template data-idle-label>{{ $slot }}</template>{{ $label }}@endif