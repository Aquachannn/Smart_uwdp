import React, { useState, useEffect } from 'react';
import { User, Role, Kelas, Aktivitas, AbsenRecord } from './types';

// Import Modular Page Views
import LoginView from './components/LoginView';
import LecturerDashboard from './components/LecturerDashboard';
import MataKuliahView from './components/MataKuliahView';
import RekapanView from './components/RekapanView';
import EditAbsen1View from './components/EditAbsen1View';
import EditAbsen2View from './components/EditAbsen2View';
import StudentDashboard from './components/StudentDashboard';

import { LogOut, LayoutDashboard, BookOpen } from 'lucide-react';

export default function App() {
  // Global App States - Reactive database arrays with localStorage fallback
  const [currentUser, setCurrentUser] = useState<User | null>(() => {
    try {
      const u = localStorage.getItem('smart_user');
      return u ? JSON.parse(u) : null;
    } catch {
      return null;
    }
  });

  const [currentView, setCurrentView] = useState<string>(() => {
    try {
      const u = localStorage.getItem('smart_user');
      if (!u) return 'LOGIN';
      const v = localStorage.getItem('smart_view');
      return v || (JSON.parse(u).role === 'd' ? 'DOSEN_DASHBOARD' : 'MAHASISWA_DASHBOARD');
    } catch {
      return 'LOGIN';
    }
  });

  const [navPayload, setNavPayload] = useState<any>(() => {
    try {
      const p = localStorage.getItem('smart_payload');
      return p ? JSON.parse(p) : null;
    } catch {
      return null;
    }
  });

  const [classes, setClasses] = useState<Kelas[]>([]);
  const [activities, setActivities] = useState<Aktivitas[]>([]);
  const [absences, setAbsences] = useState<AbsenRecord[]>([]);
  const [showWelcomePopup, setShowWelcomePopup] = useState<boolean>(false);

  // Sync session states to localStorage
  useEffect(() => {
    if (currentUser) {
      localStorage.setItem('smart_user', JSON.stringify(currentUser));
    } else {
      localStorage.removeItem('smart_user');
      localStorage.removeItem('smart_view');
      localStorage.removeItem('smart_payload');
    }
  }, [currentUser]);

  useEffect(() => {
    if (currentUser) {
      localStorage.setItem('smart_view', currentView);
    }
  }, [currentView, currentUser]);

  useEffect(() => {
    if (navPayload) {
      localStorage.setItem('smart_payload', JSON.stringify(navPayload));
    } else {
      localStorage.removeItem('smart_payload');
    }
  }, [navPayload]);

  // Load data from PHP backend
  useEffect(() => {
    let classesUrl = '/php-source/get_classes.php';
    if (currentUser) {
      if (currentUser.role === 'd') {
        classesUrl += `?dosenId=${encodeURIComponent(currentUser.id)}`;
      } else {
        classesUrl += `?mahasiswaId=${encodeURIComponent(currentUser.id)}`;
      }
    }

    fetch(classesUrl)
      .then(res => res.json())
      .then((data: Kelas[]) => setClasses(data))
      .catch(() => setClasses([]));

    fetch('/php-source/get_activities.php')
      .then(res => res.json())
      .then((data: Aktivitas[]) => setActivities(data))
      .catch(() => setActivities([]));

    fetch('/php-source/get_absences.php')
      .then(res => res.json())
      .then((data: AbsenRecord[]) => setAbsences(data))
      .catch(() => setAbsences([]));
  }, [currentUser]);

  // Insert activity (sends new Aktivitas shape to backend)
  const insertActivity = async (activity: Aktivitas) => {
    try {
      const res = await fetch('/php-source/insert_activity.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(activity),
      });
      const json = await res.json();
      if (json.success) {
        const refreshed = await fetch('/php-source/get_activities.php').then(r => r.json());
        setActivities(refreshed);
      } else {
        console.error('Insert activity failed', json);
      }
    } catch (err) {
      console.error('Insert activity error', err);
    }
  };

  // Update activity status (ends class session)
  const updateActivity = async (idAktivitas: string, status: boolean) => {
    try {
      const res = await fetch('/php-source/update_activity.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ idAktivitas, status }),
      });
      const json = await res.json();
      if (json.success) {
        const refreshed = await fetch('/php-source/get_activities.php').then(r => r.json());
        setActivities(refreshed);
      } else {
        console.error('Update activity failed', json);
      }
    } catch (err) {
      console.error('Update activity error', err);
    }
  };

  // Insert absence (sends AbsenRecord shape to backend)
  const insertAbsence = async (record: AbsenRecord) => {
    try {
      const res = await fetch('/php-source/insert_absence.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(record),
      });
      const json = await res.json();
      if (json.success) {
        // Refresh absences from server to keep canonical state
        const refreshed = await fetch('/php-source/get_absences.php').then(r => r.json());
        setAbsences(refreshed);
      } else {
        console.error('Insert failed', json);
      }
    } catch (err) {
      console.error('Insert error', err);
    }
  };

  // Update absence (uses composite key fields from AbsenRecord)
  const updateAbsence = async (record: AbsenRecord) => {
    try {
      const res = await fetch('/php-source/update_absence.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(record),
      });
      const json = await res.json();
      if (json.success) {
        // Optimistically update local state to reflect change
        setAbsences(prev =>
          prev.map(a =>
            a.kodeKelas === record.kodeKelas && a.idUser === record.idUser && a.idAktivitas === record.idAktivitas
              ? { ...a, status: record.status, waktuAbsen: record.waktuAbsen }
              : a
          )
        );
      } else {
        console.error('Update failed', json);
      }
    } catch (err) {
      console.error('Update error', err);
    }
  };

  // Handle successful login
  const handleLoginSuccess = (user: User) => {
    setCurrentUser(user);
    setShowWelcomePopup(true);
    setTimeout(() => setShowWelcomePopup(false), 2000);
    if (user.role === Role.Dosen) {
      setCurrentView('DOSEN_DASHBOARD');
    } else {
      setCurrentView('MAHASISWA_DASHBOARD');
    }
  };

  // Handle Logout
  const handleLogout = () => {
    setCurrentUser(null);
    setCurrentView('LOGIN');
    setNavPayload(null);
  };

  // Modular routing handler
  const handleNavigate = (view: string, payload: any = null) => {
    setCurrentView(view);
    setNavPayload(payload);
  };

  // Render correct view based on current routing state
  const renderMainView = () => {
    switch (currentView) {
      case 'LOGIN':
        return <LoginView onLoginSuccess={handleLoginSuccess} />;

      case 'DOSEN_DASHBOARD':
        return (
          <LecturerDashboard
            user={currentUser!}
            classes={classes}
            activities={activities}
            absences={absences}
            onNavigate={handleNavigate}
            onUpdateAbsences={setAbsences}
            onUpdateActivities={async (newActivities) => {
              setActivities(newActivities);
              // Find if any activity was closed
              const closed = activities.find(a => a.status === true) && !newActivities.find(a => a.status === true);
              if (closed) {
                const active = activities.find(a => a.status === true);
                if (active) {
                  await updateActivity(active.idAktivitas, false);
                }
              }
            }}
            // New persistence helpers (optional for components to call)
            onInsertAbsence={insertAbsence}
            onUpdateAbsence={updateAbsence}
          />
        );

      case 'DOSEN_MATA_KULIAH':
        return (
          <MataKuliahView
            user={currentUser!}
            classes={classes}
            activities={activities}
            onNavigate={handleNavigate}
            onUpdateActivities={async (newActivities) => {
              setActivities(newActivities);
              // Find the new activity (the one that has status true)
              const newAct = newActivities.find(a => a.status === true);
              if (newAct) {
                await insertActivity(newAct);
              }
            }}
          />
        );

      case 'DOSEN_REKAPAN':
        return (
          <RekapanView
            payload={navPayload}
            classes={classes}
            activities={activities}
            absences={absences}
            onNavigate={handleNavigate}
          />
        );

      case 'DOSEN_EDIT_1':
        return (
          <EditAbsen1View
            payload={navPayload}
            user={currentUser!}
            classes={classes}
            activities={activities}
            onNavigate={handleNavigate}
            onInsertAbsence={insertAbsence}
          />
        );

      case 'DOSEN_EDIT_2':
        return (
          <EditAbsen2View
            payload={navPayload}
            classes={classes}
            activities={activities}
            absences={absences}
            onNavigate={handleNavigate}
            onUpdateAbsences={setAbsences}
            onUpdateAbsence={updateAbsence}
          />
        );

      case 'MAHASISWA_DASHBOARD':
        return (
          <StudentDashboard
            user={currentUser!}
            classes={classes}
            activities={activities}
            onUpdateUser={setCurrentUser}
          />
        );

      default:
        return <div className="text-slate-400 py-12 text-center text-sm">Halaman tidak ditemukan.</div>;
    }
  };

  return (
    <div className="min-h-screen bg-slate-50 flex flex-col font-sans">
      <header className="bg-white border-b border-slate-200/80 sticky top-0 z-40 px-4 md:px-8 py-4 flex flex-wrap items-center justify-between gap-4">
        <div className="flex items-center gap-3">
          <div className="w-10 h-10 bg-[#7a238c] text-white rounded-xl flex items-center justify-center font-extrabold text-[15px] shadow-md shadow-purple-600/10">
            📊
          </div>
          <div>
            <h1 className="text-sm font-extrabold text-slate-800 tracking-tight leading-none uppercase">SMART</h1>
            <p className="text-[10px] text-slate-400 font-bold mt-1 tracking-wider uppercase">Sistem Presensi QR</p>
          </div>
        </div>

        {currentUser && (
          <button
            onClick={handleLogout}
            className="flex items-center gap-2 text-slate-600 hover:text-slate-900 md:hidden"
          >
            <LogOut size={16} /> Logout
          </button>
        )}
      </header>

      {/* Main Body */}
      <div className="flex-1 max-w-7xl w-full mx-auto p-4 md:p-8 flex flex-col md:flex-row gap-8">
        
        {/* Render Sidebar Navigation when logged in */}
        {currentUser && (
          <aside className="w-full md:w-56 shrink-0 space-y-2">
            <div className="bg-white p-4 rounded-2xl border border-slate-200/80 custom-shadow space-y-4">
              <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Menu Utama</p>
              
              <nav className="space-y-1.5 flex flex-col">
                {currentUser.role === Role.Dosen ? (
                  <>
                    <button
                      onClick={() => handleNavigate('DOSEN_DASHBOARD')}
                      className={`flex items-center gap-2.5 text-xs font-bold py-2.5 px-3.5 rounded-xl text-left transition-colors cursor-pointer ${['DOSEN_DASHBOARD', 'DOSEN_EDIT_2'].includes(currentView) ? 'bg-[#7a238c] text-white font-extrabold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'}`}
                    >
                      <LayoutDashboard size={14} />
                      <span>Scanner Dashboard</span>
                    </button>
                    <button
                      onClick={() => handleNavigate('DOSEN_MATA_KULIAH')}
                      className={`flex items-center gap-2.5 text-xs font-bold py-2.5 px-3.5 rounded-xl text-left transition-colors cursor-pointer ${['DOSEN_MATA_KULIAH', 'DOSEN_REKAPAN', 'DOSEN_EDIT_1'].includes(currentView) ? 'bg-[#7a238c] text-white font-extrabold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'}`}
                    >
                      <BookOpen size={14} />
                      <span>Mata Kuliah</span>
                    </button>
                  </>
                ) : (
                  <button
                    onClick={() => handleNavigate('MAHASISWA_DASHBOARD')}
                    className={`flex items-center gap-2.5 text-xs font-bold py-2.5 px-3.5 rounded-xl text-left transition-colors cursor-pointer ${currentView === 'MAHASISWA_DASHBOARD' ? 'bg-[#7a238c] text-white font-extrabold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'}`}
                  >
                    <LayoutDashboard size={14} />
                    <span>Dashboard MHS</span>
                  </button>
                )}

                <button
                  onClick={handleLogout}
                  className="flex items-center gap-2.5 text-xs font-bold py-2.5 px-3.5 rounded-xl text-left text-rose-600 hover:bg-rose-50 cursor-pointer transition-colors mt-4 pt-4 border-t border-slate-100"
                >
                  <LogOut size={14} />
                  <span>Logout</span>
                </button>
              </nav>
            </div>
          </aside>
        )}

        {/* Main Content */}
        <main className="flex-1">{renderMainView()}</main>
      </div>

      {showWelcomePopup && currentUser && (
        <div className="fixed top-6 left-1/2 -translate-x-1/2 z-50 pointer-events-none animate-fadeIn" style={{ animation: 'slideDown 0.3s ease-out forwards' }}>
          <style>{`
            @keyframes slideDown {
              from { transform: translate(-50%, -100%); opacity: 0; }
              to { transform: translate(-50%, 0); opacity: 1; }
            }
          `}</style>
          <div className="bg-white/95 backdrop-blur-md rounded-2xl py-3 px-6 shadow-xl border border-purple-100 flex items-center gap-3">
            <span className="text-2xl">👋</span>
            <div>
              <h3 className="text-sm font-extrabold text-slate-800 leading-tight">Hallo, Selamat Datang!</h3>
              <p className="text-[11px] text-slate-500 font-medium">Selamat beraktivitas, {currentUser.nama}.</p>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
