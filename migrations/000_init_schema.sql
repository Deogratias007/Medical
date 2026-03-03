-- Initial database bootstrap (idempotent)

CREATE DATABASE IF NOT EXISTS medical
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE medical;

CREATE TABLE IF NOT EXISTS docteur (
    id_docteur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    prenom VARCHAR(120) NOT NULL,
    specialite VARCHAR(120) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS patient (
    id_patient INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    prenom VARCHAR(120) NOT NULL,
    telephone VARCHAR(30) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS medicament (
    id_medicament INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(160) NOT NULL,
    forme VARCHAR(80) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS visite (
    id_visite INT AUTO_INCREMENT PRIMARY KEY,
    dateVisite DATE NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    id_docteur INT NOT NULL,
    id_patient INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS prescription (
    id_prescription INT AUTO_INCREMENT PRIMARY KEY,
    posologie VARCHAR(1000) NOT NULL,
    id_visite INT NOT NULL,
    id_medicament INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed demo data only when tables are empty
INSERT INTO docteur (nom, prenom, specialite)
SELECT 'Diallo', 'Moussa', 'Generaliste'
WHERE NOT EXISTS (SELECT 1 FROM docteur LIMIT 1);

INSERT INTO docteur (nom, prenom, specialite)
SELECT 'Nguyen', 'Linh', 'Pediatrie'
WHERE (SELECT COUNT(*) FROM docteur) = 1;

INSERT INTO patient (nom, prenom, telephone)
SELECT 'Traore', 'Aminata', '0700000001'
WHERE NOT EXISTS (SELECT 1 FROM patient LIMIT 1);

INSERT INTO patient (nom, prenom, telephone)
SELECT 'Koffi', 'Jean', '0700000002'
WHERE (SELECT COUNT(*) FROM patient) = 1;

INSERT INTO medicament (nom, forme)
SELECT 'Paracetamol', 'Comprime'
WHERE NOT EXISTS (SELECT 1 FROM medicament LIMIT 1);

INSERT INTO medicament (nom, forme)
SELECT 'Amoxicilline', 'Gellule'
WHERE (SELECT COUNT(*) FROM medicament) = 1;

INSERT INTO visite (dateVisite, prix, id_docteur, id_patient)
SELECT CURDATE(), 5000, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM visite LIMIT 1)
  AND EXISTS (SELECT 1 FROM docteur WHERE id_docteur = 1)
  AND EXISTS (SELECT 1 FROM patient WHERE id_patient = 1);

INSERT INTO prescription (posologie, id_visite, id_medicament)
SELECT '1 comprime matin et soir pendant 5 jours', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM prescription LIMIT 1)
  AND EXISTS (SELECT 1 FROM visite WHERE id_visite = 1)
  AND EXISTS (SELECT 1 FROM medicament WHERE id_medicament = 1);
