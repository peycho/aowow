-- Item metadata moved from optional sounds generation to items.
UPDATE `aowow_dbversion` SET `sql` = CONCAT(IFNULL(`sql`, ''), ' items');

-- Historical upgrades can still queue the retired DBC-copy generator.
-- Its positional data is now produced by spawns (already queued above).
UPDATE `aowow_dbversion` SET `sql` = TRIM(REPLACE(CONCAT(' ', IFNULL(`sql`, ''), ' '), ' soundemitters ', ' '));
