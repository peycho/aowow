-- Run after the first successful per-type spawn generation, with the site in maintenance.
-- Restore only uniquely mapped legacy teleporter destinations. Keep the archive.
-- Existing active overrides always win; running this again does not overwrite them.
INSERT INTO `aowow_spawns_override` (`type`, `typeGuid`, `areaId`, `floor`, `revision`)
SELECT old.`type`, candidates.`guid`, old.`areaId`, old.`floor`, old.`revision`
FROM `aowow_spawns_override_DEPRECATED` old
JOIN (
    SELECT `typeId`, MIN(`guid`) AS `guid`
    FROM `aowow_areatrigger_spawns`
    WHERE (`flags` & 1) = 1 AND `guid` < 0
    GROUP BY `typeId`
    HAVING COUNT(*) = 1
) candidates ON candidates.`typeId` = ABS(old.`typeGuid`)
LEFT JOIN `aowow_spawns_override` active
    ON active.`type` = old.`type` AND active.`typeGuid` = candidates.`guid`
WHERE old.`type` = 503 AND old.`typeGuid` < 0 AND active.`typeGuid` IS NULL;

-- Inspect every archived record, including those requiring a manual choice.
SELECT old.`type`, old.`typeGuid` AS `oldGuid`, old.`areaId`, old.`floor`,
       candidates.`n` AS `destinations`, candidates.`guid` AS `uniqueCandidate`,
       CASE
           WHEN old.`type` <> 503 THEN 'manual mapping required'
           WHEN candidates.`n` IS NULL THEN 'unmatched'
           WHEN candidates.`n` <> 1 THEN 'ambiguous'
           WHEN active.`typeGuid` IS NULL THEN 'not restored'
           WHEN active.`areaId` = old.`areaId` AND active.`floor` = old.`floor` THEN 'restored'
           ELSE 'active override conflict'
       END AS `status`
FROM `aowow_spawns_override_DEPRECATED` old
LEFT JOIN (
    SELECT `typeId`, COUNT(*) AS `n`, IF(COUNT(*) = 1, MIN(`guid`), NULL) AS `guid`
    FROM `aowow_areatrigger_spawns`
    WHERE (`flags` & 1) = 1 AND `guid` < 0
    GROUP BY `typeId`
) candidates ON old.`type` = 503 AND candidates.`typeId` = ABS(old.`typeGuid`)
LEFT JOIN `aowow_spawns_override` active
    ON active.`type` = old.`type` AND active.`typeGuid` = candidates.`guid`
ORDER BY old.`type`, old.`typeGuid`;
