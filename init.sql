CREATE DATABASE IF NOT EXISTS db_office_smart;
USE db_office_smart;


CREATE TABLE m_ruangan (
    id_ruangan INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruangan VARCHAR(50),
    kapasitas INT,
    fasilitas TEXT
);


CREATE TABLE m_karyawan (
    id_karyawan INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20) UNIQUE,
    nama_karyawan VARCHAR(100),
    divisi VARCHAR(50)
);


CREATE TABLE t_booking (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_karyawan INT,
    id_ruang INT,
    tanggal_rapat DATE,
    jam_mulai TIME,
    jam_selesai TIME,
    agenda VARCHAR(255),
    status TEXT,

    FOREIGN KEY (id_karyawan)
    REFERENCES m_karyawan(id_karyawan),

    FOREIGN KEY (id_ruang)
    REFERENCES m_ruangan(id_ruangan)
);


CREATE TABLE t_log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    keterangan TEXT
);