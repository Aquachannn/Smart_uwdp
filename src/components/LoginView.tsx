import { Eye, EyeOff } from 'lucide-react';

// src/components/LoginView.tsx
import React, { useState } from 'react';
import { login } from '../api';
import { User } from '../types';

export interface LoginViewProps {
  onLoginSuccess: (user: User) => void;
}

export default function LoginView({ onLoginSuccess }: LoginViewProps) {
  const [role, setRole] = useState<'mahasiswa' | 'dosen'>('mahasiswa');
  const [username, setUsername] = useState<string>('');
  const [password, setPassword] = useState<string>('');
  const [showPassword, setShowPassword] = useState<boolean>(false);
  const [errorMsg, setErrorMsg] = useState<string>('');
  const [loading, setLoading] = useState<boolean>(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');

    if (!username.trim() || !password.trim()) {
      setErrorMsg('Username dan password tidak boleh kosong!');
      return;
    }

    setLoading(true);
    try {
      const user = await login(username, password, role);
      if (user) {
        onLoginSuccess(user);
      } else {
        setErrorMsg('Username, Password, atau Pilihan Role salah!');
      }
    } catch (err) {
      console.error(err);
      setErrorMsg('Terjadi kesalahan jaringan. Coba lagi.');
    } finally {
      setLoading(false);
    }
  };



  // Demo quick-login still available but only sets fields; actual auth goes through backend
  return (
    <div className="min-h-[550px] bg-white rounded-3xl overflow-hidden flex flex-col md:flex-row shadow-2xl relative border border-purple-100">
      
      {/* Front-end Form Section (Left Side) */}
      <div className="flex-1 p-8 md:p-14 flex flex-col justify-center">
        <form onSubmit={handleSubmit} className="space-y-6">
          
          {/* Custom Purple Selector Dropdown */}
          <div className="relative inline-block w-40">
            <select
              value={role}
              onChange={(e) => setRole(e.target.value as 'mahasiswa' | 'dosen')}
              className="w-full bg-white text-brand-primary font-bold border-1.5 border-brand-primary rounded-xl px-4 py-2.5 text-sm appearance-none outline-none cursor-pointer pr-10 focus:ring-2 focus:ring-purple-200 transition-all"
            >
              <option value="mahasiswa">Mahasiswa</option>
              <option value="dosen">Dosen</option>
            </select>
            <div className="absolute top-1/2 right-3 -translate-y-1/2 pointer-events-none text-brand-primary font-bold">
              ▼
            </div>
          </div>

          <div className="relative">
            <h1 className="text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight leading-none">
              Selamat Datang!
            </h1>
            <div className="w-48 h-1 bg-brand-primary mt-3 rounded-full"></div>
          </div>

          {/* Alert Message for error notifications */}
          {errorMsg && (
            <div className="bg-red-50 border border-red-200 text-red-700 text-xs py-3 px-4 rounded-xl leading-relaxed">
              ⚠️ {errorMsg}
            </div>
          )}

          {/* Username Input Group */}
          <div className="space-y-1.5">
            <label className="text-xs font-bold text-slate-500 uppercase tracking-widest block">{role === 'mahasiswa' ? 'NPM / ID User' : 'Username'}</label>
            <input
              type="text"
              value={username}
              onChange={(e) => setUsername(e.target.value)}
              placeholder={role === 'mahasiswa' ? 'Masukkan NPM Anda' : 'Masukkan username Anda'}
              className="w-full h-12 border border-slate-200 rounded-xl px-4 text-sm font-sans focus:outline-none focus:border-brand-primary focus:ring-3 focus:ring-purple-100 transition-all text-slate-700"
              required
            />
          </div>

          {/* Password Input Group */}
          <div className="space-y-1.5">
            <label className="text-xs font-bold text-slate-500 uppercase tracking-widest block">Password</label>
            <div className="relative">
              <input
                type={showPassword ? 'text' : 'password'}
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="••••••••"
                className="w-full h-12 border border-slate-200 rounded-xl pl-4 pr-10 text-sm font-sans focus:outline-none focus:border-brand-primary focus:ring-3 focus:ring-purple-100 transition-all text-slate-700"
                required
              />
              <button
                type="button"
                onClick={() => setShowPassword(!showPassword)}
                className="absolute top-1/2 right-3.5 -translate-y-1/2 text-slate-400 hover:text-brand-primary cursor-pointer transition-colors"
              >
                {showPassword ? <EyeOff size={18} /> : <Eye size={18} />}
              </button>
            </div>
          </div>

          {/* Submit Button */}
          <button
            type="submit"
            disabled={loading}
            className="w-full h-12 bg-brand-primary hover:bg-brand-secondary active:scale-[0.98] text-white rounded-xl text-sm font-bold shadow-lg shadow-purple-600/10 cursor-pointer transition-all duration-150 disabled:opacity-60"
          >
            {loading ? 'Memproses...' : 'Login'}
          </button>

          {/* Forget password trigger / Demo Account quick settings */}
          <div className="text-center pt-2">
            <a href="#" className="text-xs font-semibold text-brand-primary hover:underline">
              Lupa Password ?
            </a>
          </div>

          {/* Fast-login Helpers for Demo review */}
          <div className="bg-slate-50 rounded-2xl p-4 border border-slate-100/60 text-[11px] text-slate-500 space-y-1">
            <p className="font-bold text-slate-600 uppercase text-[9px] tracking-wider mb-1.5">💡 Demo Fast Login (Password: pass123):</p>
            <div className="flex flex-wrap gap-2">
              <button 
                type="button"
                onClick={() => { setUsername('daniella'); setRole('dosen'); setPassword('pass123'); }}
                className="bg-purple-100 text-brand-primary py-1 px-2.5 rounded-lg font-medium cursor-pointer text-[10px]"
              >
                Dosen: daniella
              </button>
              <button 
                type="button"
                onClick={() => { setUsername('24421799'); setRole('mahasiswa'); setPassword('pass123'); }}
                className="bg-blue-100 text-blue-700 py-1 px-2.5 rounded-lg font-medium cursor-pointer text-[10px]"
              >
                Mhs: 24421799
              </button>
            </div>
          </div>

        </form>
      </div>

      {/* Decorative Brand Section (Right Side) */}
      <div className="hidden md:flex flex-1.1 bg-brand-primary flex-col justify-center items-center p-12 text-white relative overflow-hidden">
        
        {/* Dynamic circular backdrops */}
        <div className="absolute w-[180%] h-[180%] rounded-full bg-white/5 -left-1/3 -top-1/3"></div>
        <div className="absolute w-[120%] h-[120%] rounded-full bg-white/5 -right-1/4 -bottom-1/4"></div>

        {/* Brand visual details */}
        <div className="relative z-10 flex flex-col items-center text-center space-y-6">
          <div className="w-56 h-56 rounded-full bg-white/10 flex items-center justify-center p-6 border-2 border-white/25 backdrop-blur-md shadow-2xl overflow-hidden">
            
            {/* Logo Image - Replace logo_wd.png with your logo file */}
            <img src=" /logowede.png" alt="Universitas Logo" className="w-44 h-44 object-cover" />

          </div>
          
          <div className="space-y-2">
            <h2 className="text-xl font-bold tracking-wide uppercase">SMART</h2>
            <p className="text-sm text-purple-100 max-w-sm leading-relaxed">
              Universitas Widya Dharma Pontianak
            </p>
          </div>
        </div>

      </div>

    </div>
  );
}
