-- codatsoft/codatcars: a review flag on `cars` and `colors`, after 2026-10-18-catalogue-tables.sql.
--
-- An app that creates a catalogue row from free text (Rafik's SaveRide import, 2026-11-28, matches
-- old vehicle texts against the translations and creates a row when nothing matches) sets
-- pending_review = 1 and names itself in source. CarRead::loadCars / loadColors leave such rows out
-- unless the caller asks for them, so no other app's picker shows a row an admin has not tidied;
-- the flag is cleared when it has been merged, renamed or accepted. source is null for the original
-- catalogue. The default 0 keeps every existing read whole, so an app that has not updated the
-- package sees no change.
--
-- Run once against the schema named by codatcars.schema (in production catalog_data), as a user
-- that may ALTER it.

ALTER TABLE `cars`
    ADD COLUMN `pending_review` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = created from free text, hidden from pickers until an admin reviews it' AFTER `source_locale`,
    ADD COLUMN `source`         VARCHAR(30) DEFAULT NULL COMMENT 'Where the row came from: null = the original catalogue, else the app or import that made it' AFTER `pending_review`,
    ADD KEY `idx_cars_pending_review` (`pending_review`);

ALTER TABLE `colors`
    ADD COLUMN `pending_review` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = created from free text, hidden from pickers until an admin reviews it' AFTER `source_locale`,
    ADD COLUMN `source`         VARCHAR(30) DEFAULT NULL COMMENT 'Where the row came from: null = the original catalogue, else the app or import that made it' AFTER `pending_review`,
    ADD KEY `idx_colors_pending_review` (`pending_review`);
