# laravel-ui-behaviours

The Blade side of [`@ismailnakkar/ui-behaviours`](https://github.com/ismailnakkar/ui-behaviours): the server markup
that package's scripts read, in seven pieces.

- [A button that waits for scripts](#a-button-that-waits-for-scripts): `DeclaredWait` prints a button shut, naming
  the scripts it waits for before its first press, the
  [declared wait](https://github.com/ismailnakkar/ui-behaviours#waiting-for-a-script), and
  `<x-ui-behaviours::waiting-label>` the content of one [busy from the first paint](#busy-from-the-first-paint);
  `<x-ui-behaviours::cooldown-button>` prints one [counting down a wait](#counting-down-a-wait).
- [The status region](#the-status-region): `<x-ui-behaviours::hold-status />` prints the layout's region where a
  wait's words are said to screen readers.
- [The copy region](#the-copy-region): `<x-ui-behaviours::copy-status />` prints the region where a copy button's
  result is said, with the app's words for both results.
- [An element shown for a choice](#an-element-shown-for-a-choice): `ShowIf` prints an element shown while a radio,
  a checkbox or a select holds a value, shown or `hidden` for the value chosen now.
- [A dialog](#a-dialog): `<x-ui-behaviours::dialog>` prints a native `<dialog>` an opener names, with its title and
  close button, around the app's own layout, and [opens it again](#opened-again-after-a-refused-form) when a form in it
  was refused.
- [Toasts](#toasts): `<x-ui-behaviours::toasts>` prints the layout's region, `<x-ui-behaviours::toast>` each result
  in it (Saved, Couldn't send), said by the script and hidden after 6 seconds for a success or an info, and
  `<x-ui-behaviours::toast-template>` the toast a script clones for its own words.
- [A notice](#a-notice): `<x-ui-behaviours::notice>` prints a lasting state or requirement beside what it concerns, its
  fix as an action.

## Install

Needs PHP 8.4+ and Laravel 13.10+.

```bash
composer require ismailnakkar/laravel-ui-behaviours
```

The service provider is discovered on its own; there is no config. The browser half is the npm package
`@ismailnakkar/ui-behaviours` (`^1.0.0`; `^2.0.0` for a button [busy from the first
paint](#busy-from-the-first-paint), `^4.0.0` for one [counting down a wait](#counting-down-a-wait), `^5.6.0` for
[toasts](#toasts) and [notices](#a-notice)), which the page boots and whose `claim()`, `hold()` and `release()` the
waiting scripts call:

```bash
npm i @ismailnakkar/ui-behaviours
```

## The markup is frozen

Every piece prints markup equivalent to the npm package's README examples (the same attributes and values; yours come
last), and a conformance test pins each printed string literally. Like the npm package's [hold
protocol](https://github.com/ismailnakkar/ui-behaviours#the-hold-protocol), the markup is frozen from 1.0: a minor only
adds (a new piece, a new optional argument), and any other change to what a piece prints is a major. Another package may
require this one at every major in which the pieces it uses print alike, joined with `||` (`^1.1.0 || ^2.0.0 ||
^3.0.0 || ^4.0.0` for `DeclaredWait::busy()`).

## A button that waits for scripts

```blade
@use('UiBehaviours\DeclaredWait')

<button type="submit" {{ DeclaredWait::busy(waits: ['ladder', 'captcha']) }}>{{ __('Get link') }}</button>
```

prints

```html
<button type="submit" disabled="disabled" autocomplete="off" data-wait-for="ladder captcha">Get link</button>
```

- `disabled` shuts the button before any script runs, and `autocomplete="off"` keeps Firefox from bringing that
  `disabled` back on a reload or a Back without the cache, after the waits let it go.
- `data-wait-for` lists the waits, each once and in the order given. Each waiter claims its name in the browser and
  lets go when done; a name nobody claims lets go 5 seconds after the page boots, so a blocked script never traps the
  visitor.
- With no waits it prints nothing, so a list built from conditions (`waits: array_values(array_filter([...]))`) leaves
  an open button open.
- Names are escaped. A name is one word: a space would make it two waits.

The result is a `ComponentAttributeBag`: print it beside a component's `{{ $attributes }}`, or add attributes of
your own with `->merge([...])`.

Never set `disabled` on these buttons from a script of your own: hold them by your own reason, so the button opens only
once every waiter let go.

### Busy from the first paint

Waits that work by themselves before the press (a captcha loading, the ads) show the
[busy spinner](https://github.com/ismailnakkar/ui-behaviours#busy-spinner)'s ring from the first paint, so the button
never shows its ready label while they work. `DeclaredWait::busy()` prints them in `data-busy-by` too, and one of them,
`labelledBy`, in `data-label-by`: its button shows the page's waiting words beside the ring, and
`<x-ui-behaviours::waiting-label>` prints its content, the button's own label kept in a `<template data-idle-label>`,
then the words, as a hold with words leaves it:

```blade
<button type="submit"
        {{ DeclaredWait::busy(waits: ['ladder'], labelledBy: 'captcha') }}><x-ui-behaviours::waiting-label
        :label="__('Loading')">{{ __('Sign in') }}</x-ui-behaviours::waiting-label></button>
```

prints

```html
<button type="submit"
        disabled="disabled" autocomplete="off" data-wait-for="ladder captcha" data-busy-by="captcha" data-label-by="captcha"><template data-idle-label>Sign in</template>Loading</button>
```

- `busy()` takes the button's other waits (`waits`), the ones working by themselves (`busy`) and at most one labelled
  one (`labelledBy`), each a list of names but the last. Every busy or labelled name is a declared wait too, listed
  after `waits` unless named there already; the labelled one is busy too, so the words never show without the ring.
  With nothing busy it prints a plain declared wait, as [above](#a-button-that-waits-for-scripts).
- Without `labelledBy` the button keeps its own content beside the ring: for a button that shows its own state labels
  (a ladder's release button), which a page script switches.
- Each busy waiter holds the button with `hold(button, name, {busy: true})` while it works (`waitingLabel: true` too
  for the labelled one), plain (`hold(button, name)`, its own label back) while it waits on the visitor or cannot
  work, and lets go when done; so does the 5-second let-go of a name nobody claims.
- Pass as `label` the words the page's `data-waiting-label` holds (on `<html>`, or the button's form), so the waiter's
  hold, which shows the page's words, keeps them as printed. Empty words are none: the label prints alone.
- Print the component as the button's whole content, right after its opening tag, as above: the protocol keeps the
  template the button's first child, so nothing goes before it, not even a line break, and no wrapper of your own (a
  `<span>`) goes around it. The label may hold markup (an icon); the words are text.
- The button is laid out with the words, so its width while they show is theirs, not its label's: give it a width of
  its own (a full-width form button) where the change would move the layout.
- The ring shows at once with `@ismailnakkar/ui-behaviours` 2.0's `spinner.css`; 1.x's waits a second, so pair this
  with `^2.0.0`.

### Counting down a wait

A button shut for a wait the server knows (a resend's cooldown, a password lockout) shows the time left, from the first
paint, and opens at zero. `<x-ui-behaviours::cooldown-button>` prints it, a submit button by default, waiting for
`cooldown`, which the npm package's countdown behaviour claims, with the seconds left and the app's words:

```blade
<x-ui-behaviours::cooldown-button form="resend" class="link-button" :seconds="$resendIn"
    :shut="$resendLimit !== null"
    :words="__('Send again in :time')">{{ __('Send a new code') }}</x-ui-behaviours::cooldown-button>
```

prints, with 42 seconds left,

```html
<button type="submit" disabled="disabled" autocomplete="off" data-wait-for="cooldown" data-label-by="cooldown" data-countdown-seconds="42" data-countdown-words="Send again in :time" class="link-button" form="resend"><template data-idle-label>Send a new code</template>Send again in 42 seconds</button>
```

with no seconds left,

```html
<button type="submit" class="link-button" form="resend">Send a new code</button>
```

and, while `shut`,

```html
<button type="submit" disabled="disabled" autocomplete="off" class="link-button" form="resend">Send a new code</button>
```

- `seconds` is the seconds left: with none (`0` or less) the button is open, with its own label. `words` are the app's
  words with `:time` left in them, so `__()` gets no replacement here. Both are required; the component has no words of
  its own. Words and time are escaped.
- `:time` is the time left written out. The first paint says it as
  [laravel-length-of-time](https://github.com/ismailnakkar/laravel-length-of-time) says a wait, in Carbon's words in
  the app's locale: its two largest units, rounded up, so never shorter than it is (`2 minutes and 5 seconds`; 3,725
  seconds are `1 hour and 3 minutes`). Each second after, the behaviour writes it by the same rule in the browser's
  words, from `@ismailnakkar/ui-behaviours` 5.0 (4.x writes every unit but those at zero, with commas in English).
- The words' `:time` is filled each second only by `@ismailnakkar/ui-behaviours` 4.0's countdown, so pair this with
  `^4.0.0`, or `^5.0.0` so each second reads like the first paint.
- A cooldown is a wait on the visitor, so the button is plain: shut, with the words and no ring.
- `shut` (false by default) is for a longer limit: the button is shut with its own label and nothing counts down,
  whatever `seconds` says. Say why beside it yourself (a sentence under the button): its place and look are the page's.
- The countdown is only what the visitor sees: the server refuses a press before the wait is over all the same. Count
  down a wait the visitor sits out (a resend's cooldown, a password lockout); a resend held back by a cap is better
  `shut` with its own sentence under the button.
- The slot is the button's label, and may hold markup (an icon).
- Every other attribute (`form`, a class, an `id`, `aria-*`) is printed after the protocol's, through Blade's
  `merge()`, which prints a class before the others; `type` replaces `submit`. The component has no look of its own:
  pass your classes.

## The status region

Print one in every layout's `<body>`, with the page, so it is in place before anything is said:

```blade
<body>
<x-ui-behaviours::hold-status />
```

prints

```html
<p role="status" data-hold-status></p>
```

A declared wait with words says them there and clears them when it lets go; a press's own wait (a form's send) never
writes there ([Holding a button](https://github.com/ismailnakkar/ui-behaviours#holding-a-button)).

The region is read, never seen: import ui-behaviours'
[`status.css`](https://github.com/ismailnakkar/ui-behaviours#status-region) (3.1.0 or later), which hides
`[data-hold-status]` from sight and keeps it for screen readers, and print it bare. This package ships no CSS. Any
attribute you pass is printed after `role="status" data-hold-status`; with none, the element prints bare.

## The copy region

A copy button's [`data-copy-status`](https://github.com/ismailnakkar/ui-behaviours#data-copy-statusid) names a region
by its id, where the result is said, as the button's own marks are not read out:

```blade
<button type="button" data-copy="short-url" data-copy-status="short-url-status">…</button>
<x-ui-behaviours::copy-status id="short-url-status" class="sr-only"
    :copied="__('Link copied')" :failed="__('Copy blocked: copy the selected link by hand')" />
```

prints

```html
<p role="status" data-copied-text="Link copied" data-copy-failed-text="Copy blocked: copy the selected link by hand" id="short-url-status" class="sr-only"></p>
```

- `copied` and `failed` are required: the words for a copy that worked and for a refusal. They are the app's, and
  escaped.
- Any other attribute you pass (the `id` the buttons name, a class, a `data-*` of your own) is printed after the
  words; with none, the element prints bare.
- Hide it with your own utility class, never `hidden`: a hidden element is out of the accessibility tree. Buttons may
  share one region.

## An element shown for a choice

In a form, an element of [`data-show-if`][show-if] shows while the radio, checkbox or select named `field` holds
`value`. The server prints the elements of the value chosen now shown and the others `hidden`; the script changes them
on a change.

```blade
@use('UiBehaviours\ShowIf')

@foreach ($methods as $method)
    <p class="field-hint" {{ ShowIf::attributes('method', $method, $chosen === $method) }}>{{ $hints[$method->value] }}</p>
@endforeach
```

prints, for the method not chosen,

```html
<p class="field-hint" data-show-if="method=usdt_polygon" hidden="hidden">Your USDT address on the Polygon network.</p>
```

- `$value` is a backed enum's case or a string; a case stands for its value.
- `$shown` is whether the element is shown now: `hidden` is printed when it is not. On a refused submit's page, decide
  it from the values sent back.
- The field and value are escaped. A field's name never holds `=`: the script splits the condition at the first one.

The result is a `ComponentAttributeBag`, like `DeclaredWait`'s.

[show-if]: https://github.com/ismailnakkar/ui-behaviours#data-show-ifnamevalue-and-data-clear-onname

## A dialog

A native `<dialog>` that ui-behaviours opens with [`data-show-modal`][show-modal], closes with a
[`data-close-modal`][close-modal] button or a backdrop click ([`closedby="any"`][closedby]) and opens on load with
[`data-open-on-load`][open-on-load]. The package prints the parts the scripts and screen readers read; the layout
between them, and every class, is the app's:

- `<x-ui-behaviours::dialog id="…">` prints the dialog, its id `Dialog::id($id)` (`modal-{id}`), labelled by its title
  (`aria-labelledby`), closed by a backdrop click. Any attribute you pass is printed after these and replaces one of
  them (`closedby="closerequest"` for a dialog only its buttons close); a class is added. `open-on-load` opens it when
  the behaviours install (a one-time result).
- `<x-ui-behaviours::dialog-title>` prints its title, an `<h2>` with the id the dialog names (`modal-title-{id}`),
  wherever it sits in the dialog. Its attributes follow the id.
- `<x-ui-behaviours::dialog-close>` prints a close button, `type="button" data-close-modal`, then your attributes. Its
  name is yours: an `aria-label`, or text in the slot (a visually hidden `<span>`). The slot is its content (an icon).
- An opener names the dialog by `Dialog::id()`: `data-show-modal="{{ Dialog::id('shorten') }}"`.

Wrap these once in a component of the app's own, so its classes are written in one place. With plain CSS:

```blade
{{-- resources/views/components/modal.blade.php --}}
@props(['id', 'title', 'openOnLoad' => false])

<x-ui-behaviours::dialog :id="$id" :open-on-load="$openOnLoad" {{ $attributes->merge(['class' => 'modal']) }}>
    <div class="modal-header">
        <div class="modal-title-row">
            <x-ui-behaviours::dialog-title class="modal-title">{{ $title }}</x-ui-behaviours::dialog-title>
            <x-ui-behaviours::dialog-close class="modal-close" :aria-label="__('Close')"><x-icons.cross /></x-ui-behaviours::dialog-close>
        </div>
        {{ $header ?? '' }}
    </div>
    <div class="modal-body">{{ $slot }}</div>
    @isset($footer)
        <div class="modal-footer">{{ $footer }}</div>
    @endisset
</x-ui-behaviours::dialog>
```

```blade
@use('UiBehaviours\Dialog')

<button type="button" data-show-modal="{{ Dialog::id('shorten') }}">{{ __('Shorten a link') }}</button>

<x-modal id="shorten" :title="__('Shorten a link')">…</x-modal>
```

prints

```html
<button type="button" data-show-modal="modal-shorten">Shorten a link</button>

<dialog id="modal-shorten" aria-labelledby="modal-title-shorten" closedby="any" class="modal">
    <div class="modal-header">
        <div class="modal-title-row">
            <h2 id="modal-title-shorten" class="modal-title">Shorten a link</h2>
            <button type="button" data-close-modal class="modal-close" aria-label="Close"><svg …></svg></button>
        </div>
    </div>
    <div class="modal-body">…</div>
</dialog>
```

With Tailwind, the same parts take the utilities, written out in full so the scanner finds them:

```blade
@props(['id', 'title', 'openOnLoad' => false])

<x-ui-behaviours::dialog :id="$id" :open-on-load="$openOnLoad" {{ $attributes->merge(['class' => 'm-auto w-[calc(100%-2rem)] max-w-lg rounded-md border-0 p-0 backdrop:bg-black/45']) }}>
    <div class="flex items-center gap-3 border-b py-2 ps-5 pe-2">
        <x-ui-behaviours::dialog-title class="me-auto text-base font-semibold">{{ $title }}</x-ui-behaviours::dialog-title>
        <x-ui-behaviours::dialog-close class="inline-flex size-9 items-center justify-center rounded-md hover:bg-black/5">
            <x-icon name="x" class="size-5" />
            <span class="sr-only">{{ __('Close') }}</span>
        </x-ui-behaviours::dialog-close>
    </div>
    <div class="p-5">{{ $slot }}</div>
</x-ui-behaviours::dialog>
```

- A wrapper declares `openOnLoad` in its `@props` and hands it on, as above: Blade matches a prop only on the
  `<x-ui-behaviours::dialog>` tag itself, so an `open-on-load` left in the forwarded `$attributes` would print as a
  plain `open-on-load` attribute and open nothing.
- A closed `<dialog>` is `display: none`: give the dialog no display of its own (a `flex` class), or put it under
  `[open]` (`open:flex`).
- The close button needs the script, as the opener does. A page without script opens no dialog, so none needs closing.

### Opened again after a refused form

A form in a dialog that the server refuses comes back on the page it was sent from, where the dialog is shut. Print
`<x-ui-behaviours::dialog-field>` in each of its forms, naming the dialog:

```blade
<x-modal :id="$id" :title="__('Edit link')">
    <form method="POST" action="{{ route('links.update', $link) }}">
        @csrf
        <x-ui-behaviours::dialog-field :dialog="$id" />
        …
    </form>
</x-modal>
```

prints, in the form,

```html
<input type="hidden" name="_dialog" value="edit-7">
```

The refusal flashes it back with the old input, and the dialog it names opens on load by itself. A page with one
dialog per row (an Edit dialog for each) asks the same question, `Dialog::reopened($id)`, to show the old input and the
errors only in the dialog whose form was refused, and every other row its own values:

```php
use UiBehaviours\Dialog;

// Only this row's dialog shows the old input and the errors.
$this->reshown = Dialog::reopened($this->id);
```

- The field's name is `Dialog::FIELD` (`_dialog`). It is in the request, like `_token`: a validated request leaves
  it out, an `all()` takes it in.
- `reopened()` is true only for the exact name in the old input: another dialog's, none, or an array posted under the
  name is false.
- A form outside the dialog that a button in it names (`form="…"`) prints the field too, inside that form.
- A refusal that comes back without the old input (a JSON answer, a redirect without `withInput()`) opens nothing:
  open it with `open-on-load` from what the page knows.

[show-modal]: https://github.com/ismailnakkar/ui-behaviours#data-show-modalid
[close-modal]: https://github.com/ismailnakkar/ui-behaviours#data-close-modal
[closedby]: https://github.com/ismailnakkar/ui-behaviours#closedbyany
[open-on-load]: https://github.com/ismailnakkar/ui-behaviours#data-open-on-load

## Toasts

The result of an action shows as a [toast](https://github.com/ismailnakkar/ui-behaviours#toasts) at the top inline end
of the window, under the header. Print the region once in the layout, right after the header, and in it a toast for
each line the request flashed:

```blade
@use('App\Enums\FlashKey')
@use('UiBehaviours\Tone')

<x-ui-behaviours::toasts>
    @foreach (FlashKey::cases() as $key)
        @session($key->value)
            <x-ui.toast :tone="$key->tone()" :icon="$key->icon()" :message="$value" />
        @endsession
    @endforeach
    <x-ui.toast-template :tone="Tone::success" icon="icons.check" />
    <x-ui.toast-template :tone="Tone::danger" icon="icons.alert" />
</x-ui-behaviours::toasts>
```

```blade
{{-- resources/views/components/ui/toast.blade.php: the app's close words and icons, written in one place --}}
@props(['tone', 'message', 'icon'])

<x-ui-behaviours::toast :$tone :$message :close-label="__('Close')" {{ $attributes }}>
    <x-slot:icon><x-dynamic-component :component="$icon" /></x-slot:icon>
    <x-slot:close><x-icons.cross /></x-slot:close>
</x-ui-behaviours::toast>
```

```blade
{{-- resources/views/components/ui/toast-template.blade.php: the same icons, for the toasts a script shows --}}
@props(['tone', 'icon'])

<x-ui-behaviours::toast-template :$tone :close-label="__('Close')" {{ $attributes }}>
    <x-slot:icon><x-dynamic-component :component="$icon" /></x-slot:icon>
    <x-slot:close><x-icons.cross /></x-slot:close>
</x-ui-behaviours::toast-template>
```

prints, for a flashed success, the loop's own whitespace and the templates aside,

```html
<div data-toasts><div data-toast data-tone="success"><span data-toast-icon aria-hidden="true"><svg …></svg></span><p role="status">Link saved.</p><button type="button" data-dismiss aria-label="Close"><svg …></svg></button></div></div>
```

and for a danger, with no icon slot,

```html
<div data-toast data-tone="danger"><p role="alert">Could not send.</p><button type="button" data-dismiss aria-label="Close"><svg …></svg></button></div>
```

and for a template,

```html
<template data-toast-template="success"><div data-toast data-tone="success"><span data-toast-icon aria-hidden="true"><svg …></svg></span><p role="status"></p><button type="button" data-dismiss aria-label="Close"><svg …></svg></button></div></template>
```

- The region reads no session itself: which keys are flashed, and the tone and icon of each, are the app's. Its
  partial loops its own keys (laravel-flash-outcome's `status` and `error` lines among them) and hands each line, its
  tone and its icon to a toast, so a page that words an outcome itself and claims it leaves no toast. The region prints
  with no toast too, for one a script shows.
- `tone` is a `UiBehaviours\Tone` case: `info`, `success`, `warning` or `danger`. It prints as `data-tone`, and decides
  the message's live role (`role="alert"` for a danger, `role="status"` for the others) and, in the browser, whether
  the toast hides by itself (a success or an info, after 6 seconds on screen; a warning or a danger stays until closed).
- `message` is the line, escaped. `close-label` is the close button's name, in the app's words; both are required.
- The `close` slot is the close button's content (the app's cross icon), required; the `icon` slot is the toast's icon,
  printed in a `data-toast-icon` box hidden from screen readers, and left out with the box when not given. The package
  ships no icon: each app's are its own.
- Any other attribute (a class, an `id`, `hidden` for a toast a script shows with `showToast()`) is printed after
  `data-tone`; with none, the toast prints bare.
- `<x-ui-behaviours::toast-template>` takes the toast's `tone`, `close-label` and slots, and prints that toast with an
  empty message in a `<template data-toast-template="tone">`; its other attributes go on the toast. Print one per tone
  the app's scripts show, inside the region: ui-behaviours' `toast(tone, message)` clones it, writes the words as text
  and shows it (an upload's result, a bulk action's count). A script that names a tone with no template throws.
- ui-behaviours' `installUiBehaviours()` says each toast, slides it in and times it, and moves the region into each
  modal dialog while it is open, so its toasts stay reachable over the backdrop, at the window's bottom inline end
  there, clear of the dialog's title and close button; import its
  [`toast.css`](https://github.com/ismailnakkar/ui-behaviours#toasts) and set the app's palette (`--tone-*-color`),
  offsets (`--toast-top`, `--toast-inset`) and look (`--toast-font-size`, `--toast-close-*`, …) as its tokens. This
  package ships no CSS.

## A notice

A lasting state or requirement (verify your email, withdrawals on hold, an address mail cannot reach) is a
[notice](https://github.com/ismailnakkar/ui-behaviours#notices) beside what it concerns, its fix inside it:

```blade
@use('UiBehaviours\Tone')

<x-ui-behaviours::notice :tone="Tone::warning">
    <x-slot:icon><x-icons.warning /></x-slot:icon>
    <h3 data-notice-title>{{ __('Verify your email') }}</h3>
    <p>{{ __('Verify your email address to request a withdrawal.') }}</p>
    <x-slot:action><a href="{{ route('verification.notice') }}">{{ __('Send the link again') }}</a></x-slot:action>
</x-ui-behaviours::notice>
```

prints, its slots' own whitespace aside,

```html
<div data-notice data-tone="warning"><span data-notice-icon aria-hidden="true"><svg …></svg></span><div data-notice-body><div data-notice-copy><h3 data-notice-title>Verify your email</h3><p>Verify your email address to request a withdrawal.</p></div><div data-notice-action><a href="/email/verify">Send the link again</a></div></div></div>
```

and with no icon and nothing to do,

```html
<div data-notice data-tone="info"><div data-notice-body><div data-notice-copy>Payouts go out on Mondays.</div></div></div>
```

- `tone` is a `UiBehaviours\Tone` case, as a toast's. The slot is the copy, the app's markup. A title is its first
  child, marked `data-notice-title`, in the heading level the page needs (or a `<p>`): `notice.css` draws it, whatever
  the app's heading rules say.
- The `icon` slot is the app's icon, in a `data-notice-icon` box hidden from screen readers; the `action` slot the fix
  (a button, a link), in a `data-notice-action` box that wraps under the copy on a phone. Each prints only when given.
- Any other attribute (a class for a tighter look, a `role="status"` for a notice a script reveals) is printed after
  `data-tone`.
- Import ui-behaviours' [`notice.css`](https://github.com/ismailnakkar/ui-behaviours#notices), which shares the toasts'
  `--tone-*-color`, and set its tokens (`--tone-*-background`, `--tone-*-border`, `--notice-shadow` for a card look,
  `--notice-title-*`).

## Development

`composer check` runs Pint (`--test`), PHPStan, then PHPUnit. It needs no database.

## Adopting

Markup printed by hand prints the piece in its place, passing the same attributes and words:

- `<p role="status" data-hold-status …>` becomes `<x-ui-behaviours::hold-status …/>`.
- `<p role="status" data-copied-text="…" data-copy-failed-text="…" …>` becomes
  `<x-ui-behaviours::copy-status :copied="…" :failed="…" …/>`; a `<span>` region becomes this `<p>`, so check its
  parent takes a block.
- `data-show-if="field=value" @if (…) hidden @endif` becomes `{{ ShowIf::attributes('field', $value, $shown) }}`.
- `disabled autocomplete="off" data-wait-for="…"` becomes `{{ DeclaredWait::busy(waits: […]) }}`.
- A button shut for a declared wait that a countdown script of your own claims and words, or `disabled` alone under a
  longer limit, becomes `<x-ui-behaviours::cooldown-button :seconds="…" :words="…" :shut="…">`, its other
  attributes passed as they are; the script goes.
- A `<dialog id="modal-…" aria-labelledby="…" closedby="any">` of your own becomes `<x-ui-behaviours::dialog>`, its
  title `<x-ui-behaviours::dialog-title>` and its close button (`data-close-modal`, or a `<form method="dialog">`
  around one) `<x-ui-behaviours::dialog-close>`, each with its classes as they are; openers name `Dialog::id(…)`. A dialog
  whose id lacked the `modal-` prefix changes its openers with it, and its title's id is `modal-title-{id}`.
- A hidden field of your own naming the dialog or row a refused form came from, read back to print
  `data-open-on-load`, becomes `<x-ui-behaviours::dialog-field>` and `Dialog::reopened()`; the dialog opens by itself.

Toasts and notices replace an app's own, by the rule: the result of an action is a toast, a lasting state or
requirement a notice beside what it concerns, a refused form's errors stay in its error summary and fields.

- A flash partial of your own becomes the [toast region](#toasts) in the layout, a toast per flashed key with the tone
  and icon your partial gave it; your banner's component and styles go, and its offsets, palette and close button
  become ui-behaviours' tokens (`--toast-top`, `--toast-inset`, `--tone-*-color`, `--toast-close-*`). Write no rule
  against the package's parts: your bare `p`, `button` and heading rules no longer reach them.
- A script of your own that moved the toasts into a dialog open on load goes: the region follows modals by itself.
- A script that built its own banner for its words (an upload's result, a bulk action's count) calls `toast()`, from a
  `<x-ui-behaviours::toast-template>` printed in the region for each tone it shows.
- A box of your own that says a lasting state becomes `<x-ui-behaviours::notice>`, its level a `Tone`, its icon in the
  `icon` slot, its title in the copy as a `data-notice-title` heading and its fix in `action`; a tighter look is a class
  of yours that sets the notice's tokens (`--notice-rail-width: 0`). One that says a result becomes a flashed line, so
  a toast.

## Upgrading

### From 4.1

Nothing changes in what 4.1's pieces print, and nothing is required. 4.2 adds [toasts](#toasts)
(`<x-ui-behaviours::toasts>`, `<x-ui-behaviours::toast>` and `<x-ui-behaviours::toast-template>` for a script's
words), [a notice](#a-notice) (`<x-ui-behaviours::notice>`, its title a `data-notice-title` in the copy) and
`UiBehaviours\Tone`, with `@ismailnakkar/ui-behaviours` `^5.6.0`, whose script says and times the toasts, moves their
region into an open modal dialog and builds a toast from a template with `toast()`, and whose `toast.css` and
`notice.css` draw them from tokens alone. Require `"ismailnakkar/laravel-ui-behaviours": "^4.2.0"` to use them.

### From 4.0

4.1 requires Laravel 13.10 or newer; nothing else changes.

### From 3.1

4.0 drops `DeclaredWait::countdown()`, `DeclaredWait::countdownLabel()` and `Dialog::titleId()`, and says the cooldown
button's first paint as laravel-length-of-time says a wait:

- A button printed with `DeclaredWait::countdown()` and `<x-ui-behaviours::waiting-label
  :label="DeclaredWait::countdownLabel(…)">` becomes `<x-ui-behaviours::cooldown-button :seconds="…" :words="…">`,
  its other attributes passed as they are; it prints the same markup ([Counting down a wait](#counting-down-a-wait)).
- `Dialog::titleId($id)` goes: a test that reads the dialog's label names the title's id as it prints,
  `modal-title-{id}`.
- The first paint's `:time` is the time left's two largest units, days at most, rounded up. Under an hour it reads as
  before; 3,725 seconds read `1 hour and 3 minutes`, no longer `1 hour, 2 minutes and 5 seconds`. The app's words need
  no change.
- It requires `ismailnakkar/laravel-length-of-time` (`^1.0`), whose floor is PHP 8.4.

Everything else prints as 3.1 does (the cooldown button's first paint differs only for a wait of an hour or more), so a
package that uses none of the three dropped methods may add `|| ^4.0.0` to its constraint. Require
`"ismailnakkar/laravel-ui-behaviours": "^4.0.0"`.

### From 3.0

Nothing changes in what 3.0's pieces print, and nothing is required. 3.1 adds [the dialog](#a-dialog):
`<x-ui-behaviours::dialog>`, `<x-ui-behaviours::dialog-title>`, `<x-ui-behaviours::dialog-close>`,
`<x-ui-behaviours::dialog-field>` and `UiBehaviours\Dialog`, with any `@ismailnakkar/ui-behaviours` this package pairs
with. It requires `illuminate/http` (`^13.0`, in every Laravel app) to read the old input. Require `"ismailnakkar/laravel-ui-behaviours": "^3.1.0"` to use it.

### From 2.1

3.0 breaks the countdown's words: they take `:time`, the time left written out, which the first paint fills in the
app's locale. `:seconds` is no longer filled, so words with it print it as it is. Swap `:seconds s` for `:time` in the
words, in every language:

```php
__('Send again in :seconds s') // 2.1: Send again in 42 s
__('Send again in :time')      // 3.0: Send again in 42 seconds
```

Pair it with `@ismailnakkar/ui-behaviours` `^4.0.0`, whose countdown fills `:time` each second and `:seconds` no more.
Require `"ismailnakkar/laravel-ui-behaviours": "^3.0.0"`.

### From 2.0

Nothing changes in what 2.0's pieces print, and nothing is required. 2.1 adds `<x-ui-behaviours::cooldown-button>`, the
button of [Counting down a wait](#counting-down-a-wait) printed whole, shut too under a longer limit. Require
`"ismailnakkar/laravel-ui-behaviours": "^2.1.0"` to use it.

### From 1.2

Nothing changes in what the pieces print. 2.0 drops `DeclaredWait::attributes()`: print
`DeclaredWait::busy(waits: [...])` in its place, the same names in a list, which prints the same markup
(`DeclaredWait::attributes('ladder', 'captcha')` becomes `DeclaredWait::busy(waits: ['ladder', 'captcha'])`). Require
`"ismailnakkar/laravel-ui-behaviours": "^2.0.0"`.

### From 1.1

Nothing changes in what 1.1's pieces print. 1.2 adds `DeclaredWait::countdown()` and `DeclaredWait::countdownLabel()`
([Counting down a wait](#counting-down-a-wait)), in place of a countdown script of your own that claims a declared wait
and words its seconds: use them with `@ismailnakkar/ui-behaviours` `^2.1.0`, whose countdown behaviour reads them.
Require `"ismailnakkar/laravel-ui-behaviours": "^1.2.0"` to use them.

### From 1.0

Nothing changes in what 1.0's pieces print. 1.1 adds `DeclaredWait::busy()` and `<x-ui-behaviours::waiting-label>`
([Busy from the first paint](#busy-from-the-first-paint)): a button whose waiters showed the ring, and the waiting
words, only once their scripts ran may print them from the first paint, in place of a `data-busy-by` of your own
printed beside `attributes()`. Use them with `@ismailnakkar/ui-behaviours` `^2.0.0`, whose ring shows at once. Require
`"ismailnakkar/laravel-ui-behaviours": "^1.1.0"` to use them.

## Licence

MIT, see [LICENSE](LICENSE).
