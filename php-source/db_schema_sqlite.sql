-- ==========================================
-- DATA INISIALISASI (SEED DATA)
-- ==========================================

-- ==========================================
-- RESET TABLES
-- ==========================================
DELETE FROM Tabel_Login;
DELETE FROM Tabel_Dosen;
DELETE FROM Tabel_Mahasiswa;
DELETE FROM Tabel_Mata_Kuliah;
DELETE FROM Tabel_Kelas;
DELETE FROM Tabel_Anggota_Kelas;
DELETE FROM Tabel_Aktivitas;
DELETE FROM Tabel_Absen;

-- ==========================================
-- SEED LOGIN + DOSEN
-- ==========================================
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('DSN-A001', 'daniella', 'pass123', 'd');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('DSN-A002', 'daniel_y', 'pass123', 'd');

INSERT INTO Tabel_Dosen (ID_User, Nama_Dosen, NIP) VALUES ('DSN-A001', 'Dr. Daniella Ayong', '198001012009011001');
INSERT INTO Tabel_Dosen (ID_User, Nama_Dosen, NIP) VALUES ('DSN-A002', 'Daniel Yervant S.Pd', '198502022011011002');

-- ==========================================
-- SEED LOGIN + MAHASISWA
-- ==========================================
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421799', 'gabriel', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421785', 'dyervant', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421859', 'yeililay', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421777', 'choling', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421839', 'restu', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421825', 'muhtadi', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421922', 'yeli', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421766', 'afrilinp766', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421773', 'athanasi773', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421774', 'aureliac774', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421779', 'christia779', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421783', 'cristian783', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421788', 'dimassap788', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421792', 'feliznav792', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421794', 'foniaari794', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421800', 'gerywija800', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421802', 'gredieli802', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421803', 'gregoriu803', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421808', 'imanuele808', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421809', 'jennifer809', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421810', 'joshuaag810', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421812', 'khizqiya812', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421813', 'klaudiov813', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421816', 'laurinar816', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421821', 'maranath821', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421828', 'nabilius828', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421837', 'raimundu837', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421838', 'raissani838', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421840', 'rianrafe840', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421841', 'rivalcan841', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421842', 'robertus842', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421845', 'sabilius845', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421846', 'samuel846', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421847', 'serli847', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421848', 'sisiliaj848', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421849', 'stefanus849', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421850', 'trianade850', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421854', 'vandyho854', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421855', 'venansiu855', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421856', 'vigotend856', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421860', 'yohanath860', 'pass123', 'm');
INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('24421863', 'yuliatsa863', 'pass123', 'm');

INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421799', 'GABRIEL RAGIL', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421785', 'DANIEL YERVANT PHANGDIMIER', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421859', 'YELLY', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421777', 'CHO LING', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421839', 'RESTU NUGRAHA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421825', 'MUHTADI VITO', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421922', 'Yeli Anak Ikan', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421766', 'AFRILIN PASCHA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421773', 'ATHANASIUS NATHAN', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421774', 'AURELIA CHEISSA BLASSY ARISTIANE', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421779', 'CHRISTIAN OSCAR ARTABAN', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421783', 'CRISTIAN GABY DUENJA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421788', 'DIMAS SAPUTRA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421792', 'FELIZ NAVIDAD REI', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421794', 'FONIA ARISTI', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421800', 'GERY WIJAYA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421802', 'GREDIELIS RAFAEL RUGIN', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421803', 'GREGORIUS HUGO OKTARIANDI', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421808', 'IMANUEL EVINDANTO JOY PANDIA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421809', 'JENNIFER LOPEZ IVO', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421810', 'JOSHUA AGUSTINUS', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421812', 'KHIZQIYAHU DAKABESI', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421813', 'KLAUDIO VALENTINO NUGROHO', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421816', 'LAURINA RINTAN', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421821', 'MARANATHA DAUD DWI PUTRA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421828', 'NABILIUS TRIPUTRA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421837', 'RAIMUNDUS REMOND', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421838', 'RAISSA NIBROS BILQIS', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421840', 'RIAN RAFELINO', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421841', 'RIVAL CANDRIKAWILLIA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421842', 'ROBERTUS ARDINANSA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421845', 'SABILIUS RAVIANTO NOERSA DEWA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421846', 'SAMUEL', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421847', 'SERLI', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421848', 'SISILIA JIESIKA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421849', 'STEFANUS. UT', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421850', 'TRIANA DESLIN SUCIWATI', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421854', 'VANDY HO', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421855', 'VENANSIUS JOSE PUTRA', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421856', 'VIGO TENDIAN', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421860', 'YOHANA THERESA PETRA MI', 'Teknologi Informasi', 'Informatika', NULL);
INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)
VALUES ('24421863', 'YULIAT SAHALA', 'Teknologi Informasi', 'Informatika', NULL);

-- ==========================================
-- SEED MATA KULIAH
-- ==========================================
INSERT INTO Tabel_Mata_Kuliah (Kode_Matkul, Nama_Matkul, SKS) VALUES ('42-301', 'Aplikasi Basis Data Dasar', 4);
INSERT INTO Tabel_Mata_Kuliah (Kode_Matkul, Nama_Matkul, SKS) VALUES ('42-302', 'Pemrograman Android', 6);
INSERT INTO Tabel_Mata_Kuliah (Kode_Matkul, Nama_Matkul, SKS) VALUES ('42-401', 'Kalkulus II', 6);

-- ==========================================
-- SEED KELAS
-- ==========================================
INSERT INTO Tabel_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', 'DSN-A001');
INSERT INTO Tabel_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', 'DSN-A001');
INSERT INTO Tabel_Kelas (Kode_Kelas, ID_User) VALUES ('42-302-P-2024', 'DSN-A002');
INSERT INTO Tabel_Kelas (Kode_Kelas, ID_User) VALUES ('42-401-P-2024', 'DSN-A002');

-- ==========================================
-- SEED ANGGOTA KELAS
-- ==========================================
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '24421799');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '24421785');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '24421859');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '24421777');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '24421839');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '24421825');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '24421922');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421766');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421773');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421774');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421777');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421779');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421783');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421785');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421788');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421792');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421794');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421799');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421800');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421802');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421803');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421808');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421809');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421810');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421812');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421813');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421816');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421821');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421825');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421828');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421837');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421838');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421839');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421840');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421841');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421842');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421845');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421846');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421847');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421848');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421849');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421850');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421854');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421855');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421856');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421859');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421860');
INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '24421863');

-- ==========================================
-- SEED AKTIVITAS (clear then insert)
-- ==========================================
DELETE FROM Tabel_Aktivitas;

INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('06-03-42-301-P-2024','2026-03-06','Pengenalan Database & Relational Model',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('10-03-42-301-P-2024','2026-03-10','Normalisasi Basis Data 1NF-2NF',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('13-03-42-301-P-2024','2026-03-13','Normalisasi Lanjutan & Boyce-Codd Form',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('17-03-42-301-P-2024','2026-03-17','Bahasa SQL DDL: Create, Alter, Drop',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('20-03-42-301-P-2024','2026-03-20','Bahasa SQL DML: Insert, Update, Delete',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('24-03-42-301-P-2024','2026-03-24','Kueri Lanjutan: SELECT with JOINs',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('27-03-42-301-P-2024','2026-03-27','Kueri Agregat: GROUP BY & HAVING',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('31-03-42-301-P-2024','2026-03-31','Subqueries & Nested SELECT Operators',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('03-04-42-301-P-2024','2026-04-03','Normalisasi Basis Data 1NF-3NF',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('07-04-42-301-P-2024','2026-04-07','Pembuatan VIEWS & Indeks SQL Server',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('10-04-42-301-P-2024','2026-04-10','Keamanan Database & Hak Akses',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('14-04-42-301-P-2024','2026-04-14','Pemrograman SQL Server: Stored Procedures',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('17-04-42-301-P-2024','2026-04-17','Aturan Kendali Transaksi & ACID Props',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('21-04-42-301-P-2024','2026-04-21','Bekerja dengan TRIGGERS di SQL Express',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('24-04-42-301-P-2024','2026-04-24','Konektivitas Aplikasi ke SQL Server',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('28-04-42-301-P-2024','2026-04-28','Backup & Restore Database di SQL Server',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('01-05-42-301-P-2024','2026-05-01','Studi Kasus 1: Perancangan Schema Toko',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('05-05-42-301-P-2024','2026-05-05','Studi Kasus 2: Optimasi Kueri Lambat',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('02-04-42-301-P-2024','2026-04-02','Konsep Dasar ERD & Relasi',0);
INSERT INTO Tabel_Aktivitas (ID_Aktivitas, tanggal, aktivitas, status) VALUES ('09-04-42-301-P-2024','2026-04-09','Praktikum SQL Server DDL DML',0);

-- ==========================================
-- SEED ABSEN (clear then insert)
-- ==========================================
DELETE FROM Tabel_Absen;

-- Session 06-03: All Hadir
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','06-03-42-301-P-2024','hadir','2026-03-06 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','06-03-42-301-P-2024','hadir','2026-03-06 07:23:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','06-03-42-301-P-2024','hadir','2026-03-06 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','06-03-42-301-P-2024','hadir','2026-03-06 07:35:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','06-03-42-301-P-2024','hadir','2026-03-06 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','06-03-42-301-P-2024','hadir','2026-03-06 07:21:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421922','06-03-42-301-P-2024','hadir','2026-03-06 07:45:00');

-- Session 10-03: All Hadir
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','10-03-42-301-P-2024','hadir','2026-03-10 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','10-03-42-301-P-2024','hadir','2026-03-10 07:23:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','10-03-42-301-P-2024','hadir','2026-03-10 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','10-03-42-301-P-2024','hadir','2026-03-10 07:35:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','10-03-42-301-P-2024','hadir','2026-03-10 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','10-03-42-301-P-2024','hadir','2026-03-10 07:21:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421922','10-03-42-301-P-2024','hadir','2026-03-10 07:45:00');

-- Session 13-03: All Hadir
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','13-03-42-301-P-2024','hadir','2026-03-13 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','13-03-42-301-P-2024','hadir','2026-03-13 07:23:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','13-03-42-301-P-2024','hadir','2026-03-13 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','13-03-42-301-P-2024','hadir','2026-03-13 07:35:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','13-03-42-301-P-2024','hadir','2026-03-13 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','13-03-42-301-P-2024','hadir','2026-03-13 07:21:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421922','13-03-42-301-P-2024','hadir','2026-03-13 07:45:00');

-- Session 17-03: Gabriel ALFA, Muhtadi ALFA (some entries have NULL waktu_absen)
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','17-03-42-301-P-2024','hadir','2026-03-17 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','17-03-42-301-P-2024','alfa','2026-03-17 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','17-03-42-301-P-2024','hadir','2026-03-17 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','17-03-42-301-P-2024','alfa','2026-03-17 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','17-03-42-301-P-2024','hadir','2026-03-17 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','17-03-42-301-P-2024','alfa','2026-03-17 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421922','17-03-42-301-P-2024','hadir','2026-03-17 07:45:00');

-- Session 20-03: Yeli SAKIT
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','20-03-42-301-P-2024','hadir','2026-03-20 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','20-03-42-301-P-2024','hadir','2026-03-20 07:23:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','20-03-42-301-P-2024','hadir','2026-03-20 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','20-03-42-301-P-2024','sakit','2026-03-20 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','20-03-42-301-P-2024','hadir','2026-03-20 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','20-03-42-301-P-2024','hadir','2026-03-20 07:21:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421922','20-03-42-301-P-2024','hadir','2026-03-20 07:45:00');

-- Session 24-03: Restu ALFA
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','24-03-42-301-P-2024','hadir','2026-03-24 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','24-03-42-301-P-2024','hadir','2026-03-24 07:23:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','24-03-42-301-P-2024','hadir','2026-03-24 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','24-03-42-301-P-2024','hadir','2026-03-24 07:35:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','24-03-42-301-P-2024','alfa','2026-03-24 07:35:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','24-03-42-301-P-2024','hadir','2026-03-24 07:21:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421922','24-03-42-301-P-2024','hadir','2026-03-24 07:45:00');

-- Session 03-04: Mixed statuses (Gabriel SAKIT, Restu IZIN, Choling ALFA)
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','03-04-42-301-P-2024','hadir','2026-04-03 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','03-04-42-301-P-2024','hadir','2026-04-03 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','03-04-42-301-P-2024','alfa','2026-04-03 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','03-04-42-301-P-2024','sakit','2026-04-03 07:23:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','03-04-42-301-P-2024','izin','2026-04-03 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','03-04-42-301-P-2024','hadir','2026-04-03 07:21:00');

-- Session 07-04: All Hadir
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421785','07-04-42-301-P-2024','hadir','2026-04-07 07:15:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421799','07-04-42-301-P-2024','hadir','2026-04-07 07:23:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421859','07-04-42-301-P-2024','hadir','2026-04-07 07:20:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421777','07-04-42-301-P-2024','hadir','2026-04-07 07:35:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421839','07-04-42-301-P-2024','hadir','2026-04-07 07:40:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421825','07-04-42-301-P-2024','hadir','2026-04-07 07:21:00');
INSERT INTO Tabel_Absen (Kode_Kelas, ID_User, ID_Aktivitas, status, waktu_absen) VALUES ('42-301-P-2024','24421922','07-04-42-301-P-2024','hadir','2026-04-07 07:45:00');
