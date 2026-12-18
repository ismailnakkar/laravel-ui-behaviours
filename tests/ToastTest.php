<?php

declare(strict_types=1);

namespace UiBehaviours\Tests;

use Illuminate\Support\Facades\Blade;
use Illuminate\View\ViewException;
use PHPUnit\Framework\Attributes\DataProvider;
use UiBehaviours\Tone;

final class ToastTest extends ComponentTestCase
{
    /** @return iterable<string, array{Tone, string, string}> Each tone, its printed `data-tone` and its live role. */
    public static function tones(): iterable
    {
        yield 'info' => [Tone::info, 'info', 'status'];
        yield 'success' => [Tone::success, 'success', 'status'];
        yield 'warning' => [Tone::warning, 'warning', 'status'];
        yield 'danger' => [Tone::danger, 'danger', 'alert'];
    }

    #[DataProvider('tones')]
    public function test_its_message_is_said_in_the_tones_live_role(Tone $tone, string $printed, string $role): void
    {
        $this->assertSame(
            '<div data-toast data-tone="' . $printed . '"><p role="' . $role . '">Done.</p>'
            . '<button type="button" data-dismiss aria-label="Close">×</button></div>',
            Blade::render(
                '<x-ui-behaviours::toast :tone="$tone" message="Done." close-label="Close"><x-slot:close>×</x-slot:close></x-ui-behaviours::toast>',
                ['tone' => $tone],
            ),
        );
    }

    public function test_the_message_and_the_close_label_are_escaped(): void
    {
        $this->assertSame(
            '<div data-toast data-tone="success"><p role="status">&lt;b&gt;Saved&lt;/b&gt; &amp; sent</p>'
            . '<button type="button" data-dismiss aria-label="&quot;&gt;x">×</button></div>',
            Blade::render(
                '<x-ui-behaviours::toast :tone="$tone" :message="$message" :close-label="$label"><x-slot:close>×</x-slot:close></x-ui-behaviours::toast>',
                ['tone' => Tone::success, 'message' => '<b>Saved</b> & sent', 'label' => '">x'],
            ),
        );
    }

    /** "Yours come last": a class or an id of the app's follows the protocol's. */
    public function test_the_callers_attributes_follow(): void
    {
        $this->assertSame(
            '<div data-toast data-tone="info" id="link-copied" class="toast" hidden="hidden"><p role="status">Copied.</p>'
            . '<button type="button" data-dismiss aria-label="Close">×</button></div>',
            Blade::render(
                '<x-ui-behaviours::toast :tone="$tone" message="Copied." close-label="Close" id="link-copied" class="toast" hidden><x-slot:close>×</x-slot:close></x-ui-behaviours::toast>',
                ['tone' => Tone::info],
            ),
        );
    }

    /** The app's partial loops its own flash keys: the package reads no session of its own. */
    public function test_a_region_of_flashed_lines(): void
    {
        $this->assertSame(
            '<div data-toasts class="toasts">'
            . '<div data-toast data-tone="danger"><p role="alert">Could not send.</p><button type="button" data-dismiss aria-label="Close">×</button></div>'
            . '<div data-toast data-tone="success"><p role="status">Saved.</p><button type="button" data-dismiss aria-label="Close">×</button></div>'
            . '</div>',
            Blade::render(
                '<x-ui-behaviours::toasts class="toasts">@foreach ($lines as [$tone, $line])'
                . '<x-ui-behaviours::toast :tone="$tone" :message="$line" close-label="Close"><x-slot:close>×</x-slot:close></x-ui-behaviours::toast>'
                . '@endforeach</x-ui-behaviours::toasts>',
                ['lines' => [[Tone::danger, 'Could not send.'], [Tone::success, 'Saved.']]],
            ),
        );
    }

    /** An app's toast over the package's, as the README writes it: its tone, line and icon handed on, the slots kept. */
    public function test_an_apps_wrapper_over_the_toast(): void
    {
        Blade::anonymousComponentPath(__DIR__ . '/Fixtures/views');

        $this->assertSame(
            '<div data-toast data-tone="success" hidden="hidden"><span data-toast-icon aria-hidden="true"><i class="badge-check"></i></span>'
            . '<p role="status">Saved.</p><button type="button" data-dismiss aria-label="Close"><i class="cross"></i></button></div>',
            Blade::render(
                '<x-app-toast :tone="$tone" icon="badge-check" message="Saved." hidden />',
                ['tone' => Tone::success],
            ),
        );
    }

    /** A template prints the tone's toast as the toast prints it, its message empty: the tone's live role and all. */
    #[DataProvider('tones')]
    public function test_a_template_holds_the_tones_toast_with_an_empty_message(Tone $tone, string $printed, string $role): void
    {
        $this->assertSame(
            '<template data-toast-template="' . $printed . '"><div data-toast data-tone="' . $printed . '">'
            . '<p role="' . $role . '"></p><button type="button" data-dismiss aria-label="Close">×</button></div></template>',
            Blade::render(
                '<x-ui-behaviours::toast-template :tone="$tone" close-label="Close"><x-slot:close>×</x-slot:close></x-ui-behaviours::toast-template>',
                ['tone' => $tone],
            ),
        );
    }

    /** "Yours come last": the caller's attributes go on the toast each clone becomes; the close label is escaped. */
    public function test_a_templates_attributes_go_on_its_toast(): void
    {
        $this->assertSame(
            '<template data-toast-template="info"><div data-toast data-tone="info" class="toast"><p role="status"></p>'
            . '<button type="button" data-dismiss aria-label="&quot;&gt;x">×</button></div></template>',
            Blade::render(
                '<x-ui-behaviours::toast-template :tone="$tone" :close-label="$label" class="toast"><x-slot:close>×</x-slot:close></x-ui-behaviours::toast-template>',
                ['tone' => Tone::info, 'label' => '">x'],
            ),
        );
    }

    /** The region prints a template per tone the app's scripts use, beside the flashed toasts. */
    public function test_a_region_with_templates(): void
    {
        $this->assertSame(
            '<div data-toasts>'
            . '<template data-toast-template="success"><div data-toast data-tone="success"><p role="status"></p><button type="button" data-dismiss aria-label="Close">×</button></div></template>'
            . '<template data-toast-template="danger"><div data-toast data-tone="danger"><p role="alert"></p><button type="button" data-dismiss aria-label="Close">×</button></div></template>'
            . '</div>',
            Blade::render(
                '<x-ui-behaviours::toasts>@foreach ([$success, $danger] as $tone)'
                . '<x-ui-behaviours::toast-template :tone="$tone" close-label="Close"><x-slot:close>×</x-slot:close></x-ui-behaviours::toast-template>'
                . '@endforeach</x-ui-behaviours::toasts>',
                ['success' => Tone::success, 'danger' => Tone::danger],
            ),
        );
    }

    public function test_a_templates_close_buttons_content_is_required(): void
    {
        $this->expectException(ViewException::class);

        Blade::render(
            '<x-ui-behaviours::toast-template :tone="$tone" close-label="Close"></x-ui-behaviours::toast-template>',
            ['tone' => Tone::success],
        );
    }

    public function test_the_close_buttons_content_is_required(): void
    {
        $this->expectException(ViewException::class);

        Blade::render(
            '<x-ui-behaviours::toast :tone="$tone" message="Saved." close-label="Close"></x-ui-behaviours::toast>',
            ['tone' => Tone::success],
        );
    }

    public function test_the_close_label_is_required(): void
    {
        $this->expectException(ViewException::class);

        Blade::render(
            '<x-ui-behaviours::toast :tone="$tone" message="Saved."><x-slot:close>×</x-slot:close></x-ui-behaviours::toast>',
            ['tone' => Tone::success],
        );
    }

    /** A tone is a case: a string of one is refused, never printed as it came. */
    public function test_the_tone_is_a_case(): void
    {
        $this->expectException(ViewException::class);

        Blade::render(
            '<x-ui-behaviours::toast tone="success" message="Saved." close-label="Close"><x-slot:close>×</x-slot:close></x-ui-behaviours::toast>',
        );
    }
}
