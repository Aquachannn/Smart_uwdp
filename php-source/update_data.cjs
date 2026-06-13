const fs = require('fs');

const classPList = `AFRILIN PASCHA | 24421766
ATHANASIUS NATHAN | 24421773
AURELIA CHEISSA BLASSY ARISTIANE | 24421774
CHO LING | 24421777
CHRISTIAN OSCAR ARTABAN | 24421779
CRISTIAN GABY DUENJA | 24421783
DANIEL YERVANT PHANGDIMIER | 24421785
DIMAS SAPUTRA | 24421788
FELIZ NAVIDAD REI | 24421792
FONIA ARISTI | 24421794
GABRIEL RAGIL | 24421799
GERY WIJAYA | 24421800
GREDIELIS RAFAEL RUGIN | 24421802
GREGORIUS HUGO OKTARIANDI | 24421803
IMANUEL EVINDANTO JOY PANDIA | 24421808
JENNIFER LOPEZ IVO | 24421809
JOSHUA AGUSTINUS | 24421810
KHIZQIYAHU DAKABESI | 24421812
KLAUDIO VALENTINO NUGROHO | 24421813
LAURINA RINTAN | 24421816
MARANATHA DAUD DWI PUTRA | 24421821
MUHTADI VITO | 24421825
NABILIUS TRIPUTRA | 24421828
RAIMUNDUS REMOND | 24421837
RAISSA NIBROS BILQIS | 24421838
RESTU NUGRAHA | 24421839
RIAN RAFELINO | 24421840
RIVAL CANDRIKAWILLIA | 24421841
ROBERTUS ARDINANSA | 24421842
SABILIUS RAVIANTO NOERSA DEWA | 24421845
SAMUEL | 24421846
SERLI | 24421847
SISILIA JIESIKA | 24421848
STEFANUS. UT | 24421849
TRIANA DESLIN SUCIWATI | 24421850
VANDY HO | 24421854
VENANSIUS JOSE PUTRA | 24421855
VIGO TENDIAN | 24421856
YELLY | 24421859
YOHANA THERESA PETRA MI | 24421860
YULIAT SAHALA | 24421863`;

const existingList = [
    {id: '24421799', name: 'Gabriel Ragil', username: 'gabriel'},
    {id: '24421785', name: 'Daniel Yervant Phangdimier', username: 'dyervant'},
    {id: '24421859', name: 'Yeililay', username: 'yeililay'},
    {id: '24421777', name: 'Cho ling', username: 'choling'},
    {id: '24421839', name: 'Restu Nugraha', username: 'restu'},
    {id: '24421825', name: 'Muhtadi Bito', username: 'muhtadi'},
    {id: '24421922', name: 'Yeli Anak Ikan', username: 'yeli'}
];

// We need to:
// 1. Generate SQL for Login and Mahasiswa for all unique users.
// 2. Generate SQL for Anggota Kelas for Class P and Class Q.

const classPUsers = classPList.split('\n').filter(Boolean).map(line => {
    const parts = line.split('|');
    return {
        name: parts[0].trim(),
        id: parts[1].trim(),
        username: parts[0].trim().toLowerCase().replace(/[^a-z0-9]/g, '').substring(0, 8) + parts[1].trim().slice(-3)
    };
});

let allUsersMap = new Map();
existingList.forEach(u => allUsersMap.set(u.id, u));
classPUsers.forEach(u => {
    if(!allUsersMap.has(u.id)) {
        allUsersMap.set(u.id, u);
    } else {
        // If it exists, update the name to the new one just in case
        allUsersMap.get(u.id).name = u.name;
    }
});

let loginsSQL = ``;
let mahasiswaSQL = ``;
let anggotaSQL = ``;

allUsersMap.forEach(u => {
    loginsSQL += `INSERT INTO Tabel_Login (ID_User, Username, Password, Kode) VALUES ('${u.id}', '${u.username}', 'pass123', 'm');\n`;
    mahasiswaSQL += `INSERT INTO Tabel_Mahasiswa (ID_User, Nama_Mahasiswa, Fakultas, Program_Studi, Kode_QR)\nVALUES ('${u.id}', '${u.name}', 'Teknologi Informasi', 'Informatika', NULL);\n`;
});

existingList.forEach(u => {
    anggotaSQL += `INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-Q-2024', '${u.id}');\n`;
});

classPUsers.forEach(u => {
    anggotaSQL += `INSERT INTO Tabel_Anggota_Kelas (Kode_Kelas, ID_User) VALUES ('42-301-P-2024', '${u.id}');\n`;
});


let schema = fs.readFileSync('db_schema_sqlite.sql', 'utf8');

// Replace SEED LOGIN + MAHASISWA block
schema = schema.replace(
    /-- ==========================================\r?\n-- SEED LOGIN \+ MAHASISWA\r?\n-- ==========================================\r?\n([\s\S]*?)-- ==========================================\r?\n-- SEED MATA KULIAH/m,
    `-- ==========================================\n-- SEED LOGIN + MAHASISWA\n-- ==========================================\n${loginsSQL}\n${mahasiswaSQL}\n-- ==========================================\n-- SEED MATA KULIAH`
);

// Replace SEED ANGGOTA KELAS block
schema = schema.replace(
    /-- ==========================================\r?\n-- SEED ANGGOTA KELAS\r?\n-- ==========================================\r?\n([\s\S]*?)-- ==========================================\r?\n-- SEED AKTIVITAS/m,
    `-- ==========================================\n-- SEED ANGGOTA KELAS\n-- ==========================================\n${anggotaSQL}\n-- ==========================================\n-- SEED AKTIVITAS`
);

fs.writeFileSync('db_schema_sqlite.sql', schema);
console.log("Updated db_schema_sqlite.sql");
