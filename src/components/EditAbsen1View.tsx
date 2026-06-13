import React from 'react';
import { User, Kelas, Aktivitas, AbsenRecord } from '../types';
import { ArrowLeft, Edit2, Calendar } from 'lucide-react';

interface EditAbsen1ViewProps {
  payload: { kodeKelas: string };
  user: User;
  classes: Kelas[];
  activities: Aktivitas[];
  onNavigate: (view: string, payload?: any) => void;
  onInsertAbsence?: (record: AbsenRecord) => Promise<void>; // <-- added optional prop
}

export default function EditAbsen1View({
  payload,
  user,
  classes,
  activities,
  onNavigate,
  onInsertAbsence
}: EditAbsen1ViewProps) {
  const classId = payload.kodeKelas;
  const currentClass = classes.find((c) => c.kodeKelas === classId);

  if (!currentClass) {
    return (
      <div className="bg-red-50 text-red-700 p-4 rounded-xl text-xs">
        Kelas tidak ditemukan!
      </div>
    );
  }

  // Find all activities associated with this class ID ordered by date (Pertemuan 1, 2, 3...)
  const classActivities = activities
    .filter((a) => {
      const parts = a.idAktivitas.split('-');
      if (parts.length >= 6) {
        return parts.slice(2).join('-') === classId;
      }
      return false;
    })
    .sort((a, b) => new Date(a.tanggal).getTime() - new Date(b.tanggal).getTime());

  return (
    <div className="space-y-6">
      
      {/* Back button */}
      <button
        onClick={() => onNavigate('DOSEN_MATA_KULIAH')}
        className="flex items-center gap-2 text-xs font-bold text-brand-primary bg-purple-50 hover:bg-purple-100 py-2 px-4 rounded-xl cursor-pointer transition-all self-start"
      >
        <ArrowLeft size={14} />
        <span>Kembali ke Mata Kuliah</span>
      </button>

      {/* Meta course summary card exactly as seen in mockup Edit Absen-1 */}
      <div className="bg-white rounded-2xl p-6 border border-slate-100 custom-shadow space-y-3">
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm text-slate-700">
          <div className="flex items-center sm:border-r border-slate-100 pr-4">
            <span className="font-bold text-slate-500 w-32 shrink-0">Dosen Pengampu</span>
            <span className="text-slate-400 mr-2">:</span>
            <span className="font-bold text-slate-800">{user.nama}</span>
          </div>
          <div className="flex items-center sm:border-r border-slate-100 px-0 sm:px-4">
            <span className="font-bold text-slate-500 w-32 shrink-0">Mata Kuliah</span>
            <span className="text-slate-400 mr-2">:</span>
            <span className="font-bold text-slate-800">{currentClass.namaMatkul}</span>
          </div>
          <div className="flex items-center px-0 sm:px-4">
            <span className="font-bold text-slate-500 w-24 shrink-0">SKS</span>
            <span className="text-slate-400 mr-2">:</span>
            <span className="font-extrabold text-brand-secondary">{currentClass.sks} sks</span>
          </div>
        </div>
      </div>

      {/* Main Meetings Card with blue outline borders */}
      <div className="bg-white rounded-2xl border-2 border-blue-500/80 overflow-hidden shadow-lg shadow-purple-600/5">
        <div className="overflow-x-auto w-full">
          <table className="w-full border-collapse">
            <thead>
              <tr className="bg-brand-primary text-white text-left font-bold text-xs">
                <th className="p-4 pl-6 uppercase tracking-wider w-24">Pertemuan</th>
                <th className="p-4 uppercase tracking-wider min-w-[180px]">Tanggal & Waktu</th>
                <th className="p-4 uppercase tracking-wider">Aktivitas</th>
                <th className="p-4 uppercase tracking-wider text-center w-24">Edit</th>
              </tr>
            </thead>
            <tbody>
              {classActivities.map((meet, index) => {
                const dateObj = new Date(meet.tanggal);
                
                // Format in local Indonesian words (e.g. 2 April 2026)
                const monthNames = [
                  'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                const formattedDateStr = `${dateObj.getDate()} ${monthNames[dateObj.getMonth()]} ${dateObj.getFullYear()}`;

                return (
                  <tr key={meet.idAktivitas} className="border-b border-slate-100 hover:bg-slate-50/50 transition-colors">
                    <td className="p-4 pl-6 font-bold text-slate-700 text-xs">
                      {index + 1}
                    </td>
                    <td className="p-4 text-xs font-semibold text-slate-800">
                      <div className="flex items-center gap-2">
                        <Calendar size={13} className="text-slate-400" />
                        <span>{formattedDateStr}, Pukul 07.30</span>
                      </div>
                    </td>
                    <td className="p-4 text-xs text-slate-500 italic max-w-md truncate">
                      {meet.aktivitas || 'Tidak ada catatan aktivitas'}
                    </td>
                    <td className="p-4 text-center">
                      <div className="flex items-center justify-center gap-2">
                        <button
                          onClick={() => onNavigate('DOSEN_EDIT_2', { idAktivitas: meet.idAktivitas })}
                          className="w-8 h-8 rounded-lg bg-blue-500 hover:bg-blue-600 active:scale-95 text-white flex items-center justify-center transition-all cursor-pointer"
                          title="Edit Absen Kelas"
                        >
                          <Edit2 size={14} />
                        </button>
                        <button
                          onClick={() => {
                            if (window.confirm('Apakah Anda yakin ingin menghapus pertemuan ini beserta seluruh data absennya?')) {
                              fetch(`/php-source/delete_activity.php`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ idAktivitas: meet.idAktivitas })
                              })
                              .then(res => res.json())
                              .then(res => {
                                if (res.success) {
                                  alert('Pertemuan berhasil dihapus. Silakan refresh halaman.');
                                  window.location.reload();
                                } else {
                                  alert('Gagal menghapus pertemuan.');
                                }
                              }).catch(err => {
                                alert('Terjadi kesalahan jaringan.');
                                console.error(err);
                              });
                            }
                          }}
                          className="w-8 h-8 rounded-lg bg-red-500 hover:bg-red-600 active:scale-95 text-white flex items-center justify-center transition-all cursor-pointer"
                          title="Hapus Pertemuan"
                        >
                          <span className="text-sm font-bold">×</span>
                        </button>
                      </div>
                    </td>
                  </tr>
                );
              })}

              {classActivities.length === 0 && (
                <tr>
                  <td colSpan={4} className="text-center text-slate-400 text-xs py-12 italic">
                    Belum ada riwayat perkuliahan/aktivitas untuk mata kuliah ini.
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>

    </div>
  );
}
