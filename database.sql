CREATE DATABASE IF NOT EXISTS fitlife;
USE fitlife;

CREATE TABLE utenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cognome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    ruolo ENUM('user','admin') DEFAULT 'user',
    creato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE corsi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descrizione TEXT,
    orario DATETIME NOT NULL,
    posti_max INT NOT NULL,
    creato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE prenotazioni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utente_id INT NOT NULL,
    corso_id INT NOT NULL,
    data_pren TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utente_id) REFERENCES utenti(id) ON DELETE CASCADE,
    FOREIGN KEY (corso_id) REFERENCES corsi(id) ON DELETE CASCADE,
    UNIQUE KEY unique_pren (utente_id, corso_id)
);

-- Inserimento di un corso di esempio
INSERT INTO corsi (nome, descrizione, orario, posti_max) VALUES
('Yoga', 'Corso di yoga per principianti', '2026-06-01 10:00:00', 20),
('Zumba', 'Lezione energetica di Zumba', '2026-06-02 18:00:00', 15),
('CrossFit', 'Allenamento funzionale ad alta intensità', '2026-06-03 07:30:00', 10);