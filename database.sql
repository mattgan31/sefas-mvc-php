CREATE DATABASE sefas_test;

CREATE TABLE jabatan (
    id_jabatan BIGSERIAL PRIMARY KEY,
    nama_jabatan VARCHAR(30) NOT NULL
);

CREATE TABLE kota (
    id_kota BIGSERIAL PRIMARY KEY,
    nama_kota VARCHAR(30) NOT NULL
);

CREATE TABLE karyawan (
    id_karyawan BIGSERIAL PRIMARY KEY,
    nama_karyawan VARCHAR(50) NOT NULL,
    tanggal_lahir DATE,
    id_jabatan BIGSERIAL,
    id_kota BIGSERIAL,

    CONSTRAINT fk_karyawan_jabatan
        FOREIGN KEY (id_jabatan)
        REFERENCES jabatan(id_jabatan),

    CONSTRAINT fk_karyawan_kota
        FOREIGN KEY (id_kota)
        REFERENCES kota(id_kota)
);

INSERT INTO jabatan (nama_jabatan)
VALUES ('HRD'), ('Accounting'), ('Direktur'), ('Sales');

INSERT INTO kota (nama_kota)
VALUES ('Manado'), ('Jakarta'), ('Surabaya');

INSERT INTO karyawan (nama_karyawan, tanggal_lahir, id_jabatan, id_kota)
VALUES ('Andi', '1980-01-13', 1, 1),
('Budi', '1987-05-28', 2, 2),
('Dewi', '1980-12-04', 3, 3),
('Sari', '1980-03-31', 4, 2);
