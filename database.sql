-- Database: ppdb_db
CREATE DATABASE IF NOT EXISTS ppdb_db;
USE ppdb_db;

-- Table structure for students table
-- Modified: Added registration_path, removed obsolete 'documents' column
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nisn VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    gender ENUM('Laki-laki', 'Perempuan') NOT NULL,
    birth_place VARCHAR(100) NOT NULL,
    birth_date DATE NOT NULL,
    address TEXT NOT NULL,
    school_origin VARCHAR(100) NOT NULL,
    registration_path VARCHAR(50) NOT NULL, -- ADDED for the registration form
    major_choice VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    mother_name VARCHAR(100) NOT NULL,
    parent_income DECIMAL(15,2),
    phone VARCHAR(20),
    email VARCHAR(100),
    -- The old 'documents' column is now replaced by the 'documents' table below
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    password VARCHAR(255) NOT NULL
);

-- Admin table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin user (password: admin123)
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- NEW: Table for storing uploaded document information
-- This table is required for the document upload feature.
CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    document_type VARCHAR(100) NOT NULL, -- e.g., 'akta_kelahiran', 'kip', 'sertifikat_prestasi'
    file_path VARCHAR(255) NOT NULL, -- Path to the stored file
    status ENUM('Menunggu Verifikasi', 'Ditolak', 'Disetujui') DEFAULT 'Menunggu Verifikasi',
    upload_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
