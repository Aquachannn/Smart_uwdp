import React, { useState, useEffect, useCallback } from 'react';
import { User, Role, Kelas, Aktivitas, AbsenRecord } from '../types';
import { Scan, BookOpen, Clock, Calendar, CheckSquare, XCircle, ChevronRight, UserCheck } from 'lucide-react';
import { Html5Qrcode } from 'html5-qrcode';

interface LecturerDashboardProps {
  user: User;
  classes: Kelas[];
  activities: Aktivitas[];
  absences: AbsenRecord[];
  onNavigate: (view: string, payload?: any) => void;
  onUpdateAbsences: (records: AbsenRecord[]) => void;
  onUpdateActivities: (activities: Aktivitas[]) => void;
  onInsertAbsence?: (record: AbsenRecord) => Promise<void>;
  onUpdateAbsence?: (record: AbsenRecord) => Promise<void>;
}

export default function LecturerDashboard({
  user,
  classes,
  activities,
  absences,
  onNavigate,
  onUpdateAbsences,
  onUpdateActivities,
  onInsertAbsence,
  onUpdateAbsence
}: LecturerDashboardProps) {
  const [cameraActive, setCameraActive] = useState<boolean>(false);
  const [scanMessage, setScanMessage] = useState<string>('');
  const [scanner, setScanner] = useState<Html5Qrcode | null>(null);

  // Local cache for user lookups (id -> User)
  const [userCache, setUserCache] = useState<Record<string, User>>({});
  const [loadingUsers, setLoadingUsers] = useState<Record<string, boolean>>({});

  // Pembersihan otomatis saat komponen ditutup
  useEffect(() => {
    return () => {
      if (scanner && (scanner as any).isScanning) {
        scanner.stop().catch(console.error);
      }
    };
  }, [scanner]);

  // Find the active class details (Aktivitas status = 1)
  const activeActivity = activities.find((a) => a.status === true);
  
  // Extract kodeKelas from activeActivity ID (e.g., '02-04-42-301-P-2024' -> '42-301-P-2024')
  let activeClassId = '';
  if (activeActivity) {
    const parts = activeActivity.idAktivitas.split('-');
    if (parts.length >= 6) {
      activeClassId = parts.slice(2).join('-');
    }
  }

  const activeClass = classes.find((c) => c.kodeKelas === activeClassId);

  // Filter current absences for this active activity and deduplicate by idUser
  const activeAbsencesMap = new Map();
  absences.forEach((ab) => {
    if (ab.idAktivitas === activeActivity?.idAktivitas) {
      if (!activeAbsencesMap.has(ab.idUser)) {
        activeAbsencesMap.set(ab.idUser, ab);
      }
    }
  });
  const activeAbsences = Array.from(activeAbsencesMap.values());

  // Total students enrolled in this class (if you have a real count, replace this)
  const classEnrollmentCount = 7;

  // Ensure a user is cached; fetch from backend if missing
  const ensureUserCached = useCallback(async (id: string) => {
    if (!id) return null;
    if (userCache[id]) return userCache[id];
    if (loadingUsers[id]) return null;

    setLoadingUsers(prev => ({ ...prev, [id]: true }));
    try {
      const res = await fetch(`/php-source/get_user.php?id=${encodeURIComponent(id)}`);
      if (!res.ok) throw new Error(`HTTP ${res.status}`);
      const data: User = await res.json();
      if (data && data.id) {
        setUserCache(prev => ({ ...prev, [id]: data }));
        return data;
      } else {
        return null;
      }
    } catch (err) {
      console.error('Failed to fetch user', id, err);
      return null;
    } finally {
      setLoadingUsers(prev => ({ ...prev, [id]: false }));
    }
  }, [userCache, loadingUsers]);

  // Preload users for activeAbsences (so table shows names)
    useEffect(() => {
    if (activeAbsences.length === 0) return;
    activeAbsences.forEach(ab => {
      if (!userCache[ab.idUser] && !loadingUsers[ab.idUser]) {
        ensureUserCached(ab.idUser);
      }
    });
    // Intentionally depend only on activeAbsences and ensureUserCached
    // so we attempt to preload when the active list changes.
  }, [activeAbsences, ensureUserCached]);


  // Handle closing the attendance session
  const handleCloseAbsen = async () => {
    if (activeActivity) {
      const updated = activities.map((a) =>
        a.idAktivitas === activeActivity.idAktivitas ? { ...a, status: false } : a
      );
      onUpdateActivities(updated);
      setScanMessage('Sesi absensi kelas telah berhasil ditutup.');
      setTimeout(() => setScanMessage(''), 3000);
    }
  };

  // Helper to create HH:MM timestamp
const nowTime = () => {
  const now = new Date();
  const date = `${String(now.getFullYear())}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
  const time = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
  return `${date} ${time}`;
};


  const processingScansRef = React.useRef<Set<string>>(new Set());

  // Real-time clock
  const [currentTime, setCurrentTime] = useState<Date>(new Date());
  useEffect(() => {
    const timer = setInterval(() => setCurrentTime(new Date()), 1000);
    return () => clearInterval(timer);
  }, []);

  const formattedRealTime = currentTime.toLocaleDateString('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit'
  }).replace(/\./g, ':');

  const absencesRef = React.useRef(absences);
  React.useEffect(() => { absencesRef.current = absences; }, [absences]);

  // Logika memproses teks dari QR Code
  const handleProcessScan = async (decodedText: string) => {
    if (!activeActivity || !activeClass) return;

    // Format QR: ID_User-Kode_Matkul-Random
    const parts = decodedText.split('-');
    if (parts.length < 3) {
      setScanMessage('⚠️ Format QR Code tidak valid!');
      return;
    }

    const studentId = parts[0];
    const scannedMatkul = `${parts[1]}-${parts[2]}`;

    // Cek jika sedang diproses untuk mencegah duplicate fetch (race condition)
    if (processingScansRef.current.has(studentId)) return;

    // Validasi apakah QR sesuai dengan mata kuliah yang sedang aktif
    if (scannedMatkul !== activeClass.kodeMatkul) {
      setScanMessage('⚠️ QR Code bukan untuk mata kuliah ini!');
      return;
    }

    processingScansRef.current.add(studentId);

    try {
      const res = await fetch('/php-source/scan_qr.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          qrString: decodedText,
          idAktivitas: activeActivity.idAktivitas,
          kodeKelas: activeClassId
        })
      });
      const json = await res.json();
      
      if (json.success) {
        // Optimistically update
        const newRecord: AbsenRecord = {
          kodeKelas: activeClassId,
          idUser: studentId,
          idAktivitas: activeActivity.idAktivitas,
          status: 'hadir',
          waktuAbsen: json.timeStr || nowTime(),
          nama: json.studentName || studentId
        };
        
        // Coba pre-cache user name if available
        if (json.studentName) {
           setUserCache(prev => ({ ...prev, [studentId]: { id: studentId, nama: json.studentName, username: studentId, role: Role.Mahasiswa, detail: studentId } }));
        }

        const filtered = absencesRef.current.filter(a => !(a.idUser === studentId && a.idAktivitas === activeActivity.idAktivitas));
        absencesRef.current = [newRecord, ...filtered];
        onUpdateAbsences(absencesRef.current);
        setScanMessage(json.message);
        
        // Silently reload absences so server dictates truth
        fetch('/php-source/get_absences.php')
          .then(res => res.json())
          .then(data => onUpdateAbsences(data))
          .catch(() => {});
          
      } else {
        setScanMessage(json.message);
      }

    } catch (err) {
      console.error('Scan failed', err);
      setScanMessage('❌ Gagal memverifikasi QR. Coba lagi.');
    } finally {
      setTimeout(() => processingScansRef.current.delete(studentId), 3000);
    }
  };



  // Menyalakan / Mematikan Kamera asli
  const handleToggleCamera = async () => {
    setScanMessage('');
    
    if (cameraActive) {
      if (scanner) {
        await scanner.stop();
        setScanner(null);
      }
      setCameraActive(false);
    } else {
      setCameraActive(true);
      // Tunggu render DOM div#reader selesai sebelum inisialisasi
      setTimeout(() => {
        const html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(
          { facingMode: "environment" },
          // Memperbesar area deteksi scan (qrbox) agar lebih mudah dideteksi
          { fps: 15, qrbox: (vw, vh) => {
              const minEdge = Math.min(vw, vh);
              return { width: Math.floor(minEdge * 0.8), height: Math.floor(minEdge * 0.8) };
          } },
          (text) => handleProcessScan(text),
          () => {} // abaikan log error per frame
        ).then(() => setScanner(html5QrCode))
         .catch(err => {
           console.error(err);
           setScanMessage('❌ Gagal mengakses kamera. Berikan izin di browser.');
           setCameraActive(false);
         });
      }, 100);
    }
  };

  // Simulate scanning a student's QR code
  return (
    <div className="space-y-6">
      
      {/* Small Date Indicator matches mockup top-left */}
      <div className="flex items-center gap-2 text-xs font-semibold text-slate-500 bg-slate-100 rounded-lg px-3 py-1.5 w-fit">
        <Calendar size={13} />
        <span>{formattedRealTime}</span>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        {/* Left Side: QR Scanner Module */}
        <div className="lg:col-span-7 bg-white rounded-2xl p-6 custom-shadow border border-slate-100">
          <div className="text-center space-y-2 mb-6">
            <div className="w-12 h-12 rounded-xl bg-purple-50 text-brand-primary flex items-center justify-center mx-auto shadow-sm">
              <Scan size={24} />
            </div>
            <h3 className="font-bold text-lg text-slate-800">Pemindai QR</h3>
          </div>

          {/* Camera Visual stream box */}
          <div className={`relative h-64 rounded-2xl border-2 transition-all flex flex-col justify-center items-center overflow-hidden ${cameraActive ? 'border-brand-primary bg-slate-950 text-white' : 'border-dashed border-slate-300 bg-slate-50 text-slate-400'}`}>
            
            {/* Wadah Pemindai Asli */}
            <div id="reader" className={`w-full h-full ${!cameraActive ? 'hidden' : ''}`}></div>

            {!cameraActive && (
              <>
                <svg className="w-12 h-12 text-slate-300 mb-2" fill="none" stroke="currentColor" strokeWidth="1.5" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" id="camera-svg-path" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                  <path strokeLinecap="round" strokeLinejoin="round" id="camera-eye-path" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                </svg>
                <p className="font-bold text-slate-600 text-sm">Arahkan QR Code Anda</p>
                <p className="text-[11px] text-slate-400 mt-1">Arahkan kamera dosen ke QR mahasiswa yang dibuat dari akun mahasiswa.</p>
              </>
            )}

          </div>

          <div className="mt-4 flex flex-col items-center justify-center gap-4">
            <button
              onClick={handleToggleCamera}
              className={`py-2.5 px-6 rounded-xl text-xs font-bold transition-all cursor-pointer shadow-sm ${cameraActive ? 'bg-slate-800 hover:bg-slate-700 text-slate-100' : 'bg-brand-primary hover:bg-brand-secondary text-white'}`}
            >
              {cameraActive ? 'Reset / Tutup Kamera' : 'Buka Kamera'}
            </button>

            {/* Simulated success/error alerts */}
            {scanMessage && (
              <div className={`w-full text-center py-2.5 px-4 rounded-xl text-xs font-medium ${scanMessage.includes('✔️') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200'}`}>
                {scanMessage}
              </div>
            )}
          </div>
        </div>

        {/* Right Side: Active Class Details */}
        <div className="lg:col-span-5 bg-white rounded-2xl p-6 custom-shadow border border-slate-100 flex flex-col">
          <h3 className="font-bold text-slate-800 text-base mb-4 flex items-center gap-2">
            <BookOpen size={18} className="text-brand-primary" />
            <span>Kelas Berjalan</span>
          </h3>

          {activeActivity && activeClass ? (
            <div className="bg-purple-50/60 border border-purple-100 rounded-2xl p-5 relative flex-1 flex flex-col justify-between">
              
              {/* Pulse status indicator top right */}
              <div className="absolute right-4 top-4 flex items-center gap-1.5 bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
                <span className="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                <span>AKTIF</span>
              </div>

              <div className="space-y-3">
                <div>
                  <h4 className="text-base font-extrabold text-slate-800 leading-tight">
                    {activeClass.namaMatkul}
                  </h4>
                  <p className="text-xs font-bold text-brand-secondary font-mono mt-1">
                    {activeClass.kodeKelas} (Kelas {activeClass.namaKelas})
                  </p>
                </div>

                <div className="flex flex-wrap gap-4 text-xs text-slate-600">
                  <div className="flex items-center gap-1.5">
                    <Clock size={13} className="text-slate-400" />
                    <span>07:30 - 09:10</span>
                  </div>
                  <div className="flex items-center gap-1.5">
                    <UserCheck size={13} className="text-slate-400" />
                    <span>Ratio Hadir: {activeAbsences.length} / {classEnrollmentCount} mhs</span>
                  </div>
                </div>

                <div className="bg-white/80 border border-purple-100 rounded-xl p-3 text-xs leading-relaxed">
                  <p className="font-bold text-slate-700">Aktivitas Hari Ini:</p>
                  <p className="text-slate-500 italic mt-0.5">{activeActivity.aktivitas}</p>
                </div>
              </div>

              {/* Action buttons matching mockup */}
              <div className="flex gap-2.5 mt-6 pt-4 border-t border-purple-100">
                <button
                  onClick={() => onNavigate('DOSEN_EDIT_2', { idAktivitas: activeActivity.idAktivitas })}
                  className="flex-1 bg-brand-primary hover:bg-brand-secondary text-white text-xs font-bold py-2 px-3 rounded-lg text-center cursor-pointer transition-colors"
                >
                  Edit 
                </button>
                <button
                  onClick={handleCloseAbsen}
                  className="flex-1 bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold py-2 px-3 rounded-lg text-center cursor-pointer transition-colors"
                >
                  Tutup Absen
                </button>
              </div>

            </div>
          ) : (
            <div className="flex-1 flex flex-col items-center justify-center text-center p-8 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
              <span className="text-3xl mb-2">📭</span>
              <p className="text-sm font-semibold text-slate-600">Tidak ada kelas aktif</p>
              <p className="text-xs text-slate-400 max-w-xs mt-1">
                Silakan buka menu <span className="font-bold text-brand-primary">Mata Kuliah</span> lalu pilih kelas dan klik <span className="font-semibold text-emerald-600">"Mulai Absen"</span> untuk memulai kelas hari ini.
              </p>
            </div>
          )}
        </div>

      </div>

      {/* Absen Check-in list (Log Table matching bottom layout) */}
      <div className="bg-white rounded-2xl p-6 custom-shadow border border-slate-100">
        <h3 className="font-bold text-slate-800 text-base mb-4">Absen</h3>
        
        <div className="overflow-x-auto w-full">
          <table className="w-full border-collapse">
            <thead>
              <tr className="border-b border-slate-100 text-left">
                <th className="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider pl-2">Mahasiswa</th>
                <th className="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">NPM</th>
                <th className="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Status</th>
                <th className="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Waktu</th>
              </tr>
            </thead>
            <tbody>
              {activeAbsences.length > 0 ? (
                  activeAbsences.map((ab) => {
  const student = userCache[ab.idUser];
  const abAny = ab as AbsenRecord & { nama?: string };

  const displayName = student?.nama || abAny.nama || (loadingUsers[ab.idUser] ? 'Memuat...' : 'Unknown');
  const avatarLetter = (student?.nama || abAny.nama || '').charAt(0) || (loadingUsers[ab.idUser] ? '…' : '?');

  return (
    <tr key={ab.idUser} className="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
      <td className="py-3 px-2">
        <div className="flex items-center gap-3">
          <div className="w-8 h-8 rounded-full bg-brand-primary text-white flex items-center justify-center font-bold text-xs shadow-sm">
            {avatarLetter}
          </div>
          <div>
            <p className="text-xs font-bold text-slate-800">{displayName}</p>
          </div>
        </div>
      </td>

      <td className="py-3 text-xs font-mono text-slate-600 font-medium">
        {ab.idUser}
      </td>

      <td className="py-3 text-center">
        <span className="inline-block bg-emerald-100 text-emerald-800 hover:bg-emerald-200 text-[11px] font-bold px-3 py-1 rounded-full border border-emerald-200/50">
          {ab.status === 'hadir' ? 'Hadir' : ab.status === 'sakit' ? 'Sakit' : ab.status === 'izin' ? 'Izin' : 'Alfa'}
        </span>
      </td>

      <td className="py-3 text-xs font-semibold text-slate-500">
        {ab.waktuAbsen || '07:45'}
      </td>
    </tr>
  );
})

              ) : (
                <tr>
                  <td colSpan={4} className="text-center text-slate-400 text-xs py-10">
                    {activeActivity ? 'Belum ada mahasiswa yang memindai QR absen di kelas aktif ini.' : 'Sesi absen ditutup. Tidak ada logs terbaru.'}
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
