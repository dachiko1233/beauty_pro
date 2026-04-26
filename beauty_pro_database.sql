-- ============================================
--  Beauty Pro - SQL Setup Script
--  Database: pm_efthymiou
-- ============================================

-- Δημιουργία Πίνακα Users
CREATE TABLE IF NOT EXISTS Users (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL
);

-- Δημιουργία Πίνακα Perioxes
CREATE TABLE IF NOT EXISTS Perioxes (
    TK VARCHAR(10) PRIMARY KEY,
    Onoma_Perioxis VARCHAR(100) NOT NULL,
    Dieythinsi VARCHAR(200)
);

-- Δημιουργία Πίνακα Pelates
CREATE TABLE IF NOT EXISTS Pelates (
    ID_Pelati INT AUTO_INCREMENT PRIMARY KEY,
    Onoma VARCHAR(100) NOT NULL,
    Epitheto VARCHAR(100) NOT NULL,
    Tilefono VARCHAR(20),
    Hmer_Gennisis DATE,
    Simeioseis TEXT
);

-- Δημιουργία Πίνακα Ypiresies
CREATE TABLE IF NOT EXISTS Ypiresies (
    Kodikos_Ypiresies INT AUTO_INCREMENT PRIMARY KEY,
    Titlos VARCHAR(150) NOT NULL,
    Katigoria VARCHAR(100),
    Timi DECIMAL(8,2) DEFAULT 0.00,
    Diarkeia INT DEFAULT 60
);

-- Δημιουργία Πίνακα Prosopiko
CREATE TABLE IF NOT EXISTS Prosopiko (
    ID_Prosopikoy INT AUTO_INCREMENT PRIMARY KEY,
    Onoma VARCHAR(100) NOT NULL,
    Epitheto VARCHAR(100) NOT NULL,
    Eidikotita VARCHAR(100),
    Tilefono VARCHAR(20),
    TK_Perioxis VARCHAR(10),
    FOREIGN KEY (TK_Perioxis) REFERENCES Perioxes(TK) ON DELETE SET NULL
);

-- Δημιουργία Πίνακα Rantevou
CREATE TABLE IF NOT EXISTS Rantevou (
    Kodikos_Rantevou INT AUTO_INCREMENT PRIMARY KEY,
    ID_Pelati INT NOT NULL,
    Kodikos_Ypiresies INT NOT NULL,
    ID_Prosopikoy INT NOT NULL,
    Hmerominia DATE NOT NULL,
    Wra TIME NOT NULL,
    FOREIGN KEY (ID_Pelati) REFERENCES Pelates(ID_Pelati) ON DELETE CASCADE,
    FOREIGN KEY (Kodikos_Ypiresies) REFERENCES Ypiresies(Kodikos_Ypiresies) ON DELETE CASCADE,
    FOREIGN KEY (ID_Prosopikoy) REFERENCES Prosopiko(ID_Prosopikoy) ON DELETE CASCADE
);

-- ============================================
--  ΕΙΣΑΓΩΓΗ ΔΕΔΟΜΕΝΩΝ (Sample Data)
-- ============================================

-- Users (2 εγγραφές)
INSERT INTO Users (username, password) VALUES
('admin', 'admin123'),
('evita', 'beauty2024');

-- Perioxes (10 εγγραφές)
INSERT INTO Perioxes (TK, Onoma_Perioxis, Dieythinsi) VALUES
('3010', 'Λεμεσός Κέντρο', 'Αρχιεπισκόπου Μακαρίου ΙΙΙ 25'),
('3020', 'Λεμεσός Νέα Αγορά', 'Σπύρου Αραούζου 10'),
('1010', 'Λευκωσία Κέντρο', 'Λεωφόρος Στροβόλου 50'),
('1015', 'Στρόβολος', 'Αχαρνών 5'),
('4010', 'Λάρνακα Κέντρο', 'Ζήνωνος Κιτιέως 15'),
('4020', 'Λάρνακα Μακένζυ', 'Ηρόδοτου 3'),
('5010', 'Πάφος Κέντρο', 'Κωνσταντίνου Καναρή 20'),
('6010', 'Λευκωσία Έγκωμη', 'Κλεάνθους 8'),
('6020', 'Αγλαντζιά', 'Κυρίου Ματσή 12'),
('7010', 'Λεμεσός Ύψωνας', 'Αγίου Σπυρίδωνος 7');

-- Pelates (10 εγγραφές)
INSERT INTO Pelates (Onoma, Epitheto, Tilefono, Hmer_Gennisis, Simeioseis) VALUES
('Μαρία', 'Παπαδοπούλου', '99123456', '1990-03-15', 'Αλλεργία σε λάτεξ'),
('Ελένη', 'Κωνσταντίνου', '99234567', '1985-07-22', NULL),
('Αναστασία', 'Γεωργίου', '99345678', '1995-11-08', 'Ευαίσθητο δέρμα'),
('Χριστίνα', 'Νικολάου', '99456789', '1988-01-30', NULL),
('Σοφία', 'Ιωάννου', '99567890', '1992-05-14', 'Αλλεργία σε νικέλιο'),
('Κατερίνα', 'Πέτρου', '99678901', '1998-09-03', NULL),
('Ανδρέας', 'Χριστοδούλου', '99789012', '1987-12-18', NULL),
('Μαρίνα', 'Αντωνίου', '99890123', '1993-04-25', 'Ροδόχρους Ακμή'),
('Νίκη', 'Σολομωνίδου', '99901234', '2000-08-11', NULL),
('Ρέα', 'Κυπριανού', '99012345', '1996-02-07', 'Εκζέμα');

-- Ypiresies (10 εγγραφές)
INSERT INTO Ypiresies (Titlos, Katigoria, Timi, Diarkeia) VALUES
('Manicure Gel', 'Περιποίηση Άκρων', 35.00, 60),
('Pedicure Classic', 'Περιποίηση Άκρων', 30.00, 75),
('Καθαρισμός Προσώπου', 'Θεραπείες Προσώπου', 45.00, 90),
('Θεραπεία Υαλουρονικού', 'Θεραπείες Προσώπου', 80.00, 60),
('Αποτρίχωση Μασχάλες', 'Αποτρίχωση', 20.00, 30),
('Αποτρίχωση Πλήρη Πόδια', 'Αποτρίχωση', 45.00, 60),
('Lash Lift', 'Lash/Brow Lift', 55.00, 90),
('Brow Lamination', 'Lash/Brow Lift', 40.00, 60),
('Nail Art', 'Περιποίηση Άκρων', 15.00, 30),
('Θεραπεία Anti-aging', 'Θεραπείες Προσώπου', 90.00, 120);

-- Prosopiko (10 εγγραφές)
INSERT INTO Prosopiko (Onoma, Epitheto, Eidikotita, Tilefono, TK_Perioxis) VALUES
('Άννα', 'Παπαδάκη', 'Αισθητικός', '97111111', '3010'),
('Σταυρούλα', 'Μιχαήλ', 'Τεχνίτρια Νυχιών', '97222222', '3010'),
('Ειρήνη', 'Χαραλάμπους', 'Αισθητικός Laser', '97333333', '1010'),
('Δήμητρα', 'Σάββα', 'Αισθητικός', '97444444', '1010'),
('Χρυσάνθη', 'Κουτσού', 'Τεχνίτρια Νυχιών', '97555555', '4010'),
('Φοίβη', 'Λοΐζου', 'Αισθητικός', '97666666', '4010'),
('Αντωνία', 'Στυλιανού', 'Αισθητικός Laser', '97777777', '5010'),
('Γεωργία', 'Κοκκίνου', 'Αισθητικός', '97888888', '3020'),
('Νατάσα', 'Ευσταθίου', 'Τεχνίτρια Νυχιών', '97999999', '6010'),
('Μαρία', 'Θεοδώρου', 'Αισθητικός', '97000001', '1015');

-- Rantevou (20 εγγραφές)
INSERT INTO Rantevou (ID_Pelati, Kodikos_Ypiresies, ID_Prosopikoy, Hmerominia, Wra) VALUES
(1, 1, 2, '2026-04-28', '10:00:00'),
(2, 3, 1, '2026-04-28', '11:30:00'),
(3, 7, 3, '2026-04-29', '09:00:00'),
(4, 2, 5, '2026-04-29', '14:00:00'),
(5, 4, 4, '2026-04-30', '10:30:00'),
(6, 5, 6, '2026-04-30', '12:00:00'),
(7, 6, 7, '2026-05-01', '09:30:00'),
(8, 8, 8, '2026-05-01', '11:00:00'),
(9, 9, 9, '2026-05-02', '15:00:00'),
(10, 10, 10, '2026-05-02', '13:00:00'),
(1, 3, 1, '2026-05-05', '10:00:00'),
(2, 1, 2, '2026-05-05', '11:00:00'),
(3, 2, 5, '2026-05-06', '09:30:00'),
(4, 7, 3, '2026-05-06', '14:30:00'),
(5, 5, 6, '2026-05-07', '10:00:00'),
(6, 4, 4, '2026-05-07', '12:30:00'),
(7, 8, 8, '2026-05-08', '09:00:00'),
(8, 6, 7, '2026-05-08', '11:30:00'),
(9, 1, 9, '2026-05-09', '13:00:00'),
(10, 9, 10, '2026-05-09', '15:30:00');
