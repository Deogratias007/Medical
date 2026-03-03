-- Idempotent hardening migration (safe to re-run)
-- Review on staging before production.

ALTER DATABASE medical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medical;

ALTER TABLE docteur CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE patient CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE medicament CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE visite CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER TABLE prescription CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE visite
    MODIFY dateVisite DATE NOT NULL,
    MODIFY prix DECIMAL(10,2) NOT NULL,
    MODIFY id_docteur INT NOT NULL,
    MODIFY id_patient INT NOT NULL;

ALTER TABLE prescription
    MODIFY posologie VARCHAR(1000) NOT NULL,
    MODIFY id_visite INT NOT NULL,
    MODIFY id_medicament INT NOT NULL;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name = 'visite'
              AND index_name = 'idx_visite_docteur'
        ),
        'SELECT 1',
        'CREATE INDEX idx_visite_docteur ON visite(id_docteur)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name = 'visite'
              AND index_name = 'idx_visite_patient'
        ),
        'SELECT 1',
        'CREATE INDEX idx_visite_patient ON visite(id_patient)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name = 'prescription'
              AND index_name = 'idx_prescription_visite'
        ),
        'SELECT 1',
        'CREATE INDEX idx_prescription_visite ON prescription(id_visite)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name = 'prescription'
              AND index_name = 'idx_prescription_medicament'
        ),
        'SELECT 1',
        'CREATE INDEX idx_prescription_medicament ON prescription(id_medicament)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.table_constraints
            WHERE constraint_schema = DATABASE()
              AND table_name = 'visite'
              AND constraint_name = 'fk_visite_docteur'
        ),
        'SELECT 1',
        'ALTER TABLE visite ADD CONSTRAINT fk_visite_docteur FOREIGN KEY (id_docteur) REFERENCES docteur(id_docteur)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.table_constraints
            WHERE constraint_schema = DATABASE()
              AND table_name = 'visite'
              AND constraint_name = 'fk_visite_patient'
        ),
        'SELECT 1',
        'ALTER TABLE visite ADD CONSTRAINT fk_visite_patient FOREIGN KEY (id_patient) REFERENCES patient(id_patient)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.table_constraints
            WHERE constraint_schema = DATABASE()
              AND table_name = 'prescription'
              AND constraint_name = 'fk_prescription_visite'
        ),
        'SELECT 1',
        'ALTER TABLE prescription ADD CONSTRAINT fk_prescription_visite FOREIGN KEY (id_visite) REFERENCES visite(id_visite)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql := (
    SELECT IF(
        EXISTS(
            SELECT 1
            FROM information_schema.table_constraints
            WHERE constraint_schema = DATABASE()
              AND table_name = 'prescription'
              AND constraint_name = 'fk_prescription_medicament'
        ),
        'SELECT 1',
        'ALTER TABLE prescription ADD CONSTRAINT fk_prescription_medicament FOREIGN KEY (id_medicament) REFERENCES medicament(id_medicament)'
    )
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
