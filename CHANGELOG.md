# Changelog

## [Unreleased]
### S-themes-19 — Dead-alias law, README palette drift guard, lifecycle standard (2026-12-10)

Family test laws ported per S-themes-19. (1) Dead colour-alias law — shipped
payloads must never set the ten alias tokens no shipped SPA rule reads (S228
origin; the S-themes-11 re-census of 2026-12-02 at phlix-ui 14eb7ca8 split the
original thirteen into ten dead and three re-livened; finding phlix-themes-024).
Repos whose suites already carry an equivalent or broader law (sample's
thirteen-name list, obsidian-flame's exact-set alias pin) keep it. (2) A
README-to-payload palette drift guard now re-checks every table and bullet hex
citation in this README against providedThemes(), with theme-id and alias arms
and an anti-vacuity floor pin (finding phlix-themes-025). (3) Lifecycle
standard — subscribedEvents() is pinned with a strict empty-array comparison,
and the remaining always-true assertion sites were replaced with real
postconditions (zero-container-interaction doubles plus state pins). Test-only;
zero token-value moves (colour values are owner-gated).


### Changed
- Dev toolchain upgraded: PHPUnit 10 -> 12.5 (PHP >=8.3 floor unchanged; PHPUnit 13 needs PHP 8.4+), PHPStan 2.3.5. Test doubles without expectations now use `createStub`; the audit-gate guard test strings mirror the pluralised gate messages.
- GitHub Actions confirmed at latest majors/pins (checkout v6, setup-php 2.40.0, codacy 1.3.0). `detain/phlix-shared` git pin intentionally unchanged.

### S-themes-08 — phantom-mint theme
Test-only: unified the family contrast template. tests/TokenContrastTest.php now binds the
WCAG AA laws on the seven shipped grounds (four raw surfaces + --surface-glass over --bg +
--surface-glass-strong over --bg + input fill --surface@0.8 over --bg), iterates every theme
in providedThemes() via foreach (indexing removed), pins the per-theme token census with
assertCount, and carries the stated-not-pinned carve-out table with an anti-vacuity floor pin.
Corrected the false 'family reference' provenance; added the reconciliation line naming
phlix-tokens src/css/colors.css and phlix-ui src/tokens/contrast.test.ts as co-authorities.
Zero token-value moves (colors are owner-gated; none changed).
Re-added the body-and-accent inks law and the accent ramp order law (active < accent < hover in luminance) this palette uniquely lacked.

#### fix1 ([S-themes-08-r1] MAJOR cure — test-file docblock wording only)
Re-scoped the carve-out justification to truth: the command-palette placeholder pair
(--text-faint on --surface-2, painted today by phlix-ui src/components/CommandPalette.vue)
is recorded as a KNOWINGLY-SUB-AA painted pair at an owner-frozen value — debt pending the
owner-side token lift — not as an unreachable pair; never-painted rows (raw --surface-3,
pressed-background --accent-active, --text-subtle on --surface-3) keep their original
justification. This palette ships no s2-faint row, so no inline painted-pair mark exists here. Zero token-value moves, zero src hunks,
zero assertion churn (targeted suite counts byte-identical to carrier-era); anti-vacuity
floor pin now reddens if a future owner lift ever clears the pair, forcing the row to be
re-bound. The corrected wording is identical within the ten table-bearing
TokenContrastTest.php headers; void-bloom ships an honest no-carve-out variant.

#### fix2 ([S-themes-08-r2] MINOR-1 forward-fix — bank prose only, zero repo commits)
Bank overclaims cured per verdict prescription: (1) the inline-mark statement is now scoped
truthfully — present only in the four banks whose repos carry the s2-faint row and its inline
mark (jade 4.23, mystic-jade 4.09, phantom-violet 4.41, sample 4.17); the six mark-less
table-bearing banks state that this palette ships no s2-faint row and no inline mark.
(2) The family-wide claim now reads "identical within the ten table-bearing
TokenContrastTest.php headers; void-bloom ships an honest no-carve-out variant".
(3) void-bloom's re-bound clause replaced with "nothing to re-bind here: the palette ships
no carve-out rows at all". Repo files untouched this round: verdict PASS(a)-(f) attests the
fix1 headers honest (CommandPalette.vue :362/:383/:390-391 re-verified at phlix-ui
f07d5abb; grep 'never paints' = 0 in all 11). The fix2 brief's claimed repo-side
targets ("never bound in any ui template" clause, canvas-alias/golden figures 4.29/3.21/2.81,
census-overclaim sentence) grep 0 across all eleven fix1-tip tests/TokenContrastTest.php
files — premises absent, so no header rewrite was owed; landing state for all 11 repos
remains the fix1 shas.

### S-themes-08b — phlix-plugin-phantom-mint-theme (part 2/2 of S-themes-08)

#### Landed
- `611421055ce42836ef7673dd916a34ea2fec9717` (origin master, ls-remote-proven; parent
  `170220c2f8712f1d8f9360c35baf9951cc27910d`, ANCESTOR-OK).
- `tests/TokenContrastTest.php`: `testBodyAndAccentInksMeetAaOnEveryGround` re-added
  VERBATIM from the arctic template (body + method comment + placement before the faint
  laws so "--text-faint's own AA law lives in the dedicated faint tests below" stays
  true) + the arctic header bullet for the body/accent ramp. This is phlix-themes-033's
  exact gap: mint's file was arctic-minus-the-sweep, leaving --text/--text-muted/
  --accent/--accent-hover/--accent-active contrast-unasserted (a near-black duplicated
  into --text would have passed green). 033's faint sub-leg was already satisfied by the
  landed S-themes-01 pair (faint AA tests at :146/:187) + this binding; the file's own
  comment even cites the ui contrast.test.ts exemption posture (authority-3 currency).

#### Gates (at tip, scratch clone)
- phpunit --filter TokenContrastTest: OK (7 tests, 102 assertions) rc=0 (pre: 6T/62A;
  +40 assertions = 20 loop asserts + mint's parseHex-internal hex-format asserts).
- phpunit full suite: OK (51 tests, 338 assertions) rc=0.
- phpcs --standard=PSR12 tests/TokenContrastTest.php: rc=0. phpstan (repo config): [OK].
- Mutation battery (anti-vacuity): planted near-black --text duplication (#e8f4f0 ->
  #0a0e14, 033's signature defect) convicted exactly
  `testBodyAndAccentInksMeetAaOnEveryGround` (1 failure/7 tests); restored BYTE-IDENTICAL
  (md5 fe2260088d365c32347590db81a04d8b before == after).

#### Report-only notes (pre-existing, NOT touched, NOT committed)
- composer.json requires detain/phlix-shared ^0.54.0 while composer.lock pins 0.21.0 —
  `composer install` hard-fails on the fresh clone (lock vs manifest drift, likely a
  merge-era casualty). Gated via local `composer update` of the shared+toolchain set;
  the locally dirtied composer.lock was never staged (commit --only on the test file;
  porcelain after push shows only that local lock churn). A curation lane owes the repo
  a committed lock refresh (its S440 audit leg reads the lock).
- Per-repo template-value moves none needed here; no owner-gated legs in this repo.

### S-themes-22 — phantom-mint theme
Boundary (non-text) contrast fold for card S-themes-22 / finding phlix-themes-031 (Low):
WCAG 1.4.11's 3:1 floor for the painted boundary roles is bound as law WITHOUT any token
value move — palette value lifts are owner-gated (themes-03 posture), so the measured hairline
posture is pinned as explicit debt with a drift tripwire. --border 1.12..1.39, --border-strong 1.56..1.94.

tests/TokenContrastTest.php (+127): header gains BOUNDARY_ROLES (--border, --border-strong)
and BOUNDARY_DEBT, the per-theme/per-ground measured hairline table (14 rows at 2dp, every
role x ground pair reproducing the template's own contrast math), plus three methods:
- testBorderRolesMeetNonTextContrastUnlessStatedAsHairlineDebt: each pair either meets 3:1 or its
  documented ratio holds within +/-0.02; a lift that clears a floor reddens the row and forces its
  retirement into the positive law (both branches assert, so the law is never vacuous).
- testTheBorderTiersFormAStrictLuminanceRamp: --border-subtle < --border < --border-strong strictly
  by relative luminance, per theme (the sample idiom, now family-wide).
- testColorBorderMirrorsTheBorderRole: --color-border string-equals --border for every theme id.

src/PhantomMintPlugin: the bare border-group comment is replaced by the hairline-posture docblock
(measured ranges, 1.4.11 pending-owner state, tripwire pointer) (+13/-1); no hex moves.

README.md (+22): new boundary-contrast posture section — border hexes, measured ranges, and the
where-the-host-paints-it pointer: phlix-ui paints var(--border-strong) at 68 seats across 49 files at phlix-ui f07d5abb23f6
(MediaCard, UserMenu, AuthCard among them) while phlix-ui src/tokens/contrast.test.ts designates
--border* decorative and untested; this theme-side law now owns that floor in the PHP twin.

Measured: TokenContrastTest OK (14 tests, 1038 assertions); phpcs PSR12 0 errors on touched files; phpstan
phpstan.neon 'No errors' (rc=0); php -l clean; README border hexes set-checked against shipped
src values (all pass). Mutation probe (arctic carrier): a temporary large --border-strong lift reddened the
debt-RETIREMENT assert, and small drift beyond +/-0.02 reddens the drift tripwire (M2),
each exactly as designed, then reverted. Zero token-value moves; zero new wire
surface; owner lift path = BOUNDARY_DEBT retirement, already wired.
