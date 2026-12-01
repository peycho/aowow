# Per-type spawn migration (revision 81)

This fork adopts Sarjuuk's spawn rewrite through `58a2d100`. Creature,
gameobject, areatrigger, sound-emitter and instance-entrance positions now have
separate tables. It also generates SmartAI/summon-group positions, transport
passengers and transport waypoints. The source and schema must be upgraded
together.

## Upgrade and verification

First rehearse on a restored copy with compatible TrinityCore 3.3.5 world data
and extracted build-12340 client files. Keep a database backup, including
`aowow_spawns_override`. Use the same extracted data path as the installation:

```sh
php8.5 aowow --datasrc="$DATA_ROOT" --update --debug
php8.5 aowow --validate-schema --debug
```

The eight new migrations are `1796083200_01.sql` through `_08.sql`. They are
renumbered imports: the deferred upstream timestamps predate our revision-80
marker and would otherwise be skipped. Existing migration files and journal
records are unchanged. The fresh-install marker includes all eight migrations.

The updater creates the per-type tables, archives old negative virtual-spawn
overrides, converts instance-entrance GUIDs to positive IDs, and queues
`spawns`, `objects`, `areatrigger`, `items` and `globaljs` without clearing any
previously queued work. The final phase-mask width is an unsigned 32-bit integer.
`items` now loads Material.dbc and ItemGroupSounds.dbc itself; `--skip-sounds`
still skips audio generation and copying.

If a generator fails, keep the deployment in maintenance, correct its reported
input problem and rerun the same update command. Inspect the migration journal
if SQL itself fails; do not lower the version or delete a running journal entry
to replay DDL. See [verified update accounting](installation.md#9-apply-updates-with-verified-migration-accounting).

Before accepting the deployment, check real NPC/object maps, transport passenger
tabs and paths, quest maps, item loot tabs and tooltips in an existing browser
session. Synthetic container tests do not replace this data rebuild and site
acceptance.

## Recover archived virtual overrides

Normal positive-GUID overrides remain active. Old negative zone overrides are
converted automatically. Other negative overrides remain in
`aowow_spawns_override_DEPRECATED`; keep this archive until every custom mapping
has been reviewed.

After the first successful spawn rebuild, enable maintenance for the recovery
window. Run [the recovery SQL](../setup/sql/spawn-override-recovery.sql) through
your normal AoWoW database client. The supplied SQL uses the standard
`aowow_` prefix; substitute your configured prefix if different.

The script matches an old teleporter override's `ABS(typeGuid)` to the new
areatrigger `typeId`. It inserts only when exactly one negative destination
exists and no active override occupies that GUID. It preserves the original
area, floor and revision and can be rerun without overwriting active mappings.
Its final report lists every archived record as restored, ambiguous, unmatched,
conflicting, or requiring manual mapping.

For an ambiguous teleporter, inspect its candidates:

```sql
SELECT guid, typeId, mapId, mapX, mapY, areaId, floor
FROM aowow_areatrigger_spawns
WHERE typeId = 1234 AND (flags & 1) = 1 AND guid < 0;
```

Replace `1234` with the reported old teleporter ID (the absolute value of the
old GUID). Choose the destination using its world map and coordinates. Other
virtual NPC/object mappings need the same manual review against their new
per-type table; their old numeric GUID alone does not identify a stable entity.
Resolve an active-override conflict explicitly instead of using `REPLACE`.

After restoring mappings, apply their positions:

```sh
php8.5 aowow --datasrc="$DATA_ROOT" --sql=spawns --debug
php8.5 aowow --validate-schema --debug
```

Verify the affected pins before ending maintenance. Retain the archive as a
reference table; dropping it is optional and is deliberately absent from the
recovery script. A later world-data change can renumber virtual GUIDs, so this
one-time recovery does not promise stable virtual identifiers across rebuilds.

If the original destructive upstream migration was already applied without an
archive, restore the old overrides from a backup first. Deleted mappings cannot
be reconstructed from the new spawn tables alone.

The upstream migration notes are available at
[Sarjuuk's migration guide](https://github.com/Sarjuuk/aowow/wiki/migrations).
