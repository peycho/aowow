# Security regressions

`php tests/asset-versions.php` uses the real shared page script list to check
release versions on shipped and generated assets, including localized tooltip
widgets. `node tests/tooltip-cache.mjs` reproduces revision 79's unversioned
widget with Chromium's real HTTP cache, then verifies icon and name tooltips
recover through ordinary navigation after deploying revision 80.

`tests/zone-quest-visibility-sql.php` exercises the real zone quest predicates
and list query in disposable MySQL. It checks public disabled/unavailable
filtering across category and related quests, staff visibility and direct ID
lookups. The PHP adaptation fixture also checks the Starts Quest item list.

`make dev-test` runs the existing gates using the optional
[Docker development environment](../docs/docker-development.md), with Node 24,
Python, Chromium and a separate disposable SQL database. Select one gate with
`make dev-test ARGS=php` (or `lint`, `javascript`, `browser`, `sql`, `apache`).

`make docker-test` checks the built production image in a uniquely named,
disposable Compose stack. See [Docker installation](../docs/docker.md) for the
image build and database requirements. It chooses an available host HTTP port
within 8010–8020 and removes only its own containers and volumes. The fixture
world/auth/characters databases exercise connections and grants; they do not
establish full setup acceptance with extracted client data.
The smoke runner needs Bash, Python 3, curl and GNU `timeout`; it also exercises
the interactive database editor through a terminal and checks saved ports.

`php tests/seo-urls.php` exercises the shared SEO URL policy and the actual head
template across all six supported locales. It checks routing order, query
encoding, tracking removal, malformed arrays, retained content modifiers,
configured locale availability, HTML escaping and current-request canonical,
Open Graph and JSON-LD identity after a serialized page-cache hit. It runs in
the PHP gate without application credentials or an external website. It does not
establish deployed URL acceptance or search-engine canonical selection.

`php tests/seo-request-routing.php` checks locale-first public entity redirects
through the real front controller over disposable loopback HTTP. Its synthetic
kernel proves redirects happen before application bootstrap. GET/HEAD, tracking
parameters, subdirectory/index.php installations, malformed and ambiguous input,
redirect-loop prevention and the existing language-action POST/CSRF boundary are
covered without application credentials or databases. It runs in the PHP gate.

`php tests/seo-structured-data.php` checks the real head and visible breadcrumb
renderer across six locales, including site/publisher identity, page types,
canonical URLs, graph references, pagination, selected guide language, hidden
authors, excluded routes, serialized-cache identity refresh, numeric-looking
names and script-delimiter escaping. The real guide HTTP fixture also checks
that Article authors match visible quick facts and that creation dates are not
misreported as publication dates. These run in the PHP gate without application
credentials. Deployed rich-result validation remains a separate acceptance step.
`node tests/seo-structured-data.mjs` exercises the real head output and legacy
JavaScript hook in Chromium with scripts enabled and blocked. It rejects duplicate
schema on public pages and any schema on excluded search, draft and revision pages.

`php tests/seo-metadata.php` exercises the real metadata builder, article markup,
head template and serialized page-cache path across all six supported locales.
Its 187 checks cover descriptive titles, validated page labels, matching Open
Graph/RSS titles, server-rendered manual homepage titles, manual-description
priority and length, article/factual fallback, Unicode summaries, preserved
literal text, cached viewport refresh and escaping against title/attribute breakout.
Visitor and excluded-page titles also cover pre-escaped response values, apostrophes,
literal entity text and cache hits. It runs in the PHP
gate with synthetic database values and no application credentials.

Batch 1B extends that suite with English canonical consolidation, reciprocal
enabled-locale alternates, reviewed filters, noindex pages, guide alias identity,
empty categories and cache isolation. `php tests/seo-locale.php` checks the real
anonymous/saved-preference initializer without application credentials.

`php tests/seo-guides.php` runs the actual guide response lifecycle, request
filters, exact article selection, markup, metadata, head renderer and cache trait
over a disposable loopback HTTP server. Fixtures cover all six supported locales,
owners, staff, unrelated users and guests; approved, pending, draft, rejected,
archived, missing and historical revisions; missing-approved-row fallback and
tooltip disclosure. Database responses and identities are synthetic. These
suites run in the PHP gate.

`php tests/seo-guides.php --cache` repeats the publication/privacy matrix with
real signed file caching, then checks warm public pages/tooltips, private
previews, withdrawal and missing approved rows. `security-cache.php` also checks
data caches on both backends, tooltip-string replay, fragment reuse/mutation,
live quick facts, failed loads and invalidation during generation.

`php tests/seo-guide-discovery.php` exercises the actual guide-list response and
HTML bricks across six locales: category headings and links, first-page defaults,
editorial/manual description priority, and safe related titles. Its browser fixture
checks long links and category navigation at 360, 390, 768 and 1440 pixels.

`tests/seo-guide-discovery-sql.php` uses the guarded disposable SEO database and
real schema, approval method and profiler. It checks safe reference extraction,
public-revision joins, pending metadata, language matching, ranking, bounded
results, multi-batch replacement, rollback on failure and live withdrawal from a
serialized page cache. It also verifies that an indexing failure prevents
approval. Never run it against a retained database.

The SQL sitemap and pagination fixtures assert zero SQL for a warm catalog
sitemap and one shared total query across category pages. The discovery fixture
asserts reuse of the ranked reference query. `cache-invalidation-sql.php` checks
commits, rollbacks, SQL/API savepoints, autocommit, failed writes, scope isolation
and preservation of insert IDs/affected rows against the same disposable SEO
database. All run in the SQL gate.

`tests/seo-guides-sql.php` is guarded by
`AOWOW_TEST_DATABASE=aowow_security_test_seo` and runs in the SQL gate against its
own disposable database. It checks actual GuideList publication/access predicates,
SQL name lookups, normalized list links and pending-metadata visibility using the
real guides schema. Never substitute a retained database. None of these tests
establishes deployed publication acceptance or indexing outcomes.

`php tests/seo-rendering.php` checks initial article/guide markup, database
references, source lists, quick facts, author permissions, escaping, approved
image paths and pagination validation across all six locales. The browser gate
uses its generated fixture with real Markup, Listview and Tabs code; checks cover
replacement without duplicate content, lazy tab loading, failed enhancement and
navigation fallback. A second Chromium run blocks all page scripts through CSP
and verifies the initial headings and crawlable links remain available.

`node tests/seo-responsive.mjs` runs in the browser gate with the real responsive
CSS/JavaScript, jQuery and Menu code. Its 1,077 native Chrome DevTools checks cover 360,
390, 440, 470, 600, 768, 979 and 1440-pixel viewports, text reflow, bounded table/map
scrolling, native
pin coordinates, mobile facts ordering, class pickers, lazy content, restoration
on desktop resize, keyboard scroll regions, actual touch-menu opening/navigation,
long menus, dialogs and script-blocked content. Homepage news/banner links,
text insets within the actual news artwork for standard and extended boxes, and
localized navigation/scroll labels are also exercised. A database-free PHP fixture
renders the real contribution and sign-in/sign-up bricks in six languages for
guest and member states. Real Tabs and comment editors exercise panel width,
translated tab wrapping, screenshot/video fields and recovery-link bounds;
Markup icon lists and Book cover stacked article columns and readable pagination.
The real Listview quest name renderer checks that status annotations fit below
the name without overlapping it.
`node tests/seo-performance.mjs` adds native browser checks for image geometry
through real PHP/JavaScript rendering, deferred image requests, map construction
on approach, unique map IDs, removed widgets, printing and unsupported-observer
fallbacks. The map constructor is spied on in this fixture; populated-site
acceptance separately checks the actual renderer and pin controls. A real
screenshot-row renderer verifies thumbnail dimensions and loading attributes.
These checks detect squeezed panels and off-screen links even when the document
reports no horizontal overflow. `tests/browser-cdp.mjs`
provides the small Node 24 WebSocket client; no additional browser package or
application database is needed. These synthetic checks supplement populated-site
screenshots and physical-device acceptance; they do not measure field performance.
For manual populated-site sampling, see the [performance guide](../docs/performance.md).

`node tests/browser-cdp-startup.mjs` forces Chrome's debugging-port file to exist
while empty or partially written, then starts real Chromium. It verifies that
the helper waits for a valid port and browser endpoint, accepts DevTools commands
after startup, and still reports an early browser exit. This prevents an empty
port from becoming an unintended connection to `127.0.0.1:80`.

`node tests/browser-cdp-navigation.mjs` runs before the responsive suite. Its
15 real-browser checks cover a previous document finishing while the next
request waits for headers, delayed destination scripts, redirects, same-document
fragments, viewport changes and genuine navigation failures. The helper owns a
blank test tab and matches load events to the navigation's frame/loader IDs
instead of accepting an unrelated page-load event. Download aborts and dropped
connections remain failures with the destination URL in the error; the tests
also verify that subsequent navigation can succeed.
Bounded readiness predicates wait for DOM work scheduled after the load event;
missing elements time out and script errors remain failures. The responsive
touch test deliberately delays destination menu creation, then waits for that
button before testing long-menu positioning.

The browser gate also runs `tests/seo-home-navigation.php` with the real jQuery,
Menu and homepage script. It holds jQuery readiness until after the native load
event, verifies the fallback remains during delayed initialization, then checks
that successful menu creation removes it. A script-blocked run verifies the
crawlable links remain usable. This covers the cached/fast-load homepage timing
that native DOMContentLoaded/load cleanup alone could miss.

`tests/seo-pagination-sql.php` uses the same exact disposable SEO database guard.
It exercises the actual DBTypeList query builder, pagination response trait,
canonical/head renderer and list/pagination templates over SQL and loopback HTTP.
It traverses 151 visible records, excludes 10 private records, checks stable page
boundaries and totals, retains locale/canonical identity, and verifies malformed,
overflow and beyond-last pages return HTTP 404. No application credentials or
retained database are used. These checks do not replace acceptance with a full
extracted game dataset and deployed assets.

`tests/seo-sitemaps-sql.php` uses the same disposable SEO database guard and
stock table definitions. It runs the actual sitemap generator, shared canonical
policy and sitemap endpoint with enabled/disabled locales and features, every
guide status with and without a public revision, missing approved article rows,
unknown/future dates, empty browse hubs and publication withdrawal. A real
10,001-record fixture checks chunk boundaries and traverses every advertised
child sitemap, including decoded XML URLs and canonical identity. Malformed,
array-shaped and out-of-range page requests must fail. No application credentials
or retained data are loaded. It runs in the SQL gate.

For the existing Apache policy suite, set `AOWOW_TEST_APACHE_PORT` to an available
port in 8010–8020 when running locally. If omitted, Docker assigns a host port.

`php tests/security-upstream-october.php` exercises the October 22 imports with
real locale formatting, SmartAI actions, mail headers, quest tooltips, fulltext
condition construction and both collectible-filter backends. Synthetic data
covers all six locales, missing Talk text, specific/all aura removal, progress
text precedence, multi-column fulltext and malformed collectible IDs. It runs in
the PHP gate without application credentials.

The October 26 follow-up adds zero-delay SmartAI branches, unnamed item-subclass
fallbacks and German profile description formatting in all six locales.
`php tests/security-upstream-profiles.php` exercises the real user/profile-global
methods with loaded synthetic real/custom profiles and disabled/anonymous access.
`php tests/security-upstream-routing.php` runs the actual front controller against
loopback synthetic handlers: malformed first routing pairs, uppercase/encoded
routes, custom-profile inventory arrays, hyphenated routes and early locale
redirects. Both run in the PHP gate.

The November imports reject array-valued GET parameters while retaining POST
inventory arrays. `php tests/security-upstream-november-profiles.php` calls the
real save handler with synthetic identities to check login, ownership, deleted
and noncustom profiles, creation limits and rejected-write behavior.
`php tests/security-upstream-november-ui.php` renders the actual quest template
without JavaScript, checking readable XP/money, level-cap compensation, zero
rewards and arena-only gains. Both run in the PHP gate. Shared fixtures also
cover sanitized empty search tokens, grouped/fractional plurals, bounded quest
difficulty and signed spell coefficients through repeated browser scaling.
The SQL gate checks preservation of custom difficulty mappings and archives old
spell timings before converting to DBC IDs, including negative permanent
durations and values outside the new ID range.
`node tests/upstream-slider.mjs` uses actual slider code, DOM helpers and CSS in
Chromium at desktop and mobile widths. It checks editable input, clamping,
invalid text, drag/tap, resize, hidden initialization and fixed-level ranges.
It runs in the browser gate.

`php tests/item-tooltip-levels.php` uses the real item tooltip renderer and all
six locales with synthetic item rows. It verifies fixed level-80 ratings,
level-70 rating conversion, static items and heirloom ranges. The PHP gate runs
it directly; the Chromium slider suite consumes its actual tooltip HTML to
check slider visibility, selected levels and inactive rating links at desktop
and mobile widths.

`php tests/asset-versions.php` checks the page renderer's release revision and
file timestamp in shipped/generated asset URLs, locale prefixes and explicit
unversioned assets. `node tests/tooltip-cache.mjs` keeps Chromium's HTTP cache
enabled across simulated releases. It reproduces the old widget calling the
removed `$WH.$E()` helper, then verifies ordinary navigation downloads the current
widget and restores item-icon/name tooltips without clearing the visitor's cache.
These run in the PHP and browser gates respectively.

Sticky screenshots/videos are tested at metadata index zero, with keyword arrays
preserved. Guide/profile integer bounds use the actual endpoint definitions.
Mixed-case markup and file-cache initialization are covered by the cache suite.
The disposable SQL update suite exercises additive custom flags, reapplication,
and the Midsummer search-link repair against stock, edited, translated, owned and
pending-revision articles, including imported event IDs, zero-ID rows, pending
generator work and journal replay prevention. No retained database is used.

Spell-effect fixtures also cover signed time units, regeneration labels,
knockback speed scaling, durability slots/bags, healing AP/SP coefficients and
aura-only icon counts in all six locales. Generated
PHP-to-JavaScript scaling checks preserve display precision across repeated level
updates while formula operands retain their original precision. Existing scaling
markers remain compatible; new display markers append `:f:0` or `:f:1` for integer
or one-decimal output. Deliver PHP and `static/js/basic.js` together.

`php tests/security-spell-sync.php` exercises the actual spell, item, quest and
achievement filters, spell effect/model helpers, spell/enchantment templates and
custom-data trait with synthetic identities, database responses and game rows.
It checks employee-only custom-attribute filtering, forged URLs, malformed and
out-of-range bit selectors, role loss before querying, failed/empty world reads,
unchanged target/stance/family filters, all six locales, speed percentages, duel
object links/models, attribute separators and custom-data failure reporting.
It runs in the PHP gate without application credentials or a configured database.

`node tests/security-spell-sync.mjs` executes all six locale scripts and the real
criterion selector with DOM fixtures. It checks readable 32-bit option tables,
the new custom-attribute criterion, preserved legacy criteria and employee-only
UI visibility. It runs in the JavaScript gate. These fixtures do not verify a
deployed world database, extracted assets or complete gameplay acceptance.

`php tests/security-upstream-content.php` exercises the real spell-lock and
zone-fishing tab helpers with synthetic queries/loot, including overlapping
numeric query keys, subzone precedence, parent fallback, empty loot, fishing
skill notes, explicit JavaScript expressions, escaping and low-level gearscore.
The PHP gate also checks caption truncation through the real protected video
edit endpoint, plus spell modifiers, periodic totals and cast-time behavior.

`php tests/security-expressions.php --scaling-fixtures | node tests/security-spell-scaling.mjs`
feeds real PHP-generated metadata to the actual browser level updater. It checks
addition, subtraction, multiplication, division, invalid operands, periodic
amounts, fractional growth, NPC scaling, existing markers and repeated updates.
This runs in the JavaScript gate. Pet category menus are checked in all six
locales. The SQL gate verifies the three upstream migrations, journal replay,
preserved custom fields and pending generation alongside fresh-install markers.
These checks use synthetic data and do not establish deployed game-data acceptance.

`php tests/security-smtp.php` uses disposable loopback SMTP fixtures and synthetic
credentials. It covers native/disabled transports, all six localized activation
templates, required STARTTLS and implicit TLS, certificate trust/hostname checks,
authentication after encryption, UTF-8 encoding, sender overrides, relay failures,
timeouts, generic diagnostics and refusal to fall back to native mail. No external
email or application database is used. It belongs to the PHP regression gate.

`php tests/maintenance-response.php` exercises maintenance response construction,
metadata and the rendered page across all six locales. HTTP 503/Retry-After,
separate logo/artwork elements, current copy and the optimized asset are checked.
The browser gate uses `--browser` to verify images load, the logo/text/artwork do
not overlap and the layout does not overflow horizontally.
`python3 tests/binary-assets.py` checks Git's actual clean filter leaves WebP
payloads byte-for-byte intact. This runs in the lint gate and prevents binary
damage from forced text normalization.

`tests/schema-reconciliation.php` belongs to the SQL CI group and is guarded by
`AOWOW_TEST_DATABASE=aowow_security_test_reconciliation` on an isolated localhost
database. Its sanitized historical structure fixture contains no rows, comments,
auto-increment counters or environment headers. Synthetic records exercise the
real update entrypoint, 110-table fresh/legacy schema agreement, enum ordinal
mapping, long captions/text and community/upload preservation. Data preflight
rejection, strict-mode restoration, concurrency, maintenance handling and refusal
to replay partial SQL are covered. Its guarded `fixtures/taxi-generator.php`
helper runs the real generator with synthetic DBC/world inputs under strict SQL
mode, verifying scripted nodes, nearest-flightmaster selection and map filtering.
SQL data production is synthetic in the reconciliation fixture; its real updater
still dispatches and acknowledges requested SQL/build tasks, including the new
spell auxiliary tables and profiler/pet datasets. Operator-input producers are
replaced only inside this fixture. Actual client extraction and deployed
regeneration require acceptance separately. See
[schema reconciliation](../docs/schema-reconciliation.md).

`php tests/schema-validator.php` exercises the complete initial-schema parser,
normalization, column/index/FK/generated-column differences, safe diagnostics and
the real read-only CLI initialization/dispatcher. It also checks token-based
discovery of DBC-copy declarations without executing generators, generated-table
classification and compact versus detailed reports. This includes literal
permanent `DBCReader` destinations such as the quest generator's `questxp` table,
as well as `TrDBCcopy` declarations. Temporary, dynamic and unknown sources remain
excluded. It runs in the PHP CI group.

The SQL group also runs `tests/schema-validator-sql.php`, guarded to require
`AOWOW_TEST_DATABASE=aowow_security_test_schema` on an isolated localhost fixture.
It creates the complete 110-table initial schema, then checks real metadata with
a SELECT-only account and invokes the actual `aowow --validate-schema` entrypoint.
It covers MyISAM/InnoDB metadata, legacy config without `default`, missing/extra
tables, generated DBC-copy inputs, column/index/FK drift, configured prefixes,
the inline `questxp` table after successful regeneration, help, mixed-option
rejection and unchanged community/config/version/journal records. MySQL fixture loading
uses equivalent parenthesized literal TEXT defaults and temporarily permits the
shipped historical nonunique foreign-key targets only on its disposable importer
connection. No deployment configuration or production data is accessed.

`php tests/setup-debug.php` executes the real CLI parser, SQL/build runners and
sync with synthetic generators/database state. It covers opt-in console/file
diagnostics, exception metadata without secrets, requirement/return failures,
missing generators, repeat builds after initial setup, and pending-work accounting.
Swallowed database errors in SQL/build generators and failed custom-data application
must fail the command without acknowledging the affected work.
It runs in the PHP CI group without a configured application database.

`php tests/maintenance-response.php` checks real maintenance generation and
response constructors with all six shipped locale files. It verifies localized
and manual SEO descriptions, maintenance template selection, and retained 503
and Retry-After headers. Configuration, database reads, identity and final output
transport are synthetic; the fixture does not contact a deployed website.
It runs in the PHP CI group and catches the obsolete `homeDesc` metadata lookup.

`php tests/setup-sounds.php` checks the `--skip-sounds` setup option with the real
option parser and setup driver, using synthetic generators. It covers default
setup, skipped sound steps, unchanged step numbers, interrupted/resumed setup,
and contextual help. It runs in the PHP CI group without a configured database.

Talent dataset checks execute the actual setup generator for all classes and six
locales with synthetic database/spell data. They verify complete class/pet output,
executable profiler callbacks, weapon restrictions, and escaped names/tooltips:

```sh
php tests/security-talentcalc.php
php tests/security-talentcalc.php --fixtures | node tests/security-talentcalc.mjs
```

Both suites run in CI without a configured application database.

External navigation configuration checks use synthetic configuration and cached
templates, without runtime credentials or database access:

```sh
php tests/external-links.php
node tests/external-links.mjs
```

They cover URL validation, enabled status, current settings on cached templates,
script/HTML escaping, and menu filtering with translated labels and icons in all
six supported JavaScript locales. They also cover the profiler switch and all four
Search Plugins/Search Box switch combinations, including cached headers,
OpenSearch discovery, independent localized menu filtering and preservation of
other tools. Missing-screenshots menu coverage tests both flag values alongside
the profiler switch in all six locales and checks current flags on cached
headers. Both suites run in CI.

## Item loot-tab labels

```sh
php tests/security-item-tabs.php
php tests/security-item-tabs.php --fixtures | node tests/security-item-tabs.mjs
```

These checks execute the real item loot-tab helper and Listview/Tabs serializers
with synthetic loot data. They verify translated Contains, Prospecting, Milling
and Disenchanting labels in all six shipped JavaScript locales, unchanged loot
rows/columns/callbacks, empty-loot handling, and safe literal labels and row names.
Both suites run in CI without a configured application database.

## Map generation

```sh
php tests/setup-maps.php
php tests/setup-maps.php --fixtures | node tests/setup-maps.mjs
```

Use PHP ≥ 8.4 with GD and mbstring, and Node.js ≥ 18. The PHP suite runs the
actual map generator and tile assembler with synthetic Wrath-compatible database
rows and BLP/PNG tiles in a temporary directory. It covers unflagged base-only maps,
mixed base/numbered floors, an explicit floor-zero record, nonconsecutive floors,
unordered/unused/missing localized names, cached image reuse and zone-page map
detection with English fallback. Existing Black Temple, Sunwell, Ulduar,
Stratholme, Dalaran, Ahn'kahet and Trial of the Champion behavior is checked.
Base-only fixtures for the five TBC/Wrath arenas verify image generation,
single-map filenames and zone-page detection without terrain-floor flags.
The JavaScript suite executes generated datasets and the actual Mapper floor
menu, verifying that each label selects the corresponding generated filename.
Both suites run in CI without application credentials or a configured database.
They do not regenerate operator-supplied assets or prove staging acceptance.
See the [metadata reload commands](../docs/changelog.md#supplemented-wrath-format-map-data).

Picker regressions run the actual Maps endpoint and template with synthetic
zone rows and temporary image paths, followed by the real picker, string sorter,
Mapper image URL generation and link parser/serializer with DOM fixtures:

```sh
php tests/maps-picker.php
php tests/maps-picker.php --fixtures | node tests/maps-picker.mjs
```

They cover partial Classic/TBC supplementation, existing Wrath options, public
instance filtering, active-locale and English images, arbitrary numbered floors,
missing/malformed image paths, localized text/escaping, alphabetical sorting,
newly added/removed images, unchanged non-instance pickers, floor/pin deep links,
and clearing pins. Arena coverage checks category `9` independently of instance
type `6`, the existing localized Arenas label, five available TBC/Wrath arenas,
missing/hidden/subzone records, active-locale and English images, selection and
image URLs. They run in the PHP and JavaScript CI groups without a
configured application database. Shared image detection is also exercised by
the existing map-generation/zone-page suite.

The shared renderer's image-error fallback is checked separately:

```sh
node tests/maps-fallback.mjs
node tests/maps-fallback.mjs --browser
```

These checks cover all six supported locales, localized image precedence,
English fallback for missing base maps and individual floors, explicit locale
overrides, overlays, independent mapper instances and late failures after zone
or floor changes. The browser checks serve real images and HTTP 404 responses
to Chromium; missing English images must not cause retry loops. They run in the
JavaScript and browser CI groups, respectively.

## Game text and SimpleHTML

```sh
php tests/security-uitext.php
```

This database-free suite executes the real UI text formatter and book serializer
with synthetic text. It checks SimpleHTML images, local source rewriting,
anchors with nested content and closing tags, quoted/unquoted attributes,
missing/empty/malformed attributes, HTML/markup/raw output, ordinary text
escaping, color sequences and book-page JSON. It runs in the PHP CI group.
Self-closing images and breaks omit the closing slash in generated markup,
while HTML, book pages and standalone/paired break handling stay compatible.

## Viewer retirement and local assets

Turnstile coverage runs with `php tests/security-turnstile.php`,
`node tests/security-turnstile.mjs` and the browser gate. The PHP fixture redirects
only the fixed Siteverify origin to disposable loopback TLS and uses dummy keys;
it checks strict success, hostname/action binding, consumed/expired tokens,
bounded bodies/headers, redirect refusal, TLS failures and real timeouts. Actual
endpoint methods must reject missing/invalid verification before account or mail
work, while disabled switches and content reports preserve their original paths.
The browser fixture uses the real DOM with a local widget/API spy to exercise six
native forms and feedback AJAX, expiry/error/timeout callbacks, retry and dialog
cleanup without contacting Cloudflare. The SQL gate checks fresh/legacy defaults,
preservation of enabled choices, durable migration accounting and one-time client
generator completion. These fixtures do not prove acceptance with live widget
keys; verify each enabled form on the deployed testing hostname before production.

```sh
php tests/retirement.php
php tests/retirement.php --fixtures | node tests/retirement.mjs
bash tests/ci/run.sh browser
```

The PHP suite executes the real `globaljs`/`tooltips` generators with synthetic
configuration, tests account saves with absent/legacy viewer fields, and renders
the retained help URL/banner without altering the article in all six locales.
It exercises direct profiler and goodies page guards against loaded
configuration, including independent toggles and invalid goodies parameters.
The real missing-screenshots constructor is also checked against a listing
generation sentinel, including disabling it again after enabling it. Settings
saves must persist these switches without scheduling a dataset build.
Feedback checks cover cached header visibility, the current client flag, disabled
general endpoint requests, the independent report-service guard and configuration
saves without rebuilds. Content-report modes remain available. Node executes the
real contact form's show, hash and submit guards and verifies feedback markup and
authored email links. SQL suites cover fresh/legacy defaults, preservation of an
existing disabled choice, checksummed migration accounting, one-time client asset
generation and already-current updates.

Node checks the generated asset syntax and real markup parser: local defaults,
explicit external sources, original post links, configurable forum rules, escaped
model fallbacks, and menus.

The shared CodeQL regression assertions also run against every shipped locale.
They cover repeated HTML attribute metacharacters, staff-only attributes, parsed
hostname boundaries, entity decoding, HTML-to-markup conversion and the condition
description format. The latter intentionally has at most one targeting expression
and one `%` substitution in each branch; it is not a string sanitizer.
The lint group checks raw JavaScript setup templates as well as static assets and
test scripts. Setup consumes an optional `null` fallback after a substitution
marker, so both the source template and generated JavaScript parse.

Browser checks exercise real changelog text insertion, profile status links,
comparison level inputs, icon previews and moderation links.
Icon-link target checks cover exact/subdomain Wowhead hosts, case, trailing dots,
ports, deceptive suffixes, credentials, query/path lookalikes and the existing
HTTP/HTTPS/local-link policy without changing destinations. An inline-handler
positive control verifies that CSP is not hiding the tested injection failures.
The sound checks round-trip playlist quotes, backslashes and newlines through
native JSON. HTML-to-markup conversion is an editor convenience, not a security
sanitizer. See [CodeQL's DOM guidance](https://codeql.github.com/codeql-query-help/javascript/js-xss-through-dom/)
and the [DOM HTML/text reference](https://developer.mozilla.org/en-US/docs/Web/API/Element/innerHTML).

CodeQL default setup remains independent of this regression workflow. Static
findings require source, permission and browser-behavior review; a passing fixture
does not establish the safety of all inputs or consumers. PHP is outside
[CodeQL's supported languages](https://codeql.github.com/docs/codeql-overview/supported-languages-and-frameworks/).

The browser suite serves stock widgets at root and subdirectory URLs with
Wowhead/ZAM hosts blocked. It exercises lists, comparisons, profiler rendering,
talent imports, pet calculators, local tooltip hover, standalone embedding,
renaming/icons, and actual crop-border delivery. Game/character data are synthetic;
missing operator-extracted images get a local placeholder. These checks do not
replace acceptance against a configured staging database and its extracted assets.
Generated fixture bundles are temporary and must not be deployed.

The existing guarded `security-updates.php` SQL suite applies the actual retirement
migration through the journaled updater to exact-default, customized, empty,
case/whitespace variants, and missing configuration rows. It compares stored
article/guide/comment/preference bytes before and after and verifies replay is
skipped. Run it only in `aowow_security_test_updates`, as documented below.

## Continuous integration

[Security tests](../.github/workflows/security-tests.yml) runs the complete suite
on every pull request targeting `master`, including documentation-only changes,
and supports manual dispatch. Pushes to any branch retain the existing source,
asset, configuration, test and workflow path filters; README-only pushes do not
start this workflow. PRs intentionally have no path filter so required checks
cannot remain pending because a workflow was skipped.
The [GitHub workflow syntax](https://docs.github.com/en/actions/reference/workflows-and-actions/workflow-syntax)
describes these triggers. Push and PR concurrency groups include the event type,
so the two events cannot cancel one another.

The PHP 8.5 job uses Node 24 and its own disposable MySQL 8.4 service.
It installs `composer.lock` without plugins/scripts, verifies platform requirements,
and runs PHP/JavaScript/Python/shell syntax, every standalone PHP/HTTP and Node
suite, the generated browser fixtures and all SQL suites. Recovery,
activation and password-policy tests run sequentially because they rebuild the
same fixture tables. Screenshots, migrations and contribution/retention tests
use their separately guarded database names. A one-sample synthetic password
benchmark is a timing diagnostic, with no performance threshold. A separate
Apache 2.4 job tests routing, upload/script/hidden-path denials, public assets,
response headers and deny-policy delivery.

The SQL runner creates and normalizes only its ten guarded fixture databases
with `utf8mb4_unicode_ci`, matching the historical structure fixture. This also
covers databases left from an earlier local run. MySQL's server defaults are not
changed. Initial SQL tables without explicit charset/collation inherit the
fixture database default, and the schema validator compares them accordingly.
The reconciliation suite checks this prerequisite before rebuilding its fixture.

The cache fixture supplies a global `Memcached` stand-in. The workflow explicitly
disables the native extension with `:memcached`, using
[setup-php's extension controls](https://github.com/shivammathur/setup-php#extensions-optional).
Required extension names do not disable unrelated preinstalled extensions. The
PHP runner checks for a preloaded `Memcached` class before executing suites and
fails with a configuration message instead of the fixture's class-redeclaration
fatal. For local checks, use an isolated PHP test configuration with native
`memcached` disabled and the documented required extensions enabled.

Browser checks use Chrome from the
[Ubuntu 24.04 runner image](https://github.com/actions/runner-images/blob/main/images/ubuntu/Ubuntu2404-Readme.md).
They execute generated HTML and require a completed, nonzero `PASS` marker in
the resulting DOM; missing/incomplete/failed results fail the job. Fixture helper
files, intentional fatal/error workers and included assertion files are driven
by their parent suites, never executed independently. CI has read-only repository
permissions, does not persist checkout credentials and needs no repository
secrets or deployment configuration. No site setup, production migration, asset
build or deployment is performed.

For an optional local audit of the committed lockfile, including development
packages, run:

```sh
composer --no-plugins --no-scripts audit --locked --no-interaction
```

This reads the lockfile regardless of installed vendor files and reports
vulnerabilities without suppressing them.

The workflow calls [tests/ci/run.sh](ci/run.sh). With the documented runtimes
installed, its groups can also run locally from the checkout root:

```sh
bash tests/ci/run.sh lint
bash tests/ci/run.sh php
bash tests/ci/run.sh javascript
bash tests/ci/run.sh browser
bash tests/ci/run.sh apache
```

`browser` needs `google-chrome` on PATH, or an explicit executable through
`AOWOW_TEST_CHROME`. `apache` needs Docker, Python and curl; it creates a temporary
fixture, binds only loopback, waits for startup, runs assertions once, and removes
the container/tree on success or failure. `sql` needs installed Composer
packages and a **dedicated disposable** MySQL service on `127.0.0.1`; it creates
ten exact fixture databases and destructively rebuilds their tables. Never run
it against a shared/deployment server. For example, after starting the isolated
MySQL container described below:

```sh
AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33060 bash tests/ci/run.sh sql
```

Add new suite entrypoints to the appropriate runner group; do not glob-execute
all PHP files, since several are deliberate fixture workers. All checks use
synthetic data. Successful CI does not establish full-site browser, FPM/proxy,
mail delivery, historical storage, production grants or deployment acceptance.

These tests exercise the A01 fix without an application database, credentials,
Composer packages, or a web server. Use PHP ≥ 8.4 and Node.js ≥ 18 from the
repository root:

```sh
php tests/security-json.php
php tests/security-json.php --fixtures | node tests/security-json.mjs
```

The PHP checks use the real JSON/JavaScript serializers, community readers,
response serializer, and page template with synthetic DB rows. They verify
that dollar-prefixed text and HTML script delimiters remain data, while explicit
callbacks, locale references, tabs, numeric-looking strings, and profiler values
retain their expected behavior. The JavaScript runner independently executes the
generated scripts with small frontend fixtures and checks their values and an
execution marker.

To check HTML parsing and script execution in a browser, generate a standalone
fixture and open it in a browser. Its result must report `PASS`:

```sh
php tests/security-json.php --fixtures | node tests/security-json.mjs --browser > /tmp/aowow-security-json.html
```

The fixtures test serialization boundaries. They do not boot the complete site,
exercise real account submissions, rebuild production assets, or validate the
full frontend. Complete those checks in restricted staging before deployment.

For A02 guide output checks, run:

```sh
php tests/security-guide-editor.php
php tests/security-guide-editor.php --browser > /tmp/aowow-security-guide-editor.html
```

Open the generated HTML in a browser; its result must report `PASS`. These checks
render the real editor, guide, and changelog templates with synthetic response
properties and database fixtures. They cover author/staff rendering branches,
error redisplay, quoted attributes, closing textarea tags, entities, Unicode,
leading newlines, and adjacent headings/changelog messages. Guide and changelog
responses use their real generation paths and English localization; surrounding
page bricks and unrelated metadata assembly are omitted. The actual preview
function receives the textarea value, with a fixture markup renderer. This does
not verify authentication, persistence, or the complete frontend; test real
author/staff submissions and previews in restricted staging.

For A03 request protection and compatibility checks, run:

```sh
php tests/security-csrf.php
php tests/security-csrf.php --http
php tests/security-csrf.php --browser > /tmp/aowow-security-csrf.html
```

The HTTP checks start a temporary PHP server on loopback and exercise real
configuration, favorites, confirmation, and email-change handlers with fixture
users/database reads and session-backed mutation counters. They check rejected
requests, protected requests, password reauthentication, and token rotation.
The browser fixture executes the real jQuery, legacy Ajax, and CSRF transport
against recording network/form implementations. It checks query selectors,
POST bodies, native forms, upload transports, cancelled confirmations, and
cross-origin token isolation. The generated page must report `PASS`. Complete
real account, database, mail, upload, and frontend checks in restricted staging.

Deploy `static/js/csrf.js` with the PHP changes. Existing command selectors stay
in the query string; mutation requests now use POST and carry `csrfToken` in the
form body or `X-CSRF-Token` in the header. Old pages and old-session tokens must
be reloaded. Set `HOST_URL` to the application's browser origin, including the
correct scheme and nondefault port, for Origin/Referer checks.

For A04 token generation checks, run:

```sh
php tests/security-tokens.php
```

The checks exercise real `Util::createHash` calls, existing account/upload
formats, independence from `mt_srand`, and an injected CSPRNG failure. Existing
pending tokens retain their previous security characteristics; expire or
reissue tokens issued before this fix before public rollout. Token storage,
atomic consumption, expiry, and session revocation need separate acceptance.


For A06 error logging checks, run:

```sh
php tests/security-error-log.php
```

The suite starts isolated PHP subprocesses with synthetic signup/change/reset/
email request shapes. It exercises the real warning, exception and fatal
handlers, config, DB error/profiler callbacks, staff notes and CLI/fallback output.
The DB transport and error response are fixtures. It verifies that request data
is unchanged and secrets do not enter diagnostics, even with exception arguments
enabled, DEBUG zero, missing DB, failed log writes and attempted INI overrides.
Do not run `security-error-log-fixture.php` or `security-error-log-fatal.php`
directly; they intentionally raise errors and are driven by the suite.

Error records now retain metadata only. SQL profiling retains operations and
timings; arbitrary error text, request values and SQL literals are intentionally
omitted. Enforce `display_errors=Off`, `display_startup_errors=Off` and
`log_errors=Off` in effective PHP-FPM settings to cover failures before bootstrap;
explicit safe fallback logging still works. Verify web-server/proxy logs do not
record token-bearing query strings, bodies or credentials. Keep production
`DEBUG=0`, since debug mail previews still contain full messages/tokens. This
suite does not purge old errors/session notes/logs/backups or rotate previously
exposed credentials; complete those steps and real account-flow acceptance in
restricted staging before deployment.


For A07 password recovery/session checks, use PHP ≥ 8.4 with mysqli/mbstring and
the dependencies installed from `composer.lock`. This suite rebuilds account
fixture tables in the dedicated database `aowow_security_test_passwords`. It
requires that exact database name and a disposable MySQL instance. A loopback
fixture can be started with:

```sh
docker run --detach --rm --name aowow-password-test-db --publish 127.0.0.1:33060:3306 --tmpfs /var/lib/mysql --env MYSQL_ALLOW_EMPTY_PASSWORD=yes --env MYSQL_ROOT_HOST=% --env MYSQL_DATABASE=aowow_security_test_passwords mysql:8.4
docker exec aowow-password-test-db mysqladmin ping --silent
```

Once the fixture reports ready, run from the repository root, then remove it:

```sh
AOWOW_TEST_DATABASE=aowow_security_test_passwords AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33060 php tests/security-password-recovery.php
docker stop aowow-password-test-db
```

`AOWOW_TEST_DB_USER`/`AOWOW_TEST_DB_PASSWORD` optionally select fixture credentials.
The test uses the installed Composer autoloader by default; `AOWOW_TEST_DIBI_DIR`
can point to the pinned Dibi source checkout instead. Custom PHP builds can pass
extra child-process extension paths through `AOWOW_TEST_PHP_EXTENSIONS`
(comma-separated paths). No production credentials or data are needed.

The suite uses the real shared policy, bcrypt, recovery transaction, Dibi SQL,
shipped InnoDB schema, account handler methods and PHP session/authentication
methods. Config and request properties are fixtures. Independent child DB
connections verify competing resets/confirmations, expiry after a lock wait,
rollback after a real SQL-triggered revocation failure, and a signin crossing
confirmation. Both previous browser sessions fail restoration. It also verifies
legacy local-session rejection and unchanged provider-session restoration.
Complete full HTTP/browser/mail acceptance in restricted staging.

Successful reset and confirmed password change always revoke every session,
including the current one. The account form explains this; the optional checkbox
still requests early logout of other sessions before confirmation. Deploy the
localized template and PHP changes together. Local sessions issued before
revision 58 require one fresh signin, because they lack the verified password
fingerprint. No schema migration is needed; account/session tables must be
InnoDB. Revision 61 adds the A09 policy/budget migration described below;
the no-migration statement here applies only to the original A07 fix.


For A05 client-IP checks, run:

```sh
php tests/security-client-ip.php
```

The suite exercises real User initialization and local login-attempt/ban methods
with a synthetic database transport. It tests IPv4/IPv6 and malformed peers,
conflicting environment variables, and forged client/forwarding headers. Local
HTTP servers verify that IPv4/IPv6 connection peers remain the abuse-limit keys;
IPv6 HTTP reports a skip when that loopback transport is unavailable. No real
accounts or persisted bans are used.

Revision 59 obtains client IPs only from validated `$_SERVER['REMOTE_ADDR']`.
Forwarding headers and `getenv` cannot override it. For proxy/CDN deployments,
configure explicit trusted proxy rewriting at the web server and verify the
resulting `REMOTE_ADDR`; otherwise limits/attribution intentionally use the proxy
peer. Check direct-origin access and trusted-hop handling in staging. These
checks do not validate Apache/FPM or a live proxy configuration.


For A08 activation/resend checks, use the same disposable MySQL fixture and PHP/
Dibi setup described for A07, and run from the repository root:

```sh
AOWOW_TEST_DATABASE=aowow_security_test_passwords AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33060 php tests/security-activation.php
```

This suite shares the guarded SQL/schema/session bootstrap with the recovery
suite; run the two suites sequentially because both rebuild the fixture tables.
It exercises real activation/resend/signin/signup methods, InnoDB transactions,
mail rendering and controlled lock races. The mail transport is intercepted;
no email is sent. Checks include expiry/replay, group preservation, signup
remember-me metadata, session-local prefill, new-key mail, failure rollback,
concurrent activation/resend, and stale signup reclamation.

Revision 60 clears activation authority on success. The signin link uses a
one-use, five-minute prefill in the confirming browser's session. Resend rotates
the key, renews `ACC_CREATE_SAVE_DECAY` and commits its attempt budget before
mail; mail failure leaves the new pending key/budget committed and never restores
the old key. Only the latest link remains valid. The original A08 fix needs no
schema migration; revision 61 adds the A09 budget table described below.
Verify real mailbox delivery, GET scanner visits, protected POST confirmation,
failed mail/cooldowns, InnoDB tables and full browser flows in restricted staging.


For A09 password policy and work-budget checks, use the same disposable MySQL
fixture and PHP/Dibi setup as A07/A08. Run SQL suites sequentially because each
rebuilds the guarded fixture schema. From the repository root:

```sh
AOWOW_TEST_DATABASE=aowow_security_test_passwords AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33060 php tests/security-password-policy.php
node tests/security-password-policy.mjs
php tests/benchmark-password.php 3
```

The policy suite uses real bcrypt, Dibi transactions, handler methods and shipped
InnoDB schema, with synthetic account/config/request data and intercepted mail.
It verifies boundary/Unicode/space handling, raw input callbacks, legacy short
credentials and cost-15 hashes, upward-only rehash and its session marker,
compare-and-swap races, shared peer/account limits, concurrent first reservations,
fixed windows, rollback, failed mail and migration replay/missing-table behavior.
The JavaScript suite uses the same Unicode/byte vectors with real form scripts
and UI/transport fixtures; it is not a full browser/site test. The standalone CLI
benchmark hashes/verifies a fixed synthetic password sequentially at costs 12
and 15, with 1–10 samples per cost. It reads no accounts, credentials or database
and reports only timing metadata. Run it on deployment hardware; container
results do not establish production FPM capacity. Do not load-test production.

Revision 61 requires `setup/sql/updates/1790899200_01.sql` before PHP deployment.
Apply with the deployment account and verify the exact InnoDB table and indexes;
Revision 66 adds A14 migration accounting; still verify deployment schema and grants. Runtime needs DML on
`aowow_account_password_budget`, never DDL. Fresh setup includes the table.
Deploy the PHP, templates, locale files and `static/js/password-policy.js`
together, including any separate static host/CDN. No generated asset rebuild
or production-password rewrite is needed.

New local passwords require 15 Unicode code points and at most 72 UTF-8 bytes;
all password input callbacks preserve significant spaces. Existing credentials
remain verifiable up to 4,096 bytes. New hashes use bcrypt cost 12; existing
cost-15 hashes remain unchanged at signin. Eligible weaker hashes upgrade with
a guarded write; other existing sessions require fresh signin after rehash.
Peer/account work reservations count admitted successes and failures, using
`ACC_FAILED_AUTH_COUNT` (clamped 1–100) and `ACC_FAILED_AUTH_BLOCK` (clamped
1–86,400 seconds). Known-account aliases share a budget, and peers behind NAT
share the peer budget. Slots are not refunded on success or mail failure; blocked
requests do not extend fixed windows. Provider hashing is unchanged.

Verify real HTTP/browser/mail flows, providers, legacy credentials, session
restoration, deployment grants and bounded FPM behavior in restricted staging.
Shared budgets do not replace hosting concurrency/request controls.

## Private screenshot and upload preview (A10)

For A10 private-upload checks, run from the repository root with PHP ≥ 8.4,
GD with JPEG support, and Node:

```sh
php tests/security-private-uploads.php
node tests/security-private-uploads.mjs
```

The PHP suite creates synthetic JPEGs and temporary directories, uses actual
image writers, crop/approval and private-preview methods, and starts a loopback
PHP HTTP fixture. Account/session/request data and database operations are
fixtures; no database, email or production configuration is accessed. It tests
owner/staff authorization, browser-session crop ownership, expiry/cap limits,
path/symlink confinement, JPEG headers, missing/malformed requests, HEAD and
conditional HTTP behavior. The Node suite renders the real moderation list
using a small DOM fixture and verifies pending/deleted versus approved/sticky
image links. These do not establish full browser or application acceptance.

For actual Apache denial checks, use Python ≥ 3.10 and a disposable Apache 2.4
container. This fixture contains only synthetic sentinel files and serves no
PHP code or account data. The temporary directory must be empty and use the
shown prefix. Choose an unused loopback port if 18080 is occupied:

```sh
fixture_root="$(mktemp -d /tmp/aowow-private-uploads-apache-XXXXXX)"
python3 tests/security-private-uploads-apache.py --prepare "$fixture_root"
docker run --detach --rm --name aowow-upload-apache-test --publish 127.0.0.1:18080:8080 --read-only --cap-drop ALL --security-opt no-new-privileges --user 65534:65534 --tmpfs /tmp:rw,nosuid,nodev --volume "$fixture_root:/fixture:ro" --entrypoint httpd httpd:2.4 -f /fixture/httpd.conf -DFOREGROUND
python3 tests/security-private-uploads-apache.py --check http://127.0.0.1:18080
docker stop aowow-upload-apache-test
rm -r -- "$fixture_root"
```

Run the check after Apache has started. It copies all three `.htaccess` files
and loads `mod_headers`. It covers pending/temp uploads, script-like filenames,
hidden files/directories, encoded paths, PATH_INFO, GET/HEAD/POST routing, query
compatibility, response headers, script/style MIME types and range requests for
extensionless sounds. Public assets are tested at root, subdirectory,
separate-static-host and separate-upload-host layouts, with an inherited PHP
handler overridden by the assets' static handler. The default configuration uses
`AllowOverride Options FileInfo`, avoiding new AuthConfig/Indexes requirements.
Preparation also accepts `--allow-override All`, `--multiviews` and
`--cgi-entrypoint` to check full override permissions, inherited filename
negotiation and execution of a synthetic shell CGI entrypoint. The CI runner
checks all eight combinations. It checks A16's explicit deny
`crossdomain.xml` in those layouts; the policy must be served at the origin root
to act as a master policy. The PHP stream test and Apache policy test are
separate fixtures; neither runs the complete deployed Apache/PHP application.

Revision 62 needs no schema migration or file move. Deploy the application and
moderator JavaScript plus all three `.htaccess` files on every relevant asset host;
verify effective override/rewrite settings or equivalent server rules. Purge
historically cached pending/temp responses and verify real cropper, session,
moderator and approval flows in restricted staging. Crop stages created before
deployment, after logout, expired after one day or evicted beyond 100 session
entries require reupload. Existing pending database records remain accessible
to their owner/staff. A11 addresses completion replay below; storage retention
remains A15.

For A11 screenshot completion checks, use PHP ≥ 8.4 with mysqli and GD/JPEG plus
the pinned Composer dependencies. This suite rebuilds only account, screenshot
and completion-claim tables in the dedicated disposable database
`aowow_security_test_screenshots`; it requires that exact name. A loopback MySQL
fixture can be started with:

```sh
docker run --detach --rm --name aowow-screenshot-test-db --publish 127.0.0.1:33061:3306 --tmpfs /var/lib/mysql --env MYSQL_ALLOW_EMPTY_PASSWORD=yes --env MYSQL_ROOT_HOST=% --env MYSQL_DATABASE=aowow_security_test_screenshots mysql:8.4
docker exec aowow-screenshot-test-db mysqladmin ping --silent
```

After MySQL reports ready, run from the repository root, then remove the fixture:

```sh
AOWOW_TEST_DATABASE=aowow_security_test_screenshots AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33061 php tests/security-screenshot-completion.php
docker stop aowow-screenshot-test-db
```

The optional Dibi directory, fixture credentials and child-process extension
variables described for A07 also apply. No production credentials, configuration
or files are needed. The suite creates synthetic JPEGs and temporary files,
uses the shipped InnoDB schema and migration, runs real completion/crop response
methods, and starts independent SQL workers plus a loopback PHP HTTP fixture.
It verifies replay/concurrency, permanent-deletion replay, lock-wait expiry,
post-staging bans, session/target ownership, coordinates, transactional failures,
partial-image cleanup, uncertain commits and bounded expired-claim cleanup.
HTTP checks exercise real filtering, method/CSRF checks and response redirects.
Config/localization, target validation and identity/session transport are
fixtures; no full site boot, browser crop UI or actual account restoration is
exercised. Temporary images, workers and the HTTP server are cleaned up.

Revision 63 requires `setup/sql/updates/1790985600_01.sql` before PHP deployment.
Verify the exact claim-table primary/expiry indexes and InnoDB on both screenshot
tables with the deployment account; updater exit status alone is insufficient.
Runtime needs DML on `aowow_screenshot_uploads`, never DDL. Fresh setup includes
the table; existing screenshots/files remain compatible. Deploy completion,
crop and private-upload PHP together, retaining A10's staging access denials.
Unexpired claims must be preserved alongside session/stage state. Successful
completion consumes both staging files/session authority; confirmed pre-commit
failures permit retry. An uncertain commit conservatively retains pending bytes;
its claim prevents a duplicate if the database committed. Orphan reconciliation
and broader retention remain A15 work. Verify real upload, account restrictions,
crop/completion/retry, moderator and filesystem/grant behavior in restricted
staging.

For A12 guide upload checks, run from the repository root with PHP ≥ 8.4,
fileinfo, mbstring and GD with JPEG/PNG support, plus Node ≥ 18:

```sh
php tests/security-guide-uploads.php
node tests/security-guide-uploads.mjs
```

The PHP suite uses actual GD decoders/encoders, upload streams, request filters/
CSRF, guide response and publication methods. It creates only synthetic files in
temporary directories, starts a loopback PHP HTTP fixture, and launches two
independent publishers forced to collide on one numeric filename. No database,
mail, production configuration or real accounts are used. It covers raw-body and
multipart requests (including the legacy form without a query filename), byte/
axis/pixel boundaries, fake/corrupt images, metadata/trailing-content stripping,
transparency, actual/declared size mismatch, existing-file/symlink collisions,
partial-output/staging cleanup, configuration errors and guide restrictions.
An encoder-only noise fixture tests the encoded output cap without bypassing
the HTTP input cap. Custom PHP builds can pass child-process extensions through
`AOWOW_TEST_PHP_EXTENSIONS` as described above. The Node suite exercises actual
uploader validators, guide completion callbacks and XHR/iframe JSON parsers with
small DOM fixtures; it verifies literal names/errors and unchanged numeric
image markup links. These are not full browser or application acceptance tests.

Revision 64 requires no schema migration, generated-asset rebuild or existing
image rewrite. Deploy `includes/components/guidemgr.class.php`, the vendored
`includes/libs/qqFileUploader.class.php`, `endpoints/edit/image.php`,
`static/js/guide-editing.js` and `static/js/fileuploader.js` together, including
every static host/CDN; reload open guide editors. Retain A10's staging denials
and upload script-execution restrictions. Images are bounded to 10 MiB before
and after encoding, 4096 per axis and 12,000,000 pixels. PHP
`upload_max_filesize` must be at least `10M`, and `post_max_size` greater than
`10M` for multipart overhead (the fixture uses `12M`); verify effective FPM/
proxy/web-server limits and GD capabilities. Verify writable temporary/image
directories, exclusive file creation and resource behavior in restricted staging.
New numeric IDs are random and exactly representable by JavaScript; previous
URLs remain valid. New uploads lose original metadata/trailing containers.
Existing images are not re-encoded automatically. Historical files, interrupted
request reconciliation, aggregate quotas and broad retention remain A15 work.

For A13 expression, authenticated-cache and build/permission checks, run from the
repository root with PHP ≥ 8.4, mbstring, SimpleXML, zlib, process/stream functions
and an unprivileged OS account:

```sh
php tests/security-expressions.php
php tests/security-cache.php
php tests/security-builds.php
```

No Composer, MySQL, production configuration/accounts, real Memcached service,
mail or actual generated assets are needed. Each suite cleans its temporary
files/processes. The native `memcached` extension must be disabled in the test
PHP configuration because the cache suite supplies its own writer class.
The cache suite binds a synthetic raw-protocol worker to
loopback port 11211 inside its isolated test environment; do not run it beside
a production cache server. It exercises real TrCache/envelopes and PageTemplate/
Tabs/Listview/LocString/markup serialization and hooks. PECL writes are stubbed;
reads use real local sockets. The expression suite uses actual config reset,
spell evaluation/modifiers and Filter comparison methods with synthetic DB/
localization; it parses all 48 numeric defaults from shipped initial data. The
build suite verifies real PHP argv/cwd/probing, output/timeout handling and actual
config/weight callers while replacing only the dataset entrypoint with a small
synthetic script. Request/identity preconditions and DB persistence are fixtures.
Filesystem checks cover unchanged existing modes, private config/cache modes,
new public modes, destination symlinks and updating an approved file beneath an
immutable parent. Root bypasses the parent-writability checks; use an ordinary
OS identity to exercise them. Full site boot, world-tooltip corpus, real asset
generation, PECL/server integration, FPM and Windows remain staging acceptance.

Revision 65 needs no SQL migration or static JavaScript deployment. Deploy the
PHP changes together, including the three new components and setup file helpers.
Provision `config/security.php` from `setup/security.php.example` with a unique
32-byte random key as 64 hex characters; protect the file and its parent from
PHP-FPM/other-site writes and HTTP access. Missing/invalid keys disable response
caching while pages still generate. Keep keys per-installation and out of Git.
Older unsigned response caches are rejected; key rotation/revision changes cause
cache misses without changing sessions. Private cache files/directories use
0600/0700; existing directory permissions are preserved and require inspection.

Verify the absolute CLI path (`PHP_BINDIR/php` by default or `AOWOW_PHP_CLI`), PHP
≥ 8.4 and actual required extensions/INI, shell-free process launch, local text-
protocol Memcached reads and write/fallback/refresh behavior if enabled. New
public assets/directories use 0644/0755 and existing permissions are preserved;
reconcile previously permissive modes and grant only intended generated targets.
The DB configurator writes credentials with at most 0640: provision the private
PHP/deployment group or equivalent read access. Precreate approved root files
such as robots.txt so the checkout parent can remain immutable. Keep PHP/config/
interpreter and other sites immutable/inaccessible to the site's FPM identity,
and prove read-only world grants. Verify actual reset/rebuild/template/tooltip
flows in restricted staging. A14 is covered by the separate real SQL/CLI suite
below; A15 quotas/retention, writable-browser-asset persistence and optional
profiling boundaries are not closed by these synthetic checks.


## Legacy database upgrade compatibility

Run the real legacy upgrade only against an isolated disposable fixture named
`aowow_security_test_legacy`, using PHP 8.5, MySQLi, the normal CLI extensions,
process functions and locked Composer dependencies. The fixture server uses an
empty-password root account on `127.0.0.1`. This test drops all tables in that
exact database; never use an application database or a shared server.

```sh
AOWOW_TEST_DATABASE=aowow_security_test_legacy \
AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33062 \
php tests/legacy-updates.php
```

The SQL CI group creates this database and runs the suite automatically. Historical
DDL and shipped configuration are preserved in
`fixtures/legacy-1711739612.sql`, with upstream provenance in its header. The test
seeds the exact `1711739612 / 1 / power / NULL` marker and synthetic community
records, then invokes the real `aowow --update` entrypoint, kernel, configuration
loader, updater and sync. It applies all 53 later archived migrations and the
entire current series, checking ordering, boundaries, checksums and durable
completion. MySQL 8.4's restriction on the historical nonunique foreign key is
relaxed only in the disposable fixture-restoration session; update connections
retain their normal settings.

Coverage includes MyISAM conversion and existing InnoDB metadata, configuration
without `default`, migrated configuration available to generators, initialized
locale/data paths at generator construction, the complete real registry and
resolution of every queued migration task to a shipped generator, current
databases, partial SQL and edited-file replay refusal, configuration reload
failure, actual process interruption, competing commands, generator failures and
completion/retry accounting. Community checks retain representative account
identity/password hashes, comments, custom articles, screenshot/video ownership
and long Unicode captions, favorites, preferences and upload references/bytes.
The full corpus also exercises the corrected hunter refresh and MySQL-compatible
index migrations.

Spell compatibility checks use the shipped Wrath DBC schema and the real spell
generator projection/positional insert. They reproduce legacy NULL rejection,
verify all 24 nullable localized text columns after migration, preserve spell
text exceeding TEXT capacity and custom larger widths/collations, and insert
valid empty/unavailable localized strings successfully. The migration queues
repair generation even when earlier SQL tasks were already acknowledged.

Account preflight regressions cover duplicate nonempty emails and display names,
case/accent/trailing-space collisions under the legacy collation, both metadata
engines, account-value redaction, unchanged accounts/community rows, no migration
progress or task acknowledgement, retained maintenance, and multiple blank email
addresses successfully becoming NULL through the real account migration.

Only generator data production is substituted; their completion and lock checks
remain in the real dispatcher/sync. This does not validate an actual restored
production database, real world data, client extraction, all possible community
content, or hosting behavior. Use the [single-command rehearsal workflow](../docs/changelog.md#legacy-database-upgrades)
for those acceptance checks.

## SQL update and CLI failure accounting (A14)

Run from the checkout root with PHP ≥ 8.4, mbstring, mysqli, process functions and
Composer/Dibi installed. Use only an isolated disposable MySQL database named
`aowow_security_test_updates`, with an empty-password root fixture account. The
suite drops/recreates all tables in that exact database. It reads no runtime
configuration, world data, production accounts or credentials. Do not point it
at a shared database/server or run it with production credentials.

```sh
AOWOW_TEST_DATABASE=aowow_security_test_updates \
AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33062 \
php tests/security-updates.php
```

Criteria migration checks widen all six localized name columns, retain existing
rows and pending SQL/build work, store long Unicode names without truncation,
and prevent repeated regeneration requests. Fresh-install checks verify the
widened schema and retained pending `globaljs` build.

Item-category regression checks execute the actual generator normalization SQL
and its constant bindings against native bags, arrows, bullets and quivers,
including specialty-bag subclasses and both quiver inventory slots. Ordinary
equipment and miscellaneous held items retain their intended classifications.
The same fixture runs the real custom-data applier and verifies migration
`1792742400_02.sql` queues `items stats`, preserves existing SQL/build tasks and
custom data, and avoids scheduling the work again on journal replay. It does
not run the full world/client import against this synthetic schema.

Festival-guide checks import the real bundled article/guide seeds and audit all
nine guide/body associations and their event links. Legacy fixtures cover the
swapped Children's Week/Midsummer articles, original and customized bodies,
pending revisions, three native URL forms, unrelated articles and longer IDs.
The upgrade uses a deliberately different imported Lunar event ID, preserves
guide metadata and pending work, and schedules related-reference rebuilding once.

Help upgrade checks compare migrated markup, talent, stat-help, tooltip, About,
FAQ and What's New articles with the real fresh seed and preserve custom text, changed permissions,
translations, other revisions, unrelated articles and pending setup work.
Targeted content corrections retain surrounding custom text. Separate
fixtures cover removal of forum entries from the four bundled error-page
translations while preserving other revisions, custom pages and translations.
The legacy article fixtures contain the bundled English help before migration
`1792742400_04.sql`; the About, FAQ and What's New fixtures record the original
placeholders before `1792742400_05.sql`. These replacements preserve complete
editorial overrides.

An isolated MySQL 8.4 fixture was exercised with PHP 8.5.10 and Dibi 5.1.1. Tests
use real SQL/DDL/transactions, triggers for statement/accounting/persistence
failure, independent CLI processes, server named locks and a hard-killed updater.
They parse all shipped top-level migrations without applying the game-data
corpus. Actual entrypoint/dispatcher/updater/sync code runs against synthetic
generators/configuration. Coverage includes zero-affected queries, delimiters,
EOF, exact filenames and part-zero markers, partial DDL persistence, journal
replay prevention, atomic version/journal completion and uncertain commit
acknowledgement, malformed metadata, maintenance verification, connection timer
retention, concurrent exclusion, pending work, help, initialization, verification
and follow-up statuses. Missing-extension checks deliberately stub extension
availability before the real kernel can read runtime configuration.
Failed SQL/build queries whose exceptions are swallowed by the runtime wrapper
still produce a nonzero CLI status, retain maintenance and pending work, skip
dependent builds after SQL failure, and permit a generator-only retry.

For a library-only test installation, `AOWOW_TEST_DIBI_DIR` may point to unpacked
Dibi source. `AOWOW_TEST_MYSQLI_EXTENSION` optionally passes an absolute mysqli
module path to child PHP processes when the fixture loads it with `php -d
extension=...`; ordinary PHP installations do not need either variable.

Revision 66 introduces `sql_update_journal` without a dated migration: it must
exist before any new migration SQL can execute. Fresh schema includes it; the
updater bootstraps a missing journal with deployment CREATE privilege. A schema
owner can pre-provision its exact definition from `setup/sql/01-db_structure.sql`
or `SqlUpdate::JOURNAL_DDL`; existing journals need no CLI CREATE. Journal and
version tables require InnoDB; exactly one version row is required. Deployment
needs journal SELECT/INSERT/UPDATE, version SELECT/UPDATE and the actual migration/
generator grants. FPM needs no new journal or DDL grants; keep deployment
credentials out of runtime config. Deploy all PHP/CLI changes together and test
actual upgrades, pending generators, maintenance and restoration in restricted
staging. MySQL fixture results do not establish MariaDB, full corpus, production
or host acceptance.

On a failed/interrupted migration, retain maintenance and inspect the running
journal, checksum, acknowledged progress and actual schema/data. Earlier SQL may
already be committed; restore a consistent backup or reconcile an audited recovery
on a disposable copy. Never clear a running record or advance a version simply
to retry. A migration completed before a follow-up-only failure is skipped on the
next update; pending generation remains. Successful retry preserves maintenance
if it was already enabled, so lift it only after site acceptance. See
[the review](../docs/aowow-security-review.md#a14--migration-failure-accounting)
for recovery and deployment boundaries.


## Outbound calls, contribution limits and retention (A15)

Retention tests create an inaccessible cache descendant when filesystem
permissions are enforced. The file suite covers preview/apply failures; the real
CLI/SQL suite checks safe diagnostics, unchanged persistent cursors and released
locks in preview, apply and debug modes. Run as an unprivileged user or without
filesystem override capabilities to exercise these permission checks.

Run from the checkout root using PHP ≥ 8.4 with cURL, mbstring, OpenSSL and process
functions, and Node.js ≥ 18. The video test also needs the `openssl` executable
to create a disposable certificate. It maps only the fixed YouTube origin to
a loopback TLS fixture; it makes no public YouTube requests.

```sh
php tests/security-video.php
php tests/security-retention.php
node tests/security-community.mjs
php tests/security-community-pages.php
php tests/security-community-pages.php --fixtures | node tests/security-community.mjs --pages
php tests/security-private-uploads.php
php tests/security-guide-uploads.php
```

The existing image suites require GD/JPEG/PNG and exercise denied contribution
budgets before screenshot/avatar processing and both guide upload transports.
Video checks use real cURL/TLS for timeouts, certificate validation, redirect
rejection, bounded bodies/headers, malformed schemas and existing URL formats.
File checks create only synthetic temporary trees, covering preview, expiry,
fresh/published/pending/unknown files, links/hardlinks, protected roots, streaming
cursors past 1,000 entries, cache collisions/capacity/locking, staged videos and
the per-request diagnostic cap. The JS fixture executes the actual reply merge,
incremental loader and missing-reply highlight branch with synthetic UI/network
objects. Rendered paging links verify escaping and previous/next boundaries;
their actual inline scripts verify legacy anchors and redirect-loop avoidance.
These fixtures do not establish full browser acceptance.

For SQL checks use only an isolated disposable MySQL database named
`aowow_security_test_resources`, with an empty-password root fixture account.
The suite drops/recreates all tables in that exact database. It reads no runtime
configuration, world data, real accounts or credentials. Never use a shared
database/server or production credentials. Composer/Dibi and mysqli are required.

```sh
AOWOW_TEST_DATABASE=aowow_security_test_resources \
AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33063 \
php tests/security-contributions.php
```

Optional `AOWOW_TEST_DIBI_DIR` and `AOWOW_TEST_MYSQLI_EXTENSION` work as described
for A14. Real InnoDB transactions, triggers and independent workers check daily
and permanent account/global budgets, expired windows, failed SQL and uncertain
commit acknowledgements. Actual comment/reply joins check page boundaries,
visibility, tied timestamps, offsets and focused anchors. The actual migration
and CLI entrypoint/dispatcher/pruner run against synthetic configuration and a
temporary checkout, checking preview/apply status, private cursor state and
concurrent migration/cleanup exclusion. These MySQL 8.4 / PHP 8.5.10 / Dibi 5.1.1
checks do not establish MariaDB, live YouTube, production, scheduler, historical
storage, volume/database capacity, mail queue, FPM or complete UI acceptance.

Content-report SQL coverage uses a separate, explicitly named disposable
`aowow_security_test_reports` database. The suite drops every table in that
database, loads the reference account/content/report/budget structures, and
supplies synthetic identities and content. It does not load runtime configuration.
Use an isolated empty-password root MySQL fixture, never a shared application
server or production credentials:

```sh
AOWOW_TEST_DATABASE=aowow_security_test_reports \
AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33063 \
php tests/security-reports.php
```

This suite runs real report and contact-response methods for anonymous,
unactivated, banned and active accounts; target visibility and author-role rules;
UTF-8 metadata widths; account, canonical peer-IP, global and retained-byte
allowances; expired windows; changed-URL/reason duplicates; failed budget,
duplicate lookup and insert operations; and lost commit acknowledgments.
Independent workers exercise simultaneous duplicate submissions and the final
account quota slot. Snapshots verify existing community rows and historical
reports are preserved. Character target tests use a minimal profile-table subset;
the full profiler schema is covered by the schema gates. General feedback remains
anonymous and retains its optional CAPTCHA checks. Actual generated ContactTool
JavaScript verifies guest sign-in redirects and denies stale anonymous report
submissions. The suite is included in `bash tests/ci/run.sh sql`; JavaScript
checks run in the usual JavaScript gate. No new SQL migration is needed for the
report policy itself.

Apply [1791000000_01.sql](../setup/sql/updates/1791000000_01.sql) and rebuild the
requested `globaljs` assets before accepting the PHP/template rollout. Runtime
needs budget DML without DDL; cleanup needs DELETE on `errors`,
`account_password_budget`, `screenshot_uploads` and expiring `contribution_budget`
rows. Keep the schema InnoDB. Run preview before scheduling repeated apply
batches, preserve permanent counters, and review existing storage separately.
See [A15](../docs/aowow-security-review.md#a15--outbound-calls-quotas-and-retention).


## General feedback admission and storage (R03)

Run the dedicated SQL fixture with PHP 8.5, mysqli, Composer/Dibi, mbstring, cURL
and process functions. It drops every table in the exact disposable database
`aowow_security_test_feedback` on `127.0.0.1`; it never reads application
configuration. Use an isolated empty-password root fixture, never a shared or
production database:

```sh
AOWOW_TEST_DATABASE=aowow_security_test_feedback \
AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33063 \
php tests/security-feedback.php
```

The suite executes the actual Report, contact responder, feedback budget,
Turnstile and verification-budget components. The external provider is
intercepted; separate SQL connections during verification prove both admission
charges are durable and their locks released. Coverage includes anonymous and
signed-in feedback, CAPTCHA on/off, changed URL/reason/subject/identity, local
field rejection, shared canonical peer keys, window expiry, provider failures,
permanent record/byte boundaries, first-use historical accounting and a full
inbox scanned once. It exercises missing schema/partial ledgers, SQL failure,
uncertain commit acknowledgments, hard worker interruption, concurrent final
peer/global/key/storage slots and duplicate submissions. Existing pruning retains
reports and permanent charges, and snapshots preserve representative community
rows and old general/content reports. Actual endpoint errors remain localized
without warning/maintenance side effects.

The normal SQL gate includes this fixture and the existing content-report and
verification suites. The PHP TLS/form fixture uses a feedback-service sentinel
for transport checks; actual service enforcement is tested here. Browser tests
retain the real ContactTool behavior. These are synthetic fixture results, not
production/Cloudflare/FPM/proxy/MariaDB/load acceptance. Deploy all PHP components
together and preserve the permanent counters; see
[feedback policy and rollout](../docs/changelog.md#general-feedback-budgets-revision-72).

## CAPTCHA verification admission (R01)

The existing `php tests/security-turnstile.php` suite uses a disposable loopback
TLS provider and a reservation spy. It checks token/action/hostname authority,
TLS and response deadlines, and budget-denied calls through all six actual form
handlers. No provider request or account/mail/report action is allowed after
admission fails. Disabled forms and locally malformed input make no budget call.

The separate SQL suite loads the actual Turnstile and budget components against
an isolated MySQL fixture. It drops every table in the exact disposable
`aowow_security_test_turnstile` database on `127.0.0.1`, without reading runtime
configuration. Use only an isolated empty-password root fixture, never production
or a shared application database:

```sh
AOWOW_TEST_DATABASE=aowow_security_test_turnstile \
AOWOW_TEST_DB_HOST=127.0.0.1 AOWOW_TEST_DB_PORT=33063 \
php tests/security-turnstile-budget.php
```

PHP 8.5, mysqli, Composer/Dibi, mbstring, cURL and process functions are required.
Provider execution is intercepted; no real keys, Cloudflare requests or accounts
are used. A second SQL connection during provider initialization proves database
locks were released before verification. The fixture covers repeated invalid
tokens and shared action quotas; canonical IPv6/mapped IPv4 keys; global/peer
expiry and legitimate retries; provider failures; missing SQL schema, SQL failure
and uncertain commits; hard process interruption before/after commit; independent
workers competing for the final peer/global/key slot; the hard key cap and bounded
online reclamation; existing `--prune` compatibility; and preservation of unrelated
contribution/permanent storage reservations. The usual PHP and SQL CI gates
include both suites. Fixtures do not establish live Cloudflare/PHP-FPM/proxy,
MariaDB, production throughput or mail delivery acceptance.

## Redirects and operator administration (A16)

Run from the checkout root using PHP ≥ 8.4 with mbstring, SimpleXML and process
functions, native `phpinfo` enabled for the allowed-operator compatibility
check, and Node.js ≥ 18:

```sh
php tests/security-redirects.php
php tests/security-redirects.php --fixtures | node tests/security-redirects.mjs
php tests/security-admin-boundary.php
php tests/security-csrf.php --http
```

The first suite uses synthetic URLs/peers and the actual return-target and
operator policy classes. It covers canonical/default/nondefault origins, root
and subdirectory paths, IPv6, fixed fallbacks, off-origin and malformed URLs,
control bytes, userinfo, slash/backslash/dot/encoding ambiguities, bounded lengths,
strict exact-IP policy validation and spoofed-header/environment rejection.
The Node fixture resolves actual PHP outputs with the WHATWG URL parser to
check browser origin/authority semantics. It makes no HTTP requests and does
not establish complete browser or site acceptance. XML checks parse the deny
policy without external entities and confirm it contains no access grants.

The HTTP suite starts independent loopback PHP workers with the actual
BaseResponse, CSRF gate and locale/announcement/diagnostic/configuration
handlers. Identity, configuration/DB operations, tabs and surrounding template
rendering are synthetic; the diagnostic handler calls native PHP `phpinfo`.
It checks missing/empty/wrong/malformed operator lists, all five protected routes,
GET/HEAD, no-store headers, zero privileged work on denial, allowed ADMIN/DEV
behavior, login/role enforcement, configuration writes with POST/CSRF, and
locale/announcement redirects with absent, off-origin and legitimate Referers.
It also executes the video-delete handler with single/multiple unsigned IDs,
rejects missing or malformed IDs without writes, and checks video staff roles,
POST/CSRF tokens and same-origin requirements. Database updates are recorded by
the fixture rather than executed against a real database.
The fixture substitutes a 403 for template authentication failures; production
may redirect anonymous users to signin or render a role-denial page. Synthetic
configuration write counters do not prove deployed DB grants or UI behavior.
No runtime private configuration, real account, database or public origin is used.

The existing CSRF HTTP fixture explicitly allows its synthetic loopback operator.
Use the [Apache fixture above](#private-screenshot-and-upload-preview-a10) for
actual GET/HEAD delivery of the XML on root/subdirectory/static layouts; it does
not execute a Flash/Acrobat policy client. On the deployed site serve the deny
master policy at `/crossdomain.xml` on every application/static origin, including
subdirectory installations, and purge the old wildcard response from caches.

Revision 68 requires no new SQL migration or JavaScript build. Deploy both new
components with the responder/endpoints and XML. Add exact operator IPs to the
existing private `config/security.php` only if browser diagnostics/configuration
are needed; preserve its cache key. The default denies those five routes.
Verify actual FPM `REMOTE_ADDR`, login/roles, unlisted staff and spoofed-header
denials, POST/CSRF, no-store and proxy cache behavior. Never authorize a shared
proxy IP. Native diagnostic output remains sensitive for allowed operators.
See [install step 11](../docs/installation.md#11-restrict-diagnosticsconfiguration-and-deploy-the-legacy-deny-policy)
and [A16](../docs/aowow-security-review.md#a16--redirects-and-legacydiagnostic-exposure).

## Optional site sounds

`php tests/site-sounds.php` exercises disabled sound/list/playlist routes, generic
sound loading, item/spell/NPC/zone/race/emote sound helpers, sound searches,
sitemaps, inline metadata and preservation of NPC dialogue text. Synthetic query
spies verify that disabled helpers avoid lookups and enabled helpers reach them.
`node tests/site-sounds.mjs` executes all six localized menus and the real audio,
playlist and markup code, checking that disabled sound features attach no media
sources. The existing cache suite checks enabled/disabled cache separation; the
journaled SQL suite checks installation, existing choices and a single queued
build on disposable databases. These checks are included in the usual PHP,
JavaScript and SQL CI gates.

## Linked header image

`php tests/header-image.php` renders the real standard header and homepage with
synthetic settings, including cached templates, URL edits/toggles, safe new-tab
attributes, 468×60 dimensions, invalid URL suppression and administrator input
escaping. The SQL update and schema reconciliation suites exercise fresh seeds,
preserved operator choices, checksummed migration accounting and the normal
`--update` command on disposable databases.
The browser gate renders `php tests/header-image.php --browser` with the real CSS,
checking the 468×60 geometry, top-right alignment and separation from the logo.
The same fixture verifies that the shared header adds no extra `<h1>`, cached
item/detail/list/text templates retain one main heading, the homepage keeps its
heading, and the item page title remains visible in Chromium.

Spawn rewrite coverage runs through the existing PHP and SQL gates:
`spawn-transports.php` checks transport copies, `spawn-generation.php` exercises
batch boundaries and skipped rows, `loot-difficulties.php` covers base/difficulty
loot deduplication, and `item-setup-inputs.php` runs the item requirements loader.
`spawn-migration-sql.php` uses only `aowow_security_test_spawns` on disposable
localhost MySQL to verify the revision-80 upgrade, archive recovery, phase masks,
schema parity and actual moderator move/SmartAI queries. The previous reference
schema in `fixtures/schema-before-spawns.sql` is historical input, not a schema
to install on a current site. Deployment steps are in
[the spawn migration guide](../docs/spawn-migration.md).
