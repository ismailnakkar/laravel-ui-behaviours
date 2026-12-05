{{-- The protocol needs <template data-idle-label> to be the button's first child, so nothing prints before it, not
     even whitespace. --}}
@props(['label'])
@if ($label === null || $label === '')
{{ $slot }}@else
<template data-idle-label>{{ $slot }}</template>{{ $label }}@endif