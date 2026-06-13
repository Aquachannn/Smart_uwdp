/**
 * TYPES DEFINITION - ABSEN MAHASISWA WIDYA DHARMA
 * TypeScript interfaces to power our high-fidelity interactive simulation.
 */
export type InsertAbsenceHandler = (record: AbsenRecord) => Promise<AbsenRecord | void>;
export type UpdateAbsenceHandler = (record: AbsenRecord) => Promise<void>;

export interface LecturerDashboardProps {
  user: User;
  classes: Kelas[];
  activities: Aktivitas[];
  absences: AbsenRecord[];
  onNavigate: (view: string, payload?: any) => void;
  onUpdateAbsences: (records: AbsenRecord[]) => void;
  onUpdateActivities: (activities: Aktivitas[]) => void;
  onInsertAbsence?: InsertAbsenceHandler;
  onUpdateAbsence?: UpdateAbsenceHandler;
}


export enum Role {
  Dosen = 'd',
  Mahasiswa = 'm'
}

export interface User {
  id: string;
  username: string;
  nama: string;
  role: Role;
  detail: string; // NIP for lecturer, NPM for student
  fakultas?: string;
  programStudi?: string;
  foto?: string;
}

export interface MataKuliah {
  kode: string; // e.g., '42-301'
  nama: string;
  sks: number;
}

export interface Kelas {
  kodeKelas: string; // e.g. '42-301-P-2024'
  ID_User?: string;      // 'DSN-A001' (lecturer)
  kodeMatkul: string;
  namaMatkul: string;
  sks: number;
  namaKelas: string;
  angkatan: number;
  idDosen: string;
  hari: string;
  waktu: string;
}

export interface Aktivitas {
  idAktivitas: string; // e.g., '01-02-42-301-P-2024'
  tanggal: string;
  aktivitas: string;
  status: boolean; // True if active (absen open), False if inactive
}

// src/types.ts (or ../types)
export interface AbsenRecord {
  kodeKelas: string;
  idUser: string;
  idAktivitas: string;
  status: 'hadir' | 'sakit' | 'izin' | 'alfa';
  waktuAbsen?: string;    // already used in code
  // Add these optional fields so UI can read them immediately
  nama?: string;
  mahasiswa?: string;     // if some backend uses this key
  // any other optional fields your backend may return
}


export interface AnggotaKelas {
  kodeKelas: string;
  idUser: string; // student ID
}
