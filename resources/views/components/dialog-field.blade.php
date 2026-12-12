{{-- Names the dialog its form sits in, so UiBehaviours\Dialog::reopened() finds it in the old input of a refused submit. --}}
@use('UiBehaviours\Dialog')
@props(['dialog'])
<input type="hidden" name="{{ Dialog::FIELD }}" value="{{ $dialog }}">