import React, { useEffect, useState } from 'react';
import { User, Kelas, Aktivitas } from '../types';
import { Book, Edit3, Plus, MapPin, Compass, AlertTriangle, Loader2 } from 'lucide-react';
import { CAMPUS_LAT, CAMPUS_LNG, MAX_RADIUS_METERS, getDistanceFromLatLonInKm, getCurrentLocation } from '../utils';


interface MataKuliahViewProps {
  user: User;
  classes: Kelas[];
  activities: Aktivitas[];
  onNavigate: (view: string, payload?: any) => void;
  onUpdateActivities: (activities: Aktivitas[]) => void;
}

export default function MataKuliahView({
  user,
  classes,
  activities,
  onNavigate,
  onUpdateActivities
}: MataKuliahViewProps) {
  const [showModal, setShowModal] = useState<boolean>(false);
  const [selectedClass, setSelectedClass] = useState<Kelas | null>(null);
  const [activityTopic, setActivityTopic] = useState<string>('');
  const [loadingLocation, setLoadingLocation] = useState<boolean>(false);
  const [distance, setDistance] = useState<number | null>(null);
  const [gpsError, setGpsError] = useState<string>('');

  // Debug: inspect incoming props to confirm schema and values
useEffect(() => {
  // temporary debug: expose component props to window for inspection
  (window as any).__DEBUG_USER__ = user;
  (window as any).__DEBUG_CLASSES__ = classes;
  console.log('Debug values exported to window.__DEBUG_USER__ and window.__DEBUG_CLASSES__');
  return () => {
    try {
      delete (window as any).__DEBUG_USER__;
      delete (window as any).__DEBUG_CLASSES__;
    } catch {}
  };
}, [user, classes]);


  // Robust lecturerClasses detection (handles different field names and types)
  const lecturerClasses = (classes || []).filter(c => String(c.ID_User) === String(user.id));

  const handleOpenMulaiAbsen = (kelas: Kelas) => {
    setSelectedClass(kelas);
    setActivityTopic('');
    setDistance(null);
    setGpsError('');
    setShowModal(true);
  };

  const handleStartClass = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedClass || !activityTopic.trim()) return;

    setLoadingLocation(true);
    setGpsError('');

    let distMeters = 0;
    try {
      const position = await getCurrentLocation();
      const lat = position.coords.latitude;
      const lng = position.coords.longitude;
      
      const distKm = getDistanceFromLatLonInKm(lat, lng, CAMPUS_LAT, CAMPUS_LNG);
      distMeters = Math.round(distKm * 1000);
      setDistance(distMeters);

      if (distMeters > MAX_RADIUS_METERS) {
        setGpsError(
          `⚠️ Gagal memulai absensi! Jarak perangkat Anda adalah ${distMeters.toLocaleString(
            'id-ID'
          )} meter dari titik kelas. Anda harus berada dalam radius ${MAX_RADIUS_METERS} meter!`
        );
        setLoadingLocation(false);
        return;
      }
    } catch (err: any) {
      setGpsError(`⚠️ Gagal mendapatkan lokasi: ${err.message}. Pastikan Anda memberikan izin akses lokasi.`);
      setLoadingLocation(false);
      return;
    }

    setLoadingLocation(false);

    const todayStr = new Date().toISOString().split('T')[0];
    const todayActivities = activities.filter(
      act => act.tanggal === todayStr && act.idAktivitas.endsWith(selectedClass.kodeKelas)
    );

    if (todayActivities.length >= 2) {
      setGpsError(
        `⚠️ Batas maksimal tercapai! Anda hanya dapat memulai absensi maksimal 2 kali sehari untuk mata kuliah ini.`
      );
      return;
    }

    const updatedActivities = activities.map((act) => ({
      ...act,
      status: false
    }));

    const today = new Date();
    const day = String(today.getDate()).padStart(2, '0');
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const hours = String(today.getHours()).padStart(2, '0');
    const minutes = String(today.getMinutes()).padStart(2, '0');
    const seconds = String(today.getSeconds()).padStart(2, '0');
    
    // Format: DDHH-MMSS-Kode_Kelas to ensure it is unique but still has exactly 2 segments before the class code
    const newActivityId = `${day}${hours}-${minutes}${seconds}-${selectedClass.kodeKelas}`;

    const newActivity: Aktivitas = {
      idAktivitas: newActivityId,
      tanggal: today.toISOString().split('T')[0],
      aktivitas: activityTopic,
      status: true
    };

    onUpdateActivities([newActivity, ...updatedActivities]);
    setShowModal(false);
    onNavigate('DOSEN_DASHBOARD');
  };

   return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-xl font-extrabold text-slate-800">Mata Kuliah</h2>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {lecturerClasses.map((kelas) => (
          <div
            key={kelas.kodeKelas}
            className="bg-white rounded-2xl p-6 custom-shadow border border-slate-100 relative group overflow-hidden"
          >
            <div className="absolute right-5 top-5 flex items-center gap-2">
              <button
                onClick={() => onNavigate('DOSEN_REKAPAN', { kodeKelas: kelas.kodeKelas })}
                className="w-8 h-8 rounded-lg bg-brand-primary hover:bg-brand-secondary text-white flex items-center justify-center cursor-pointer transition-colors"
                title="Rekapan Absen"
              >
                <Book size={15} />
              </button>
              <button
                onClick={() => onNavigate('DOSEN_EDIT_1', { kodeKelas: kelas.kodeKelas })}
                className="w-8 h-8 rounded-lg bg-blue-500 hover:bg-blue-600 text-white flex items-center justify-center cursor-pointer transition-colors"
                title="Edit Absen"
              >
                <Edit3 size={15} />
              </button>
            </div>

            <div className="space-y-3 pr-16">
              <div>
                <h3 className="font-extrabold text-base text-slate-800 leading-tight">
  {kelas.namaMatkul}
</h3>
<p className="text-xs font-bold text-brand-primary font-mono mt-0.5">
  {kelas.kodeKelas} (Kelas {kelas.namaKelas})
</p>

              </div>

              <div className="text-xs text-slate-500 flex items-center gap-1.5 font-medium">
                <Compass size={13} className="text-slate-400" />
                <span>
                  Hari {kelas.hari}, {kelas.waktu}
                </span>
              </div>
            </div>

            <button
              onClick={() => handleOpenMulaiAbsen(kelas)}
              className="w-full mt-6 py-2 px-4 bg-emerald-500 hover:bg-emerald-600 active:scale-[0.99] text-white rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer shadow-sm transition-all"
            >
              <Plus size={14} />
              <span>Mulai Absen</span>
            </button>
          </div>
        ))}

        {lecturerClasses.length === 0 && (
          <p className="text-xs text-slate-400 text-center col-span-full py-12">
            Tidak ada mata kuliah milik dosen ini dalam basis data.
          </p>
        )}
      </div>

      {showModal && selectedClass && (
        <div className="fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center z-50 p-4 transition-all animate-fadeIn">
          <div className="bg-white rounded-2xl p-6 md:p-8 w-full max-w-md shadow-2xl border border-slate-100">
            <h3 className="text-lg font-bold text-slate-800">Mulai Absensi</h3>
            <p className="text-xs font-bold text-slate-400 mt-1 uppercase tracking-wider">
              {selectedClass.namaMatkul} — {selectedClass.namaKelas}
            </p>

            <form onSubmit={handleStartClass} className="mt-6 space-y-4">
              {gpsError && (
                <div className="bg-red-50 border border-red-200 text-red-700 text-xs py-3 px-4 rounded-xl leading-relaxed flex items-start gap-2">
                  <AlertTriangle size={16} className="shrink-0 mt-0.5" />
                  <span>{gpsError}</span>
                </div>
              )}

              <div className="space-y-1.5">
                <label className="text-xs font-bold text-slate-500 uppercase tracking-wider block">
                  Aktivitas Perkuliahan (Materi Hari Ini)
                </label>
                <input
                  type="text"
                  value={activityTopic}
                  onChange={(e) => setActivityTopic(e.target.value)}
                  placeholder="Contoh: Praktikum Relasi Database"
                  className="w-full h-11 border border-slate-200 rounded-xl px-3.5 text-sm focus:outline-none focus:border-brand-primary focus:ring-3 focus:ring-purple-100 transition-all text-slate-700"
                  required
                />
              </div>

              <div className="bg-purple-50/60 border border-purple-100 rounded-xl p-4 space-y-3">
                <div className="flex items-center gap-2 text-xs font-semibold text-brand-primary">
                  <MapPin size={14} />
                  <span>Geofencing Radius Kampus</span>
                </div>

                <div className="text-[11px] text-slate-500 space-y-1">
                  <div className="flex justify-between">
                    <span>Titik Koordinat Kelas:</span>
                    <span className="font-mono text-slate-700">
                      {CAMPUS_LAT}, {CAMPUS_LNG}
                    </span>
                  </div>
                  {distance !== null && (
                    <>
                      <div className="flex justify-between items-center bg-white p-2 rounded-lg border border-purple-100/50 mt-1.5">
                        <span className="font-medium">Status Geolocation:</span>
                        <span
                          className={`font-bold font-mono ${distance <= MAX_RADIUS_METERS ? 'text-emerald-600' : 'text-rose-500'}`}
                        >
                          {distance <= MAX_RADIUS_METERS ? `Inside Radius < ${MAX_RADIUS_METERS}m` : `Outside Radius > ${MAX_RADIUS_METERS}m`}
                        </span>
                      </div>
                      <div className="text-xs font-extrabold text-slate-700 pt-2 border-t border-purple-100/40 flex items-center justify-between">
                        <span>Jarak Perangkat:</span>
                        <span className={`text-[13px] ${distance <= MAX_RADIUS_METERS ? 'text-emerald-600' : 'text-rose-500'}`}>
                          {distance.toLocaleString('id-ID')} Meter
                        </span>
                      </div>
                    </>
                  )}
                </div>
              </div>

              <div className="flex gap-3 pt-2">
                <button
                  type="button"
                  onClick={() => setShowModal(false)}
                  className="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 active:scale-[0.98] text-slate-600 rounded-xl text-xs font-bold cursor-pointer transition-all"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  disabled={loadingLocation}
                  className="flex-1 py-2.5 bg-brand-primary hover:bg-brand-secondary active:scale-[0.98] disabled:bg-slate-400 text-white rounded-xl text-xs font-bold cursor-pointer transition-all flex items-center justify-center gap-2"
                >
                  {loadingLocation && <Loader2 size={14} className="animate-spin" />}
                  <span>{loadingLocation ? 'Memeriksa Lokasi...' : 'Mulai Kelas'}</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
    
  );
  
}
