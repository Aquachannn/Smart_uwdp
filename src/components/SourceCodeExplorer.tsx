import React, { useState } from 'react';
import { phpCodeMap } from '../codeContents';
import { FileCode, Database, Settings, Table, Copy, Check } from 'lucide-react';

export default function SourceCodeExplorer() {
  const [selectedFile, setSelectedFile] = useState<string>('db_connect.php');
  const [copied, setCopied] = useState<boolean>(false);

  // Get code content
  const getCode = () => {
    if (selectedFile === 'db_schema.sql') {
      return `-- SQL SERVER 2012 SCHEMA SCRIPT
-- RUN IN SQL SERVER MANAGEMENT STUDIO (SSMS) COOPERATIVE

CREATE TABLE Tabel_Login (
    ID_User CHAR(8) NOT NULL PRIMARY KEY,
    Username VARCHAR(50) NOT NULL UNIQUE,
    [Password] VARCHAR(50) NOT NULL,
    Kode CHAR(1) NOT NULL CHECK (Kode IN ('d', 'm'))
);

CREATE TABLE Tabel_Dosen (
    ID_User CHAR(8) NOT NULL PRIMARY KEY,
    Nama_Dosen VARCHAR(50) NOT NULL,
    NIP CHAR(18) NOT NULL,
    FOREIGN KEY (ID_User) REFERENCES Tabel_Login(ID_User) ON DELETE CASCADE
);

CREATE TABLE Tabel_Mahasiswa (
    ID_User CHAR(8) NOT NULL PRIMARY KEY,
    Nama_Mahasiswa VARCHAR(50) NOT NULL,
    Fakultas VARCHAR(30) NOT NULL,
    Program_Studi VARCHAR(30) NOT NULL,
    Kode_QR VARCHAR(50) NULL,
    FOREIGN KEY (ID_User) REFERENCES Tabel_Login(ID_User) ON DELETE CASCADE
);

-- SQL SERVER 2012 TIDAK MENDUKUNG ENUM, GUNAKAN CHECK CONSTRAINT:
CREATE TABLE Tabel_Absen (
    [index] INT IDENTITY(1,1) PRIMARY KEY,
    Kode_Kelas CHAR(13) NOT NULL,
    ID_User CHAR(8) NOT NULL,
    ID_Aktivitas CHAR(19) NOT NULL,
    [status] VARCHAR(10) NOT NULL CHECK ([status] IN ('hadir', 'sakit', 'izin', 'alfa'))
);`;
    }
    return phpCodeMap[selectedFile] || '// Code not found';
  };

  const handleCopy = () => {
    navigator.clipboard.writeText(getCode());
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  return (
    <div className="bg-slate-900 text-slate-100 rounded-2xl overflow-hidden shadow-2xl border border-slate-800">
      {/* Tab Header bar */}
      <div className="bg-slate-950 p-4 border-b border-slate-800 flex flex-wrap items-center justify-between gap-4">
        <div className="flex items-center gap-2">
          <div className="w-3 h-3 rounded-full bg-rose-500"></div>
          <div className="w-3 h-3 rounded-full bg-amber-500"></div>
          <div className="w-3 h-3 rounded-full bg-emerald-500"></div>
          <span className="text-xs font-mono text-slate-400 ml-2">📂 PHP & SQL Server 2012 Source Code Explorer</span>
        </div>

        <button 
          onClick={handleCopy}
          className="flex items-center gap-1.5 bg-slate-800 hover:bg-slate-700 active:bg-slate-900 text-slate-200 py-1.5 px-3 rounded-lg text-xs font-medium cursor-pointer transition-colors"
        >
          {copied ? <Check size={14} className="text-emerald-400" /> : <Copy size={14} />}
          {copied ? 'Copied!' : 'Copy Code'}
        </button>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-4 min-h-[500px]">
        {/* Navigation file tree */}
        <div className="bg-slate-950/60 p-4 border-r border-slate-800/80">
          <p className="text-slate-400 text-[10px] font-bold uppercase tracking-wider mb-3">Database & Config</p>
          <div className="space-y-1 mb-4">
            <button
              onClick={() => setSelectedFile('db_connect.php')}
              className={`w-full flex items-center gap-2 text-left py-2 px-3 rounded-lg text-xs font-sans transition-colors cursor-pointer ${selectedFile === 'db_connect.php' ? 'bg-brand-primary/20 text-brand-secondary border-l-2 border-brand-secondary font-medium' : 'text-slate-300 hover:bg-slate-800/75'}`}
            >
              <Settings size={14} />
              <span>db_connect.php</span>
            </button>
            <button
              onClick={() => setSelectedFile('db_schema.sql')}
              className={`w-full flex items-center gap-2 text-left py-2 px-3 rounded-lg text-xs font-sans transition-colors cursor-pointer ${selectedFile === 'db_schema.sql' ? 'bg-brand-primary/20 text-brand-secondary border-l-2 border-brand-secondary font-medium' : 'text-slate-300 hover:bg-slate-800/75'}`}
            >
              <Database size={14} />
              <span>db_schema.sql</span>
            </button>
          </div>

          <p className="text-slate-400 text-[10px] font-bold uppercase tracking-wider mb-2">Lecturer Modules (PHP)</p>
          <div className="space-y-1 mb-4">
            {['login.php', 'dashboard_dosen.php', 'mata_kuliah.php', 'rekapan_absen.php', 'edit_absen_2.php'].map((file) => (
              <button
                key={file}
                onClick={() => setSelectedFile(file)}
                className={`w-full flex items-center gap-2 text-left py-2 px-3 rounded-lg text-xs font-sans transition-colors cursor-pointer ${selectedFile === file ? 'bg-brand-primary/20 text-brand-secondary border-l-2 border-brand-secondary font-medium' : 'text-slate-300 hover:bg-slate-800/75'}`}
              >
                <FileCode size={14} />
                <span>{file}</span>
              </button>
            ))}
          </div>

          <p className="text-slate-400 text-[10px] font-bold uppercase tracking-wider mb-2">Student Modules (PHP)</p>
          <div className="space-y-1">
            <button
              onClick={() => setSelectedFile('dashboard_mahasiswa.php')}
              className={`w-full flex items-center gap-2 text-left py-2 px-3 rounded-lg text-xs font-sans transition-colors cursor-pointer ${selectedFile === 'dashboard_mahasiswa.php' ? 'bg-brand-primary/20 text-brand-secondary border-l-2 border-brand-secondary font-medium' : 'text-slate-300 hover:bg-slate-800/75'}`}
            >
              <FileCode size={14} />
              <span>dashboard_mahasiswa.php</span>
            </button>
          </div>
        </div>

        {/* Code View Pane */}
        <div className="col-span-3 p-4 bg-slate-900/90 font-mono text-xs overflow-auto max-h-[550px] leading-relaxed">
          <div className="text-slate-500 mb-2 border-b border-slate-800/50 pb-2 select-none flex items-center justify-between">
            <span>💻 Previewing: {selectedFile}</span>
            <span className="text-[10px] bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded">SQL Server 2012 Compliant</span>
          </div>
          <pre className="text-emerald-400 font-mono whitespace-pre select-all">
            <code>{getCode()}</code>
          </pre>
        </div>
      </div>

      {/* Database Setup instructions brief footer */}
      <div className="bg-slate-950 p-4 border-t border-slate-800/80 text-xs text-slate-400 font-sans flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <div className="flex items-center gap-2">
          <span className="bg-slate-800 text-brand-secondary rounded px-2 py-0.5 font-bold font-mono text-[10px]">INFO</span>
          <p>Instruksi setup lengkap IIS/Apache dan konfigurasi Driver SQLSRV berada di file <code className="text-brand-secondary font-mono">/php-source/INSTRUCTIONS.md</code></p>
        </div>
        <div className="text-slate-500 text-[11px]">
          Target Server: SQL Server 2012 (v11.0)
        </div>
      </div>
    </div>
  );
}
