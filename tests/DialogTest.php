<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Session\Store;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Request;
use UiBehaviours\Dialog;

final class DialogTest extends ComponentTestCase
{
    public function test_the_ids_carry_their_prefixes(): void
    {
        $this->assertSame('modal-edit-7', Dialog::id('edit-7'));
        $this->assertSame('modal-title-edit-7', Dialog::titleId('edit-7'));
    }

    /** The name a form posts and the old input is read under: an app's tests and old-input readers rely on it. */
    public function test_the_fields_name(): void
    {
        $this->assertSame('_dialog', Dialog::FIELD);
        $this->assertSame(
            '<input type="hidden" name="_dialog" value="edit-7">',
            Blade::render('<x-ui-behaviours::dialog-field dialog="edit-7" />'),
        );
    }

    public function test_the_dialog_name_is_escaped(): void
    {
        $this->assertSame(
            '<input type="hidden" name="_dialog" value="&quot;&gt;x">',
            Blade::render('<x-ui-behaviours::dialog-field :dialog="$id" />', ['id' => '">x']),
        );
        $this->assertStringStartsWith(
            '<dialog id="modal-&quot;&gt;x" aria-labelledby="modal-title-&quot;&gt;x"',
            Blade::render('<x-ui-behaviours::dialog :id="$id"></x-ui-behaviours::dialog>', ['id' => '">x']),
        );
    }

    /** "Yours come last": a class and any other attribute follow the protocol's; a caller's closedby replaces "any". */
    public function test_the_callers_attributes_merge_onto_the_dialog(): void
    {
        $this->assertSame(
            '<dialog id="modal-done" aria-labelledby="modal-title-done" closedby="closerequest" class="member-modal"'
            . ' data-steps="data-steps"></dialog>',
            Blade::render(<<<'BLADE'
                <x-ui-behaviours::dialog id="done" class="member-modal" closedby="closerequest" data-steps></x-ui-behaviours::dialog>
                BLADE),
        );
    }

    /** The layout is the app's: every element and class it writes prints as written, the title and close among them. */
    public function test_the_slot_keeps_the_apps_layout(): void
    {
        $this->assertSame(
            '<dialog id="modal-edit" aria-labelledby="modal-title-edit" closedby="any" class="member-modal">'
            . '<div class="modal-header"><div class="modal-title-row">'
            . '<h2 id="modal-title-edit" class="title">Edit link</h2>'
            . '<button type="button" data-close-modal class="modal-close" aria-label="Close"><svg></svg></button>'
            . '</div><ol class="steps"></ol></div>'
            . '<div class="modal-body"><p>Body</p></div>'
            . '<div class="modal-footer"><button>Save</button></div>'
            . '</dialog>',
            Blade::render(
                '<x-ui-behaviours::dialog id="edit" class="member-modal">'
                . '<div class="modal-header"><div class="modal-title-row">'
                . '<x-ui-behaviours::dialog-title class="title">Edit link</x-ui-behaviours::dialog-title>'
                . '<x-ui-behaviours::dialog-close class="modal-close" aria-label="Close"><svg></svg></x-ui-behaviours::dialog-close>'
                . '</div><ol class="steps"></ol></div>'
                . '<div class="modal-body"><p>Body</p></div>'
                . '<div class="modal-footer"><button>Save</button></div>'
                . '</x-ui-behaviours::dialog>',
            ),
        );
    }

    /**
     * An app's modal component over the dialog, passing its attributes on: the title takes the dialog's title id, not
     * the wrapper's own `id`, and a refused form opens it again.
     */
    public function test_an_apps_wrapper_over_the_dialog(): void
    {
        Blade::anonymousComponentPath(__DIR__ . '/Fixtures/views');
        $this->flashOldInput([Dialog::FIELD => 'pay']);

        $this->assertSame(
            '<dialog id="modal-pay" aria-labelledby="modal-title-pay" closedby="any" data-open-on-load="data-open-on-load"'
            . ' class="app-modal wide" data-kind="checkout"><header><h2 id="modal-title-pay">Pay</h2></header>'
            . '<form><input type="hidden" name="_dialog" value="pay"></form></dialog>',
            Blade::render(<<<'BLADE'
                <x-app-modal id="pay" :title="$title" class="wide" data-kind="checkout"><form><x-ui-behaviours::dialog-field dialog="pay" /></form></x-app-modal>
                BLADE, ['title' => 'Pay']),
        );
    }

    /** A wrapper hands `open-on-load` on as the prop, never as a plain attribute in the forwarded bag. */
    public function test_an_apps_wrapper_opens_on_load_when_asked(): void
    {
        Blade::anonymousComponentPath(__DIR__ . '/Fixtures/views');

        $this->assertSame(
            '<dialog id="modal-pay" aria-labelledby="modal-title-pay" closedby="any" data-open-on-load="data-open-on-load"'
            . ' class="app-modal"><header><h2 id="modal-title-pay">Pay</h2></header></dialog>',
            Blade::render('<x-app-modal id="pay" title="Pay" open-on-load></x-app-modal>'),
        );
    }

    public function test_a_close_button_named_by_its_text(): void
    {
        $this->assertSame(
            '<button type="button" data-close-modal><span class="sr-only">Close</span></button>',
            Blade::render('<x-ui-behaviours::dialog-close><span class="sr-only">Close</span></x-ui-behaviours::dialog-close>'),
        );
    }

    public function test_it_opens_on_load_when_asked(): void
    {
        $this->assertSame(
            '<dialog id="modal-codes" aria-labelledby="modal-title-codes" closedby="any" data-open-on-load="data-open-on-load">'
            . '</dialog>',
            Blade::render('<x-ui-behaviours::dialog id="codes" open-on-load></x-ui-behaviours::dialog>'),
        );
    }

    public function test_it_opens_again_when_its_form_was_refused(): void
    {
        $this->flashOldInput([Dialog::FIELD => 'edit-7', 'title' => 'typed']);

        $this->assertTrue(Dialog::reopened('edit-7'));
        $this->assertSame(
            '<dialog id="modal-edit-7" aria-labelledby="modal-title-edit-7" closedby="any"'
            . ' data-open-on-load="data-open-on-load"></dialog>',
            Blade::render('<x-ui-behaviours::dialog id="edit-7"></x-ui-behaviours::dialog>'),
        );
    }

    /** Another dialog's refusal opens only that one, even where one name begins the other. */
    public function test_another_dialogs_refusal_leaves_it_shut(): void
    {
        $this->flashOldInput([Dialog::FIELD => 'edit-70']);

        $this->assertFalse(Dialog::reopened('edit-7'));
        $this->assertSame(
            '<dialog id="modal-edit-7" aria-labelledby="modal-title-edit-7" closedby="any"></dialog>',
            Blade::render('<x-ui-behaviours::dialog id="edit-7"></x-ui-behaviours::dialog>'),
        );
    }

    public function test_no_old_input_leaves_it_shut(): void
    {
        $this->assertFalse(Dialog::reopened('edit-7'));

        $this->flashOldInput(['title' => 'typed']);

        $this->assertFalse(Dialog::reopened('edit-7'));
    }

    /** A crafted post (`_dialog[]=edit-7`) comes back as an array: never a match, never an error. */
    public function test_an_array_under_the_field_is_no_dialog(): void
    {
        $this->flashOldInput([Dialog::FIELD => ['edit-7']]);

        $this->assertFalse(Dialog::reopened('edit-7'));
        $this->assertSame(
            '<dialog id="modal-edit-7" aria-labelledby="modal-title-edit-7" closedby="any"></dialog>',
            Blade::render('<x-ui-behaviours::dialog id="edit-7"></x-ui-behaviours::dialog>'),
        );
    }

    /** Compared as strings, exactly: a numeric name never matches loosely. */
    public function test_the_name_is_compared_exactly(): void
    {
        $this->flashOldInput([Dialog::FIELD => '07']);

        $this->assertFalse(Dialog::reopened('7'));
    }

    /** @param  array<string, mixed>  $input */
    private function flashOldInput(array $input): void
    {
        $session = app(Store::class);
        $session->put('_old_input', $input);
        Request::setLaravelSession($session);
    }
}
