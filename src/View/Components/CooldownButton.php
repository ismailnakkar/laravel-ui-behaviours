<?php

declare(strict_types=1);

namespace UiBehaviours\View\Components;

use Carbon\CarbonInterval;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Illuminate\View\Component;
use LengthOfTime\LengthOfTime;
use UiBehaviours\DeclaredWait;

/**
 * A submit button shut for a wait on the visitor, its seconds left counted down on it by the npm package's countdown
 * behaviour, or shut with its own label while a longer cap holds, the page saying why beside it.
 */
final class CooldownButton extends Component
{
    /** The wait the npm package's countdown behaviour claims, and lets go when its seconds run out. */
    private const string COOLDOWN = 'cooldown';

    private const string COUNTDOWN_SECONDS = 'data-countdown-seconds';

    private const string COUNTDOWN_WORDS = 'data-countdown-words';

    /** Where the time left goes in the words, in the browser as on the first paint. */
    private const string TIME = ':time';

    /** @var array<mixed> What the button prints before the caller's own attributes, already escaped. */
    public readonly array $defaults;

    /** The words the first paint shows, or null while the button shows its own label. */
    public readonly ?string $waitingLabel;

    /**
     * @param  int  $seconds  The seconds left of the wait; open at 0 or below.
     * @param  string  $words  The app's countdown words, with `:time` for the time left.
     * @param  bool  $shut  A longer cap holds: shut with no countdown, whatever `$seconds` says.
     */
    public function __construct(int $seconds, string $words, bool $shut = false)
    {
        $counting = ! $shut && $seconds > 0;
        $wait = match (true) {
            $shut     => DeclaredWait::SHUT,
            $counting => self::countdown($seconds, $words),
            default   => [],
        };

        $this->defaults = ['type' => 'submit', ...$wait];
        $this->waitingLabel = $counting ? str_replace(self::TIME, self::timeLeft($seconds), $words) : null;
    }

    public function render(): View
    {
        return $this->factory()->make('ui-behaviours::components.cooldown-button');
    }

    /**
     * A cooldown is a wait on the visitor, so it is labelled but never busy: no ring.
     *
     * @return array<mixed>
     */
    private static function countdown(int $seconds, string $words): array
    {
        return [
            ...DeclaredWait::busy(waits: [self::COOLDOWN])->getAttributes(),
            DeclaredWait::LABELLED  => self::COOLDOWN,
            self::COUNTDOWN_SECONDS => (string)$seconds,
            self::COUNTDOWN_WORDS   => e($words),
        ];
    }

    /** Said as a wait, never shorter than it is, in the app's locale. */
    private static function timeLeft(int $seconds): string
    {
        return LengthOfTime::wait(CarbonInterval::seconds($seconds), App::currentLocale());
    }
}
