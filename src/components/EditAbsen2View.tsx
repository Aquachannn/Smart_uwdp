import React, { useEffect, useState } from 'react';
import { User, Role, Kelas, Aktivitas, AbsenRecord } from '../types';
import { ArrowLeft, Edit, Clock, Tag, HelpCircle, Check, X } from 'lucide-react';

interface EditAbsen2ViewProps {
  payload: { idAktivitas: string };
  classes: Kelas[];
  activities: Aktivitas[];
  absences: AbsenRecord[];
  onNavigate: (view: string, payload?: any) => void;
  onUpdateAbsences: React.Dispatch<React.SetStateAction<AbsenRecord[]>>;
  onUpdateAbsence?: (record: AbsenRecord) => Promise<void>;
}

export default function EditAbsen2View({
  payload,
  classes,
  activities,
  absences,
  onNavigate,
  onUpdateAbsences,
  onUpdateAbsence
}: EditAbsen2ViewProps) {
  const [activePopoverMhs, setActivePopoverMhs] = useState<string | null>(null);
  const [showStatusAlert, setShowStatusAlert] = useState<string>('');
  const [classStudents, setClassStudents] = useState<User[]>([]);
  const [loadingStudents, setLoadingStudents] = useState<boolean>(false);
  const [studentsError, setStudentsError] = useState<string | null>(null);

  const activityId = payload.idAktivitas;
  const currentActivity = activities.find((a) => a.idAktivitas === activityId);

  // Extract Kode Kelas from activity idAktivitas parts (keeps your original logic)
  let classId = '';
  if (currentActivity) {
    const parts = currentActivity.idAktivitas.split('-');
    if (parts.length >= 6) {
      classId = parts.slice(2).join('-');
    }
  }

  const currentClass = classes.find((c) => c.kodeKelas === classId);

  // Fetch enrolled students from backend when we have the class
  useEffect(() => {
    if (!currentClass) {
      setClassStudents([]);
      return;
    }

    let cancelled = false;
    const kodeKelas = currentClass.kodeKelas;

    setLoadingStudents(true);
    setStudentsError(null);

    fetch(`/php-source/get_class_members.php?kodeKelas=${encodeURIComponent(kodeKelas)}`)
      .then((res) => {
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        return res.json();
      })
      .then((data: User[]) => {
        if (!cancelled) {
          setClassStudents(Array.isArray(data) ? data : []);
        }
      })
      .catch((err) => {
        if (!cancelled) {
          console.error('Failed to load class members', err);
          setStudentsError('Gagal memuat daftar mahasiswa.');
          setClassStudents([]);
        }
      })
      .finally(() => {
        if (!cancelled) setLoadingStudents(false);
      });

    return () => {
      cancelled = true;
    };
  }, [currentClass]);

  if (!currentActivity || !currentClass) {
    return (
      <div className="bg-red-50 text-red-700 p-4 rounded-xl text-xs">
        Data Aktivitas atau Kelas tidak ditemukan! ID: {activityId}
      </div>
    );
  }

  // Helper to create YYYY-MM-DD HH:MM timestamp (same format as QR scan)
  const nowTime = () => {
    const now = new Date();
    const date = `${String(now.getFullYear())}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
    const time = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
    return `${date} ${time}`;
  };

  // Handle a direct status change in main array state and persist if single-record updater exists
  const handleUpdateStatus = async (studentId: string, itemStatus: 'hadir' | 'sakit' | 'izin' | 'alfa') => {
    const formattedTime = itemStatus === 'hadir' ? nowTime() : undefined;

    // Find index of existing attendance record (match composite key)
    const existingIndex = absences.findIndex(
      (ab) => ab.idUser === studentId && ab.idAktivitas === activityId && ab.kodeKelas === currentClass.kodeKelas
    );

    let updatedAbsences = [...absences];

    if (existingIndex > -1) {
      // Modify existing
      updatedAbsences[existingIndex] = {
        ...updatedAbsences[existingIndex],
        status: itemStatus,
        waktuAbsen: formattedTime
      };
    } else {
      // Create new record
      const newRecord: AbsenRecord = {
        kodeKelas: currentClass.kodeKelas,
        idUser: studentId,
        idAktivitas: activityId,
        status: itemStatus,
        waktuAbsen: formattedTime
      };
      updatedAbsences.unshift(newRecord);
    }

    // Determine the changed record
    const changedRecord = updatedAbsences.find(
      (ab) => ab.idUser === studentId && ab.idAktivitas === activityId && ab.kodeKelas === currentClass.kodeKelas
    )!;

    try {
      if (onUpdateAbsence) {
        // Persist single record via parent handler (App.tsx should call backend)
        await onUpdateAbsence(changedRecord);
      }
      // Update local canonical state via setter
      onUpdateAbsences(updatedAbsences);

      setActivePopoverMhs(null);
      const mhsName = classStudents.find((s) => s.id === studentId)?.nama || studentId;
      setShowStatusAlert(`Status ${mhsName} berhasil diubah menjadi ${itemStatus.toUpperCase()}!`);
      setTimeout(() => setShowStatusAlert(''), 3000);
    } catch (err) {
      console.error('Persist error', err);
      setShowStatusAlert('Gagal menyimpan perubahan. Coba lagi.');
      setTimeout(() => setShowStatusAlert(''), 3000);
    }
  };

  // Get current student status badge indicators matching mockup design
  const getStatusVisuals = (studentId: string) => {
    const record = absences.find(
      (ab) => ab.idUser === studentId && ab.idAktivitas === activityId && ab.kodeKelas === currentClass.kodeKelas
    );
    if (!record) return { letter: 'A', colorClass: 'bg-rose-500 text-white', label: 'Alfa', time: 'Belum absen' };

    switch (record.status) {
      case 'hadir':
        return { letter: 'H', colorClass: 'bg-emerald-500 text-white', label: 'Hadir', time: record.waktuAbsen ? ` ${record.waktuAbsen}` : ' --:--' };
      case 'sakit':
        return { letter: 'S', colorClass: 'bg-yellow-500 text-white', label: 'Sakit', time: 'Sakit Medis' };
      case 'izin':
        return { letter: 'I', colorClass: 'bg-orange-500 text-white', label: 'Izin', time: 'Izin Tertulis' };
      default:
        return { letter: 'A', colorClass: 'bg-rose-500 text-white', label: 'Alfa', time: 'Belum absen' };
    }
  };

  return (
    <div className="space-y-6">
      {/* Navigation trigger button */}
      <button
        onClick={() => onNavigate('DOSEN_EDIT_1', { kodeKelas: currentClass.kodeKelas })}
        className="flex items-center gap-2 text-xs font-bold text-brand-primary bg-purple-50 hover:bg-purple-100 py-2 px-4 rounded-xl cursor-pointer transition-all self-start"
      >
        <ArrowLeft size={14} />
        <span>Kembali ke Sesi Pertemuan</span>
      </button>

      {/* Course outline title bar card */}
      <div className="bg-white rounded-2xl p-6 border border-slate-100 custom-shadow">
        <h2 className="text-xl font-extrabold text-slate-800 tracking-tight">{currentClass.namaMatkul}</h2>
        <p className="text-sm font-extrabold text-brand-primary font-mono select-all mt-1">{currentClass.kodeKelas}</p>
        <p className="text-xs text-slate-500 mt-2 font-medium">
          Materi: <span className="font-semibold italic text-slate-700">"{currentActivity.aktivitas}"</span> ({currentActivity.tanggal})
        </p>
      </div>

      {showStatusAlert && (
        <div className="bg-emerald-50 border border-emerald-200 text-emerald-850 text-xs py-2.5 px-4 rounded-xl animate-pulse">
          ✔️ {showStatusAlert}
        </div>
      )}

      {/* Student list */}
      <div className="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-lg shadow-purple-600/5">
        <div className="p-4">
          {loadingStudents && <div className="text-xs text-slate-500">Memuat daftar mahasiswa...</div>}
          {studentsError && <div className="text-xs text-rose-600">{studentsError}</div>}
        </div>

        <div className="overflow-x-auto w-full">
          <table className="w-full border-collapse text-left">
            <thead>
              <tr className="bg-brand-primary text-white text-xs font-bold">
                <th className="p-4 pl-6 uppercase tracking-wider">Nama Mahasiswa</th>
                <th className="p-4 uppercase tracking-wider">NPM</th>
                <th className="p-4 uppercase tracking-wider">Tanggal & Waktu</th>
                <th className="p-4 uppercase tracking-wider text-center">Status</th>
                <th className="p-4 uppercase tracking-wider text-center w-36">Edit Absen</th>
              </tr>
            </thead>
            <tbody>
              {classStudents.map((student) => {
                const statusInfo = getStatusVisuals(student.id);
                const isPopoverOpen = activePopoverMhs === student.id;

                return (
                  <tr key={student.id} className="border-b border-slate-100 hover:bg-slate-50/40 relative">
                    <td className="p-4 pl-6 font-bold text-slate-800 text-xs">{student.nama}</td>
                    <td className="p-4 font-mono text-slate-500 text-xs font-medium">{student.id}</td>
                    <td className="p-4 text-xs font-medium text-slate-600">
                      <div className="flex items-center gap-1.5 text-[11px]">
                        <Clock size={12} className="text-slate-400" />
                        <span>{statusInfo.time}</span>
                      </div>
                    </td>
                    <td className="p-4">
                      <div className="flex justify-center">
                        <span className={`w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs ${statusInfo.colorClass} shadow-sm cursor-help`} title={statusInfo.label}>
                          {statusInfo.letter}
                        </span>
                      </div>
                    </td>
                    <td className="p-4 text-center relative">
                      <button
                        onClick={() => setActivePopoverMhs(isPopoverOpen ? null : student.id)}
                        className="w-8 h-8 rounded-lg bg-blue-500 hover:bg-blue-600 active:scale-95 text-white flex items-center justify-center mx-auto cursor-pointer transition-all shadow-sm shadow-blue-500/10"
                        title="Ubah Status"
                      >
                        <Edit size={14} />
                      </button>

                      {isPopoverOpen && (
                        <>
                          <div className="fixed inset-0 z-40" onClick={() => setActivePopoverMhs(null)} />
                          <div className="absolute right-12 top-0 mt-2 bg-white border border-slate-200 rounded-xl shadow-xl p-2.5 z-50 flex flex-col gap-1 w-32 animate-scaleUp">
                            <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center border-b border-slate-50 pb-1.5 mb-1">Set Status:</p>
                            <button onClick={() => handleUpdateStatus(student.id, 'hadir')} className="w-full text-left font-bold text-[11px] py-1.5 px-3 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 cursor-pointer transition-colors">🟢 Hadir</button>
                            <button onClick={() => handleUpdateStatus(student.id, 'sakit')} className="w-full text-left font-bold text-[11px] py-1.5 px-3 rounded-lg bg-yellow-50 hover:bg-yellow-100 text-yellow-700 cursor-pointer transition-colors">🟡 Sakit</button>
                            <button onClick={() => handleUpdateStatus(student.id, 'izin')} className="w-full text-left font-bold text-[11px] py-1.5 px-3 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-700 cursor-pointer transition-colors">🟠 Izin</button>
                            <button onClick={() => handleUpdateStatus(student.id, 'alfa')} className="w-full text-left font-bold text-[11px] py-1.5 px-3 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 cursor-pointer transition-colors">🔴 Alfa</button>
                          </div>
                        </>
                      )}
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
