-- Table INSCRIPTION
CREATE TABLE INSCRIPTION (
    idInscription VARCHAR(10) PRIMARY KEY,
    dateInscription DATE NOT NULL,
    statutPaiement VARCHAR(20) NOT NULL,
    note INT NULL,
    numAdherentCde VARCHAR(10) NOT NULL,
    codeAtelierCde VARCHAR(10) NOT NULL,
    CHECK (statutPaiement IN ('Payé', 'En attente')),
    CHECK (note IS NULL OR (note BETWEEN 0 AND 20)),
    CONSTRAINT fk_ins_adherent FOREIGN KEY (numAdherentCde) 
        REFERENCES ADHERENT(numAdherent) 
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ins_atelier FOREIGN KEY (codeAtelierCde) 
        REFERENCES ATELIER(codeAtelier) 
        ON DELETE CASCADE ON UPDATE CASCADE
); ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
