# Phantom Mint for Phlix

A deep-sea mint UI theme for Phlix, built on the midnight base theme.

## Overview

Phantom Mint features a dark, aquatic aesthetic with teal-mint accent colors that evoke the bioluminescence of deep ocean waters. The theme extends the built-in midnight base to inherit its robust foundation while adding a distinctive mint-forward visual identity.

## Theme Details

- **Theme ID**: `phantom-mint`
- **Theme Name**: Phantom Mint
- **Type**: Dark UI Theme
- **Extends**: `midnight` (built-in base)
- **Author**: Detain
- **License**: MIT

## Color Palette

Every row below is keyed by the CSS custom property it documents, so the table
can be diffed directly against the served token payload from `providedThemes()`.

### Accent Colors

| Token | Value | Description |
|-------|-------|-------------|
| `--accent` | `#00e5a0` | Primary accent — vibrant mint green |
| `--accent-hover` | `#33ebb3` | Lighter mint on hover |
| `--accent-active` | `#00c289` | Deeper mint when pressed |
| `--accent-soft` | `rgba(0, 229, 160, 0.12)` | Subtle mint backgrounds |
| `--accent-ring` | `rgba(0, 229, 160, 0.55)` | Focus ring color |
| `--accent-text` | `#00e5a0` | The accent mint AS foreground text/icon, AA (≥4.5:1) on dark surfaces (wordmark dot, avatar initials, selected-state text) |

### Background & Surface

| Token | Value | Description |
|-------|-------|-------------|
| `--bg` | `#03080a` | Page background — near-black with green undertone |
| `--surface` | `#081113` | Elevated surface color |
| `--surface-2` | `#0f1a1d` | Higher elevation |
| `--surface-3` | `#162325` | Highest elevation |
| `--surface-glass` | `rgba(8, 17, 19, 0.65)` | Glass panel overlay |
| `--surface-glass-strong` | `rgba(3, 8, 10, 0.88)` | Strong glass effect |

### Text Colors

| Token | Value | Description |
|-------|-------|-------------|
| `--text` | `#e8f4f0` | Primary text — high contrast mint-tinted white |
| `--text-muted` | `#8fa8a4` | Secondary text |
| `--text-subtle` | `#77928c` | Tertiary text |
| `--text-faint` | `#6f8680` | Hint/placeholder ink - AA-bound on painted grounds (5.18:1 on --bg) |
| `--text-on-accent` | `#001a12` | Dark ink painted on accent-filled surfaces — a different role from `--accent-text`, which is mint-on-dark |

### Border Colors

| Token | Value | Description |
|-------|-------|-------------|
| `--border` | `#1a2d2b` | Default border |
| `--border-subtle` | `#0f1d1b` | Subtle dividers |
| `--border-strong` | `#2a4542` | Emphasized borders |

### Boundary contrast posture [S-themes-22]

Measured against the seven graded surfaces
`tests/TokenContrastTest.php` grades (the elevation stack, both composited
glass layers, and the input fill), the graded boundary tiers are
`--border` `#1a2d2b` at 1.12..1.39:1 and `--border-strong` `#2a4542` at 1.56..1.94:1;
`--border-subtle` `#0f1d1b` is inner-separator decoration, pinned only by
the luminance-ramp law. These are decorative hairlines — below WCAG
1.4.11's 3:1 non-text floor on every ground — and deliberately so until
the owner rules on a boundary lift; no shipped hex moves here.

Where the host paints it: phlix-ui sets `var(--border)` panel and control
rules and `var(--border-strong)` card and menu outlines (68
`var(--border-strong)` seats across 49 files, measured at phlix-ui f07d5abb23f6, e.g. `MediaCard.vue`,
`UserMenu.vue`, `AuthCard.vue`), while its static contrast lock
`src/tokens/contrast.test.ts` designates `--border*` decorative and grades
no boundary ratio. The theme-side twin carries the duty: every sub-floor
pair is pinned as measured `BOUNDARY_DEBT`, and a `--border-strong` lift
that clears 3:1 reddens that debt law, forcing each row's retirement into
positive law. The luminance ramp subtle < border < strong stays strict
either way.

### Effects

| Token | Value | Description |
|-------|-------|-------------|
| `--grain-opacity` | `0.03` | Subtle film grain overlay |
| `--vignette` | `rgba(0, 20, 15, 0.7)` | Edge darkening |
| `--ambient` | `rgba(0, 229, 160, 0.18)` | Ambient glow effect |

### Legacy `--color-*` aliases

Five tokens above are deliberately duplicated under their legacy `--color-*`
alias names. The alias family predates the modern tokens and the shipped SPA
still reads it — `var()` consumers live in the PhotoView/PhotoAlbum pages and
the admin WebhookLogs page:

| Alias | Value | Modern twin |
| --- | --- | --- |
| `--color-bg` | `#03080a` | `--bg` |
| `--color-surface` | `#081113` | `--surface` |
| `--color-text` | `#e8f4f0` | `--text` |
| `--color-text-muted` | `#8fa8a4` | `--text-muted` |
| `--color-border` | `#1a2d2b` | `--border` |

These duplicates are load-bearing, not decorative: if you raise `--bg` you
must raise `--color-bg` in the same edit, or the un-migrated components keep
the old color underneath the new theme. The four status aliases
(`--color-error*` and friends) are omitted on purpose — this theme overrides no
status colors, so the aliases correctly fall through to the midnight base.
Of the remaining thirteen `--color-*` names on the allowlist, the 2026-12-02
re-census at `phlix-ui` origin/master `14eb7ca8` (component-only — exact-form
`var(--NAME)` reads in `phlix-ui`'s `src` tree, `*.vue` / `*.ts`, excluding
the `deadColorTokens.test.ts` pin literals and the dev-only `swatches.html`
page) finds ten with no shipped-SPA read site in any form and three with live
readers: `--color-text-secondary` (8 sites — `SyncPlayPage`,
`ParentalControlsPage`, admin `UpdateAvailableBanner`), `--color-primary`
(3 shipped-SPA photo-page sites, plus the dev-only preview page) and
`--color-error-bg` (2 sites in `ParentalControlsPage`). Phantom Mint re-hues
`--accent` and `--text-muted`, so in the browser the first two aliases follow
Mint's own values through midnight's `phlix-tokens` `src/css/colors.css`
`var()` chains; `--color-error-bg` follows midnight's unchanged error ramp.
Only the server wire map keeps all thirteen as midnight's literals — the
ship-set-vs-consumed-set seam the phantom-violet README documents. So all
thirteen stay omitted.

## Installation

### The supported route: the plugin catalog

The Phlix server installs plugins from a **catalog** (`plugins.json`). A catalog
entry pins an exact commit (`ref`) and the sha256 of that commit's tarball
(`artifactSha256`), and the server verifies those bytes before it extracts
anything. Without a pin, `PluginLoader::install()` refuses outright — that is a
deliberate default-deny, not a bug to work around.

**Admin UI** — *Admin → Plugins* (`/app/admin/plugins`), find **Phantom Mint
Theme**, press **Install**, then flip its switch to **enable** it.

**CLI** — from the server root, pass the **repository URL**, not the plugin
name (the URL is what gets rewritten to the pinned tarball):

```bash
php bin/phlix plugin:install https://github.com/detain/phlix-plugin-phantom-mint-theme
php bin/phlix plugin:enable  phlix-plugin-phantom-mint-theme
```

While iterating on a local fork (no catalog entry yet), build an archive and
install it over `file://`, which is exempt from the pin requirement because the
bytes are already yours. The `tar` path is relative, so run it from the
directory that *contains* your checkout; run the `php bin/phlix` lines from the
server root:

```bash
cd /path/to/parent-of-checkout   # the directory holding phlix-plugin-phantom-mint-theme/
tar --exclude=vendor --exclude=.git -czf /tmp/phantom-mint.tar.gz phlix-plugin-phantom-mint-theme/
cd /path/to/phlix-server         # the server root
php bin/phlix plugin:install file:///tmp/phantom-mint.tar.gz
php bin/phlix plugin:enable  phlix-plugin-phantom-mint-theme
```

### What does **not** work

`composer require detain/phlix-plugin-phantom-mint-theme` into the server, or
cloning this repository into the plugins directory, does not register anything —
the plugin loader installs catalog-pinned archives or local tarballs, never an
ambient vendor checkout or a bare directory.

### Install, enable, and selection are three different acts

Installing downloads and stages the plugin. **Enabling** it is what registers
the theme: `PluginLoader::enable()` finds the `ThemeSourceInterface` on the
entry class and contributes the `phantom-mint` theme id. Choosing the theme is
a **per-user preference**, not an admin action — each user picks *Phantom Mint*
under **Settings → Appearance**. None of the three steps implies the next.

## Requirements

- PHP 8.3 or higher
- Phlix server 0.44.0 or higher
- detain/phlix-shared 0.54.x (constraint `^0.54.0`)
- PSR Container 1.1 or 2.0

## Development

### Running Tests

```bash
composer install
./vendor/bin/phpunit
```

### Code Quality

```bash
# Static analysis with PHPStan (level 9 over src/ and scripts/; dev-stubs/
# scanned for the host interfaces, zero ignores)
./vendor/bin/phpstan analyse

# Coding standards with PHPCS
./vendor/bin/phpcs

# Fix coding standards automatically
./vendor/bin/phpcbf
```

### CI Pipeline

The single GitHub Actions workflow (`.github/workflows/test.yml`) runs:
- PHPUnit tests on PHP 8.3 and 8.4, with coverage (pcov → Codacy)
- PHPStan static analysis at level 9
- PHPCS code style checking
- Security Audit (`composer-audit`): the whole committed lock — runtime *and*
  development dependencies — checked against the Packagist advisory corpus by
  `scripts/security-audit-check.php`, pinned by its guard test
  `tests/SecurityAuditCheckTest.php`

## Theme Rules

1. **Token Keys**: All token keys must be on the Phlix theme token allowlist
2. **Token Values**: Must be literal values — hex colors, rgb/rgba/hsl/hsla with numeric arguments, bare numbers, `transparent`, or `currentColor`
3. **Forbidden Values**: a token value must be one literal, and must not
   contain any of:
   - a `var()` or `url()` reference,
   - a `;`, `{`, `}`, or backslash,
   - a newline, tab, or CSS comment.

   The host parser accepts only complete literals per value, so these are
   rejected rather than stripped — the whole payload fails to register.

## File Structure

```
phlix-plugin-phantom-mint-theme/
├── src/
│   └── PhantomMintPlugin.php       # Main plugin class
├── dev-stubs/
│   ├── LifecycleInterface.php     # Host interface stub
│   └── ThemeSourceInterface.php   # Host interface stub
├── tests/
│   ├── bootstrap.php               # Test bootstrap (loads dev-stubs when host absent)
│   ├── PhantomMintPluginTest.php   # Plugin tests
│   ├── SecurityAuditCheckTest.php  # S440 anti-neutering guard for the audit gate
│   └── TokenContrastTest.php       # WCAG contrast contract law for the palette
├── scripts/
│   └── security-audit-check.php    # Whole-lock audit gate (CI `composer-audit`)
├── .github/
│   └── workflows/
│       └── test.yml                # CI workflow
├── composer.json                  # Package definition
├── composer.lock                  # Locked dependency versions
├── plugin.json                    # Plugin manifest
├── phpunit.xml                    # PHPUnit config
├── phpstan.neon                   # PHPStan config
├── phpcs.xml                      # PHPCS config
├── README.md                      # This file
└── LICENSE                        # MIT license
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run the test suite
5. Submit a pull request

## License

MIT License — see [LICENSE](LICENSE) for details.
