<?php

/**
 * Phlix Phantom Mint plugin: a ui-theme provider.
 *
 * @copyright 2026 Joe Huss <detain@interserver.net>
 * @license   MIT
 */

declare(strict_types=1);

namespace Phlix\PhantomMint;

use Phlix\Shared\Plugin\LifecycleInterface;
use Phlix\Theming\ThemeSourceInterface;
use Psr\Container\ContainerInterface;

/**
 * Phantom Mint — a deep-sea mint theme with bioluminescent teal accents.
 *
 * This theme extends the built-in `midnight` base and contributes a single
 * `phantom-mint` theme with a distinctive mint accent ramp, near-black
 * green-tinted surfaces, and aquatic atmosphere effects.
 *
 * ## Theme Design
 *
 * The Phantom Mint theme features:
 * - Vibrant mint accent (#00e5a0) with lighter hover and deeper active states
 * - Near-black surfaces with a green undertone for deep-water depth
 * - Cool mint-tinted text ramp for readable secondary copy
 * - Subtle grain and a dark teal vignette for atmosphere
 * - Ambient mint glow (`--ambient`) echoing bioluminescence
 *
 * Every token value below is a literal the host grammar accepts — no `var()`
 * chains, no CSS constructs. `tests/TokenContrastTest.php` pins the WCAG
 * contract for a specific role set, not the whole accent ramp: `--accent-text`
 * and `--text-subtle` as AA (>= 4.5:1) foregrounds on every ground,
 * `--text-on-accent` as AA ink on the `--accent` fill, and the composited
 * `--accent-ring` at the 3:1 non-text minimum under every adjacency.
 * `--accent-hover`, `--accent-active` and `--accent-soft` carry no contrast pin.
 *
 * @package Phlix\PhantomMint
 * @since 1.0.0
 */
final class PhantomMintPlugin implements LifecycleInterface, ThemeSourceInterface
{
    /**
     * Canonical provenance key for this source.
     *
     * The host keys the registry's provenance map on this, so re-enabling
     * REPLACES this plugin's themes instead of duplicating them, and disabling
     * removes exactly this id. Keep it constant across versions.
     */
    public const SOURCE_NAME = 'phantom-mint';

    /**
     * Nothing to do — the host registers the themes off the `instanceof`.
     *
     * @param ContainerInterface $container The host container (unused).
     */
    public function onEnable(ContainerInterface $container): void
    {
    }

    /**
     * Nothing to do — the host deregisters this source by name on disable.
     */
    public function onDisable(): void
    {
    }

    /**
     * A theme plugin subscribes to no events.
     *
     * @return array<class-string, string|callable> Always empty.
     */
    public function subscribedEvents(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function themeSourceName(): string
    {
        return self::SOURCE_NAME;
    }

    /**
     * @inheritDoc
     *
     * @return list<array<array-key, mixed>>
     */
    public function providedThemes(): array
    {
        return [
            [
                'id'      => 'phantom-mint',
                'name'    => 'Phantom Mint',
                'dark'    => true,
                // A BUILT-IN base: only the SPA can resolve this one.
                'extends' => 'midnight',
                'tokens'  => [
                    // Accent ramp — mint tones with lighter hover / deeper active.
                    // --accent-text is the accent mint AS foreground text, AA on
                    // dark surfaces (wordmark dot, initials, selected-state text).
                    '--accent'             => '#00e5a0',
                    '--accent-hover'       => '#33ebb3',
                    '--accent-active'      => '#00c289',
                    '--accent-soft'        => 'rgba(0, 229, 160, 0.12)',
                    '--accent-ring'        => 'rgba(0, 229, 160, 0.55)',
                    '--accent-text'        => '#00e5a0',

                    // Background + elevation stack — near-black green undertones.
                    '--bg'                 => '#03080a',
                    '--surface'            => '#081113',
                    '--surface-2'          => '#0f1a1d',
                    '--surface-3'          => '#162325',
                    '--surface-glass'      => 'rgba(8, 17, 19, 0.65)',
                    '--surface-glass-strong' => 'rgba(3, 8, 10, 0.88)',

                    // Text ramp - cool mint-tinted whites down to the faint tier.
                    // Cured [S-themes-01] (evidence corrected in fix1):
                    // the ui paints --text-faint today as the
                    // --surface-2 command-palette placeholder (phlix-ui
                    // CommandPalette.vue .phlix-cmdk__input::placeholder
                    // - the real surface-2 defect this cure fixes) and
                    // as IndexRail empty-state ink on --bg. Hint/caption
                    // sites (SignupForm, SyncPlayModal, admin LogsPage)
                    // read --text-subtle, and ui
                    // tokens/contrast.test.ts still marks --text-faint
                    // WCAG-exempt; the --surface, opaque --surface-2
                    // and modal-composite pins in the test are
                    // DEFENSIVE coverage for the moment that law-sync
                    // lands. The old #374a47 measured 2.14 on --bg
                    // (2.03 on --surface); #6f8680 clears AA on every
                    // asserted ground (5.18 bg / 4.91 surface / 4.55
                    // surface-2 / 4.84 modal composite) and keeps
                    // strict ramp order below --text-subtle. Estate-
                    // consistent choice, not yet a family ruling:
                    // built-in bases still carry their old ~2:1 faint
                    // tier pending the ui law-sync, but this value is
                    // unconditionally stronger than the decorative rung
                    // it replaces. Pinned in tests/TokenContrastTest.php.
                    '--text'               => '#e8f4f0',
                    '--text-muted'         => '#8fa8a4',
                    '--text-subtle'        => '#77928c',
                    '--text-faint'         => '#6f8680',
                    '--text-on-accent'     => '#001a12',

                    // Borders — mint-tinted dividers, default to emphasized; boundary law carried by the
                    // contrast twin tests/TokenContrastTest.php [S-themes-22].
                    // Measured on the seven graded grounds, --border sits
                    // 1.12..1.39:1 and --border-strong 1.56..1.94:1 — below WCAG 1.4.11's
                    // 3:1 non-text floor on every ground. phlix-ui paints the
                    // tiers as elevation seams (var(--border) rules,
                    // var(--border-strong) card and menu outlines) while its
                    // src/tokens/contrast.test.ts designates --border* as
                    // decoration; this palette keeps the hairline posture, the
                    // ramp stays strict (subtle < border < strong), and every
                    // sub-floor pair is stated as BOUNDARY_DEBT in the twin —
                    // an owner-gated 3:1 lift of --border-strong reddens that
                    // debt law into positive law the moment it lands.
                    '--border'             => '#1a2d2b',
                    '--border-subtle'      => '#0f1d1b',
                    '--border-strong'      => '#2a4542',

                    // Atmosphere — grain, vignette, ambient glow.
                    '--grain-opacity'      => '0.03',
                    '--vignette'           => 'rgba(0, 20, 15, 0.7)',
                    '--ambient'            => 'rgba(0, 229, 160, 0.18)',

                    // STATUS family — DELIBERATELY OMITTED (0/8): --error,
                    // --error-bg, --success, --success-bg, --warning,
                    // --warning-bg, --info and --info-bg inherit midnight's
                    // warm set through the `extends` chain. KNOWN LIMITATION
                    // (measured WCAG ratios): the inherited foregrounds stay
                    // AA-safe on this palette's darkest ground (--success
                    // 8.91:1, --warning 9.34:1, --info 7.75:1, --error
                    // 6.14:1 on --bg), but beside the mint accent they read
                    // as same-family variants — success vs accent 1.37:1,
                    // warning 1.31, info 1.57, error 1.98 — so save/confirm
                    // chips can look "slightly off accent" at TV distance.
                    // Retinting the status family (and its matching
                    // --color-* status aliases) is an owner-gated value
                    // decision for the whole theme family, tracked in the
                    // internal review ledger (not shipped); the ratios above
                    // are the evidence. Do not silently re-tune it here.

                    // Legacy `--color-*` aliases — only the ones the shipped SPA
                    // still reads (PhotoView/Albums pages, admin WebhookLogs).
                    // Each duplicates its modern twin above ON PURPOSE: raise
                    // --bg and you must raise --color-bg in the same edit.
                    '--color-bg'           => '#03080a',
                    '--color-surface'      => '#081113',
                    '--color-text'         => '#e8f4f0',
                    '--color-text-muted'   => '#8fa8a4',
                    '--color-border'       => '#1a2d2b',
                ],
            ],
        ];
    }
}
