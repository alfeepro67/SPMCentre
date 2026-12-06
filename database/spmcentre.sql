-- =====================================================================
-- SPMCentre database  |  DITU3934 System Development Workshop
-- Target: MySQL 8 / MariaDB 10.4+ (XAMPP)   Engine: InnoDB   utf8mb4
-- Import in phpMyAdmin (Import tab) or:  mysql -u root < spmcentre.sql
-- Tables: users, subjects, states, materials, audit_logs
-- Views : v_material_catalog, v_admin_stats
-- =====================================================================

DROP DATABASE IF EXISTS spmcentre;
CREATE DATABASE spmcentre CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE spmcentre;

-- ---------------------------------------------------------------------
-- 1. users  (FR-01, FR-02, FR-03, BR-05)
--    Student + Admin accounts. Accounts are deactivated, not deleted,
--    so the audit trail never loses its owner.
-- ---------------------------------------------------------------------
CREATE TABLE users (
    user_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username    VARCHAR(50)  NOT NULL,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    password    VARCHAR(255) NOT NULL COMMENT 'bcrypt hash from PHP password_hash(), never plain text',
    role        ENUM('Student','Admin') NOT NULL DEFAULT 'Student',
    status      ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. subjects  (lookup for the Subject dropdown / filter chips)
-- ---------------------------------------------------------------------
CREATE TABLE subjects (
    subject_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    subject_name  VARCHAR(60) NOT NULL,
    subject_code  VARCHAR(5)  NOT NULL COMMENT 'used inside document_code, e.g. PHY',
    PRIMARY KEY (subject_id),
    UNIQUE KEY uq_subjects_name (subject_name),
    UNIQUE KEY uq_subjects_code (subject_code)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. states  (lookup for "State / Institution": JPN states, SBP, MRSM,
--    and SPM Sebenar for real past-year papers)
-- ---------------------------------------------------------------------
CREATE TABLE states (
    state_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    state_name  VARCHAR(60) NOT NULL,
    state_code  VARCHAR(5)  NOT NULL COMMENT 'used inside document_code, e.g. SBP, JHR',
    PRIMARY KEY (state_id),
    UNIQUE KEY uq_states_name (state_name),
    UNIQUE KEY uq_states_code (state_code)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. materials  (FR-04 to FR-10, BR-03)
--    One row = one exam paper, with optional marking scheme (Skema Jawapan).
--    PDF files live on disk (uploads/...); only the path is stored here.
-- ---------------------------------------------------------------------
CREATE TABLE materials (
    paper_id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    document_code     VARCHAR(30)  NOT NULL COMMENT 'built by PHP: SPM-{year}-{state_code}-{subject_code}-{paper_number:02}',
    paper_title       VARCHAR(150) NOT NULL,
    subject_id        INT UNSIGNED NOT NULL,
    state_id          INT UNSIGNED NOT NULL,
    paper_type        ENUM('Trial Paper','Past Year Paper') NOT NULL,
    paper_number      TINYINT UNSIGNED NOT NULL COMMENT 'Kertas 1 / 2 / 3',
    year              YEAR NOT NULL,
    description       TEXT NULL,
    duration_minutes  SMALLINT UNSIGNED NULL,
    total_questions   SMALLINT UNSIGNED NULL,
    total_marks       SMALLINT UNSIGNED NULL,
    file_name         VARCHAR(255) NOT NULL COMMENT 'original name of the question paper PDF',
    file_path         VARCHAR(255) NOT NULL COMMENT 'e.g. uploads/papers/2025_SBP_Physics_P1.pdf',
    file_size_kb      INT UNSIGNED NULL,
    scheme_file_name  VARCHAR(255) NULL COMMENT 'marking scheme PDF (optional); NULL = Missing Skema',
    scheme_file_path  VARCHAR(255) NULL,
    status            ENUM('Draft','Published') NOT NULL DEFAULT 'Published'
                      COMMENT 'BR-03: students only ever see Published',
    uploaded_by       INT UNSIGNED NULL COMMENT 'admin who uploaded; NULL if that account was removed',
    uploaded_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (paper_id),
    UNIQUE KEY uq_materials_code (document_code),
    KEY idx_materials_subject (subject_id),
    KEY idx_materials_state (state_id),
    KEY idx_materials_year (year),
    KEY idx_materials_status (status),
    CONSTRAINT fk_materials_subject FOREIGN KEY (subject_id) REFERENCES subjects (subject_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_materials_state FOREIGN KEY (state_id) REFERENCES states (state_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_materials_uploader FOREIGN KEY (uploaded_by) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_materials_paper_number CHECK (paper_number BETWEEN 1 AND 3)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. audit_logs  (BR-04, FR-11)
--    Every register/login/preview/download and every admin upload/edit/
--    delete. paper_id becomes NULL when a paper is deleted, so history
--    stays; put the paper title in activity_description before deleting.
--    Download counts in the admin table = COUNT of 'Download' rows.
-- ---------------------------------------------------------------------
CREATE TABLE audit_logs (
    log_id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id               INT UNSIGNED NOT NULL,
    paper_id              INT UNSIGNED NULL,
    activity_type         ENUM('Register','Login','Logout','Update Profile',
                               'Preview','Download','Download Scheme',
                               'Upload','Edit','Delete') NOT NULL,
    activity_description  VARCHAR(255) NULL,
    activity_date         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (log_id),
    KEY idx_audit_user (user_id),
    KEY idx_audit_paper_type (paper_id, activity_type),
    KEY idx_audit_date (activity_date),
    CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_audit_paper FOREIGN KEY (paper_id) REFERENCES materials (paper_id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Views for the frontend pages
-- ---------------------------------------------------------------------
-- Student search/filter list, preview page, admin repository table.
-- Student pages add:  WHERE status = 'Published'
CREATE VIEW v_material_catalog AS
SELECT  m.paper_id, m.document_code, m.paper_title,
        s.subject_name, st.state_name, st.state_code,
        m.paper_type, m.paper_number, m.year, m.description,
        m.duration_minutes, m.total_questions, m.total_marks,
        m.file_name, m.file_path, m.file_size_kb,
        m.scheme_file_name, m.scheme_file_path,
        (m.scheme_file_path IS NOT NULL) AS has_scheme,
        m.status, m.uploaded_by, m.uploaded_at,
        (SELECT COUNT(*) FROM audit_logs a
          WHERE a.paper_id = m.paper_id AND a.activity_type = 'Download') AS download_count
FROM materials m
JOIN subjects s ON s.subject_id = m.subject_id
JOIN states  st ON st.state_id  = m.state_id;

-- The three cards at the top of the admin repository page.
CREATE VIEW v_admin_stats AS
SELECT  COUNT(*)                                        AS total_papers,
        COALESCE(SUM(scheme_file_path IS NOT NULL), 0)  AS with_scheme,
        COALESCE(SUM(scheme_file_path IS NULL), 0)      AS missing_scheme,
        COALESCE(SUM(uploaded_at >= NOW() - INTERVAL 7 DAY), 0) AS uploaded_this_week
FROM materials;

-- =====================================================================
-- SAMPLE DATA (for development/demo only)
-- Login:  admin@spmcentre.test / Admin@123
--         alif@student.test    / Student@123
-- =====================================================================
INSERT INTO users (username, full_name, email, password, role) VALUES
('admin01', 'Sarah Ahmad',  'admin@spmcentre.test',  '$2y$10$n/o9AEHg2Nj3FQfGhaiDduuK4I/f4AxUasbJUp4tXzV1eQqFEbDaq', 'Admin'),
('alif01',  'Alif Hakim',   'alif@student.test',     '$2y$10$2hfU/64CB2NsbSK2d4m6s.aNPxEIWuATvStryWTm/SnrFgo1QBlq2', 'Student'),
('danial02','Danial Amir',  'danial@student.test',   '$2y$10$2hfU/64CB2NsbSK2d4m6s.aNPxEIWuATvStryWTm/SnrFgo1QBlq2', 'Student');

INSERT INTO subjects (subject_name, subject_code) VALUES
('Physics','PHY'), ('Chemistry','CHE'), ('Biology','BIO'),
('Additional Mathematics','ADM'), ('Mathematics','MAT'),
('Bahasa Melayu','BM'), ('English','ENG'), ('Sejarah','SEJ');

INSERT INTO states (state_name, state_code) VALUES
('SBP','SBP'), ('MRSM','MRS'), ('Selangor','SGR'), ('Kuala Lumpur','KUL'),
('Johor','JHR'), ('Perak','PRK'), ('Kelantan','KTN'), ('Terengganu','TRG'),
('Kedah','KDH'), ('Pulau Pinang','PNG'), ('SPM Sebenar','KPM');

INSERT INTO materials
 (document_code, paper_title, subject_id, state_id, paper_type, paper_number, year,
  duration_minutes, total_questions, total_marks,
  file_name, file_path, file_size_kb, scheme_file_name, scheme_file_path, uploaded_by, uploaded_at)
VALUES
('SPM-2025-SBP-PHY-01','2025 SBP Physics — Kertas 1', 1, 1,'Trial Paper',1,2025, 75,40,40,
 '2025_SBP_Physics_P1.pdf','uploads/papers/2025_SBP_Physics_P1.pdf',2458,
 '2025_SBP_Physics_P1_Skema.pdf','uploads/schemes/2025_SBP_Physics_P1_Skema.pdf',1,'2026-11-20 10:00:00'),
('SPM-2024-JHR-MAT-02','2024 Johor Mathematics — Kertas 2', 5, 5,'Trial Paper',2,2024, 150,NULL,100,
 '2024_Johor_Math_P2.pdf','uploads/papers/2024_Johor_Math_P2.pdf',3100,
 '2024_Johor_Math_P2_Skema.pdf','uploads/schemes/2024_Johor_Math_P2_Skema.pdf',1,'2026-11-21 11:00:00'),
('SPM-2025-SGR-CHE-01','2025 Selangor Chemistry — Kertas 1', 2, 3,'Trial Paper',1,2025, 90,50,50,
 '2025_Selangor_Chem_P1.pdf','uploads/papers/2025_Selangor_Chem_P1.pdf',2100,
 '2025_Selangor_Chem_P1_Skema.pdf','uploads/schemes/2025_Selangor_Chem_P1_Skema.pdf',1,'2026-11-22 09:30:00'),
('SPM-2024-SGR-MAT-01','2024 Selangor Mathematics — Kertas 1', 5, 3,'Trial Paper',1,2024, 150,40,40,
 '2024_Selangor_Math_P1.pdf','uploads/papers/2024_Selangor_Math_P1.pdf',1900,
 NULL,NULL,1,'2026-11-23 14:30:00'),
('SPM-2025-KPM-ENG-01','2025 SPM Sebenar English — Kertas 1', 7, 11,'Past Year Paper',1,2025, 105,NULL,NULL,
 '2025_SPM_English_P1.pdf','uploads/papers/2025_SPM_English_P1.pdf',2750,
 '2025_SPM_English_P1_Skema.pdf','uploads/schemes/2025_SPM_English_P1_Skema.pdf',1,'2026-11-24 10:15:00');

INSERT INTO audit_logs (user_id, paper_id, activity_type, activity_description, activity_date) VALUES
(1, 1, 'Upload',   'Uploaded 2025 SBP Physics — Kertas 1',            '2026-11-20 10:00:00'),
(2, NULL,'Register','Student registered',                              '2026-11-25 08:00:00'),
(2, NULL,'Login',   'Student logged in',                               '2026-11-25 08:05:00'),
(2, 1, 'Preview',  'Previewed SPM-2025-SBP-PHY-01',                   '2026-11-25 08:07:00'),
(2, 1, 'Download', 'Downloaded SPM-2025-SBP-PHY-01',                  '2026-11-25 08:09:00'),
(3, 2, 'Download', 'Downloaded SPM-2024-JHR-MAT-02',                  '2026-11-26 15:20:00'),
(3, 1, 'Download Scheme','Downloaded marking scheme SPM-2025-SBP-PHY-01','2026-11-26 15:25:00');
