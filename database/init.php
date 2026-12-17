<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('DROP TABLE IF EXISTS tracteur');
$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('DROP TABLE IF EXISTS parcelle');
$pdo->exec('DROP TABLE IF EXISTS panne');

$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
)');
$pdo->exec('CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    marque TEXT NOT NULL,
    plaque TEXT NOT NULL
)');
$pdo->exec('CREATE TABLE intervention (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_chauffeur INTEGER,
    plaque TEXT NOT NULL,
    hectart NUMBER,
    date_debut DATE,
    date_fin DATE,
    heure_debut TIME,
    heure_fin TIME,
    recette NUMBER,
    gasoil NUMBER
)');
$pdo->exec('CREATE TABLE parcelle (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    hectart NUMBER
)');
$pdo->exec('CREATE TABLE panne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    plaque TEXT NOT NULL,
    date_debut DATE,
    date_fin DATE
)');
$pdo->exec('CREATE TABLE parametre_salaire (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recette_min NUMBER NOT NULL,
    taux_inf NUMBER NOT NULL,
    taux_sup NUMBER NOT NULL,
    date_debut_effet DATE NOT NULL,
    date_fin_effet DATE
)');

$st = $pdo->prepare('INSERT INTO chauffeur (nom, prenom) VALUES (?,?)');
$st2 = $pdo->prepare('INSERT INTO tracteur (marque, plaque) VALUES (?,?)');
$st3 = $pdo->prepare('INSERT INTO intervention (id_chauffeur, plaque, hectart, date_debut, date_fin, heure_debut, heure_fin, recette, gasoil) VALUES (?,?,?,?,?,?,?,?,?)');
$st4 = $pdo->prepare('INSERT INTO parcelle (nom, hectart) VALUES (?,?)');
$st5 = $pdo->prepare('INSERT INTO panne (plaque, date_debut, date_fin) VALUES (?,?,?)');

// chauffeur
foreach ([
    ['Rakoto', 'Andry'],
    ['Rabe', 'Mialy'],
    ['Randria', 'Tiana'],
    ['Razafy', 'Hery'],
] as $row) { $st->execute($row); }
// tracteur
foreach ([
    ['Massey Ferguson', '1234 TBA'],
    ['John Deere', '5678 TBD'],
    ['New Holland', '9012 TBE'],
    ['Kubota', '3456 TBF'],
] as $row) { $st2->execute($row); }
// intervention
foreach ([
    [1, '1234 TBA', 12.50, '2026-03-15', '2026-03-15', '07:30:00', '12:00:00', 450000.00, 35.50],
    [2, '5678 TBD', 8.75,  '2026-04-10', '2026-04-11', '08:00:00', '17:30:00', 820000.00, 64.00],
    [3, '9012 TBE', 15.00, '2026-05-22', '2026-05-22', '06:45:00', '11:15:00', 380000.00, 28.25],
    [4, '3456 TBF', 6.25,  '2026-06-12', '2026-06-13', '09:00:00', '16:00:00', 690000.00, 52.80],
    [1, '5678 TBD', 10.00, '2026-07-04', '2026-07-04', '07:00:00', '13:30:00', 510000.00, 41.20],
    [2, '1234 TBA', 14.25, '2026-08-19', '2026-08-20', '08:15:00', '16:45:00', 760000.00, 58.60],
    [3, '3456 TBF', 7.50,  '2026-09-11', '2026-09-11', '06:30:00', '10:45:00', 340000.00, 24.90],
    [4, '9012 TBE', 11.80, '2026-10-27', '2026-10-28', '07:45:00', '15:15:00', 625000.00, 47.40],
] as $row) { $st3->execute($row); }
// parcelle
foreach ([
    ['Vinaninkarena', 12.50],
    ['Ambohimanarina', 8.75],
    ['Antsirabe', 15.00],
    ['Ambatolampy', 6.25],
] as $row) { $st4->execute($row); }
// panne
foreach ([
    ['1234 TBA', '2026-03-10', '2026-03-12'],
    ['5678 TBD', '2026-04-02', '2026-04-03'],
    ['9012 TBE', '2026-05-18', NULL],
    ['3456 TBF', '2026-06-05', '2026-06-07'],
] as $row) { $st5->execute($row); }

echo "Base créée : database/app.sqlite\n";