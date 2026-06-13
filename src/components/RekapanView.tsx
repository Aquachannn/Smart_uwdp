import React, { useEffect, useState } from 'react';
import { User, Kelas, Aktivitas, AbsenRecord } from '../types';
import { FileDown, Calendar, ArrowLeft, CheckCircle2 } from 'lucide-react';
import { jsPDF } from 'jspdf';
import html2canvas from 'html2canvas';

interface RekapanViewProps {
  payload: { kodeKelas: string };
  classes: Kelas[];
  activities: Aktivitas[];
  absences: AbsenRecord[];
  onNavigate: (view: string, payload?: any) => void;
}

export default function RekapanView({
  payload,
  classes,
  activities,
  absences,
  onNavigate
}: RekapanViewProps) {
  const [exporting, setExporting] = useState<boolean>(false);
  const [successMsg, setSuccessMsg] = useState<string>('');
  const [classStudents, setClassStudents] = useState<User[]>([]);
  const [loadingStudents, setLoadingStudents] = useState<boolean>(false);
  const [studentsError, setStudentsError] = useState<string | null>(null);

  const isEmbedded = typeof window !== 'undefined' && window.self !== window.top;

  const classId = payload.kodeKelas;
  const currentClass = classes.find((c) => c.kodeKelas === classId);

  useEffect(() => {
    if (!currentClass) {
      setClassStudents([]);
      return;
    }

    let cancelled = false;
    setLoadingStudents(true);
    setStudentsError(null);

    fetch(`/php-source/get_class_members.php?kodeKelas=${encodeURIComponent(currentClass.kodeKelas)}`)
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

  if (!currentClass) {
    return (
      <div className="bg-red-50 text-red-700 p-4 rounded-xl text-xs">
        Kelas tidak ditemukan!
      </div>
    );
  }

  // Gather unique activity columns associated with this class which are completed (not active current session necessarily)
  const classActivities = activities
    .filter((a) => {
      const parts = a.idAktivitas.split('-');
      if (parts.length >= 6) {
        return parts.slice(2).join('-') === classId;
      }
      return false;
    })
    .sort((a, b) => new Date(a.tanggal).getTime() - new Date(b.tanggal).getTime());

  // Generate matrix state lookup
  const getStatusLetter = (studentId: string, activityId: string) => {
    const record = absences.find(
      (ab) => ab.idUser === studentId && ab.idAktivitas === activityId
    );
    if (!record) return { letter: 'A', bg: 'bg-rose-500 text-white' }; // default ALFA

    switch (record.status) {
      case 'hadir':
        return { letter: 'H', bg: 'bg-emerald-500 text-white' };
      case 'sakit':
        return { letter: 'S', bg: 'bg-yellow-500 text-white' };
      case 'izin':
        return { letter: 'I', bg: 'bg-orange-500 text-white' };
      default:
        return { letter: 'A', bg: 'bg-rose-500 text-white' };
    }
  };

  // Score count total check-ins
  const getAttendanceTotal = (studentId: string) => {
    let count = 0;
    classActivities.forEach((act) => {
      const record = absences.find(
        (ab) => ab.idUser === studentId && ab.idAktivitas === act.idAktivitas
      );
      if (record?.status === 'hadir') {
        count++;
      }
    });
    return count;
  };

  const getAttendanceWarningColor = (studentId: string) => {
    if (currentClass.sks !== 4) return '';
    const totalHadir = getAttendanceTotal(studentId);
    const totalMeetings = classActivities.length;
    const tidakMasuk = totalMeetings - totalHadir;
    if (tidakMasuk >= 7) {
      return 'bg-rose-100 text-rose-700 font-extrabold px-2 py-0.5 rounded-full border border-rose-200';
    }
    if (tidakMasuk === 5 || tidakMasuk === 6) {
      return 'bg-amber-100 text-amber-700 font-extrabold px-2 py-0.5 rounded-full border border-amber-200';
    }
    return '';
  };

  // PDF helpers (kept intact, only using classStudents instead of mockUsers)
  const handleExportPDF = async () => {
    setExporting(true);
    try {
      const doc = new jsPDF({
        orientation: 'l',
        unit: 'mm',
        format: 'a4'
      });

      const pageW = 297;
      const pageH = 210;
      const margin = 15;

      const nameColW = 60;
      const totalColW = 22;
      const numSessions = classActivities.length;

      const availW = pageW - (margin * 2) - nameColW - totalColW;
      const sessionColW = numSessions > 0 ? Math.max(9, Math.min(15, availW / numSessions)) : 12;
      const totalTableW = nameColW + totalColW + (numSessions * sessionColW);

      const headerH = 10;
      const rowH = 8;

      const drawDocumentHeader = (pageNumber: number) => {
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(14);
        doc.setTextColor(124, 58, 237);
        doc.text('SISTEM ABSENSI WIDYA DHARMA PONTIANAK', margin, 15);

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(10);
        doc.setTextColor(51, 65, 85);
        doc.text('REKAPAN ABSENSI MAHASISWA', margin, 20);

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(9);
        doc.setTextColor(100, 116, 139);
        doc.text(`Mata Kuliah: ${currentClass.namaMatkul}`, margin, 25);
        doc.text(`Kelas: ${currentClass.namaKelas}`, margin, 29);
        doc.text(`Tanggal Cetak: ${new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}`, margin, 33);

        doc.setFontSize(8);
        doc.setTextColor(156, 163, 175);
        doc.text(`Halaman ${pageNumber}`, pageW - margin - 15, 15);

        doc.setDrawColor(226, 232, 240);
        doc.setLineWidth(0.3);
        doc.line(margin, 36, margin + totalTableW, 36);
      };

      const drawTableHeader = (y: number) => {
        doc.setFillColor(124, 58, 237);
        doc.rect(margin, y, totalTableW, headerH, 'F');

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(8);
        doc.setTextColor(255, 255, 255);

        doc.text('Nama Mahasiswa', margin + 3, y + (headerH / 2) + 1);
        doc.text('Total', margin + nameColW + (totalColW / 2), y + (headerH / 2) + 1, { align: 'center' });

        classActivities.forEach((act, idx) => {
          const x = margin + nameColW + totalColW + (idx * sessionColW);
          const dateObj = new Date(act.tanggal);
          const formattedDate = `${String(dateObj.getDate()).padStart(2, '0')}/${String(dateObj.getMonth() + 1).padStart(2, '0')}`;
          doc.text(formattedDate, x + (sessionColW / 2), y + (headerH / 2) + 1, { align: 'center' });
        });
      };

      const drawStatusBadge = (x: number, y: number, w: number, h: number, status: string) => {
        let letter = 'A';
        let r = 239, g = 68, b = 68;

        if (status === 'hadir') {
          letter = 'H';
          r = 16; g = 185; b = 129;
        } else if (status === 'sakit') {
          letter = 'S';
          r = 234; g = 179; b = 8;
        } else if (status === 'izin') {
          letter = 'I';
          r = 249; g = 115; b = 22;
        }

        const cx = x + (w / 2);
        const cy = y + (h / 2);
        const radius = 2.2;

        doc.setFillColor(r, g, b);
        doc.ellipse(cx, cy, radius, radius, 'F');

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(5.5);
        doc.setTextColor(255, 255, 255);
        doc.text(letter, cx, cy + 0.8, { align: 'center' });
      };

      const drawTableLegend = (y: number) => {
        const legendItems = [
          { letter: 'H', text: 'Hadir', rgb: [16, 185, 129] },
          { letter: 'S', text: 'Sakit', rgb: [234, 179, 8] },
          { letter: 'I', text: 'Izin', rgb: [249, 115, 22] },
          { letter: 'A', text: 'Alfa', rgb: [239, 68, 68] }
        ];

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(8);
        doc.setTextColor(71, 85, 105);
        doc.text('Keterangan status presensi:', margin, y);

        let curX = margin + 45;
        legendItems.forEach((item) => {
          doc.setFillColor(item.rgb[0], item.rgb[1], item.rgb[2]);
          doc.ellipse(curX, y - 1, 1.8, 1.8, 'F');

          doc.setFont('helvetica', 'bold');
          doc.setFontSize(6.5);
          doc.setTextColor(255, 255, 255);
          doc.text(item.letter, curX, y - 0.2, { align: 'center' });

          doc.setFont('helvetica', 'normal');
          doc.setFontSize(7.5);
          doc.setTextColor(71, 85, 105);
          doc.text(item.text, curX + 3, y);

          curX += 20;
        });
      };

      let pageCount = 1;
      drawDocumentHeader(pageCount);

      let currentY = 41;
      drawTableHeader(currentY);
      currentY += headerH;

      // Use classStudents (fetched from backend) instead of mockUsers
      classStudents.forEach((student, index) => {
        if (currentY + rowH > pageH - 25) {
          doc.addPage();
          pageCount++;
          drawDocumentHeader(pageCount);
          currentY = 41;
          drawTableHeader(currentY);
          currentY += headerH;
        }

        if (index % 2 === 0) {
          doc.setFillColor(248, 250, 252);
        } else {
          doc.setFillColor(255, 255, 255);
        }
        doc.rect(margin, currentY, totalTableW, rowH, 'F');

        doc.setDrawColor(226, 232, 240);
        doc.setLineWidth(0.1);
        doc.rect(margin, currentY, totalTableW, rowH, 'D');

        doc.line(margin + nameColW, currentY, margin + nameColW, currentY + rowH);
        doc.line(margin + nameColW + totalColW, currentY, margin + nameColW + totalColW, currentY + rowH);

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(8);
        doc.setTextColor(51, 65, 85);
        const displayedName = student.nama.length > 28 ? student.nama.substring(0, 26) + '...' : student.nama;
        doc.text(displayedName, margin + 3, currentY + (rowH / 2) + 1);

        const totalHadir = getAttendanceTotal(student.id);
        const totalMeetings = classActivities.length;
        const tidakMasuk = totalMeetings - totalHadir;
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(7.5);
        if (currentClass.sks === 4 && tidakMasuk >= 7) {
          doc.setTextColor(239, 68, 68); // Red
        } else if (currentClass.sks === 4 && (tidakMasuk === 5 || tidakMasuk === 6)) {
          doc.setTextColor(249, 115, 22); // Orange
        } else {
          doc.setTextColor(100, 116, 139); // Gray
        }
        doc.text(`${totalHadir} / ${totalMeetings}`, margin + nameColW + (totalColW / 2), currentY + (rowH / 2) + 1, { align: 'center' });

        classActivities.forEach((act, actIdx) => {
          const colX = margin + nameColW + totalColW + (actIdx * sessionColW);
          doc.line(colX + sessionColW, currentY, colX + sessionColW, currentY + rowH);

          const record = absences.find(
            (ab) => ab.idUser === student.id && ab.idAktivitas === act.idAktivitas
          );
          const status = record ? record.status : 'alfa';
          drawStatusBadge(colX, currentY, sessionColW, rowH, status);
        });

        currentY += rowH;
      });

      if (currentY + 12 > pageH) {
        doc.addPage();
        pageCount++;
        drawDocumentHeader(pageCount);
        currentY = 41;
      }
      drawTableLegend(currentY + 10);

      const classNameClean = currentClass.namaKelas.replace(/\s+/g, '_');
      const matkulNameClean = currentClass.namaMatkul.replace(/\s+/g, '_');
      doc.save(`Rekapan_Absen_${matkulNameClean}_${classNameClean}.pdf`);

      setSuccessMsg('✔️ Berhasil! Rekapan presensi matkul telah diunduh sebagai PDF.');
      setTimeout(() => setSuccessMsg(''), 5000);
    } catch (error) {
      console.error('Error generating PDF:', error);
      alert('Gagal mendownload PDF. Silakan coba lagi.');
    } finally {
      setExporting(false);
    }
  };

  return (
    <div className="space-y-6">
      <button
        onClick={() => onNavigate('DOSEN_MATA_KULIAH')}
        className="flex items-center gap-2 text-xs font-bold text-brand-primary bg-purple-50 hover:bg-purple-100 py-2 px-4 rounded-xl cursor-pointer transition-all self-start"
      >
        <ArrowLeft size={14} />
        <span>Kembali ke Mata Kuliah</span>
      </button>

      {isEmbedded && (
        <div data-html2canvas-ignore="true" className="bg-amber-50 border border-amber-200 text-amber-900 text-xs py-3.5 px-4 rounded-xl space-y-1">
          <p className="font-bold flex items-center gap-1.5">
            <span>💡</span> Info Browser: Fitur Download PDF Terdeteksi di dalam Iframe Preview
          </p>
          <p className="opacity-90 leading-relaxed">
            Keamanan web modern pada browser membatasi pengunduhan file dari dalam bingkai (iframe) pratinjau. Jika tombol <strong>Download PDF</strong> tidak merespon, harap buka aplikasi ini di <strong>tab baru</strong>.
          </p>
        </div>
      )}

      {successMsg && (
        <div data-html2canvas-ignore="true" className="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs py-3 px-4 rounded-xl flex items-center gap-2">
          <CheckCircle2 size={16} className="shrink-0" />
          <span>{successMsg}</span>
        </div>
      )}

      <div id="rekapan-download-area" className="bg-white rounded-2xl p-6 md:p-8 border border-slate-100 custom-shadow">
        <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-slate-100 pb-5 mb-6">
          <div className="space-y-1">
            <h2 className="text-xl font-extrabold text-slate-800 tracking-tight">Rekapan Absen</h2>
            <p className="text-sm font-extrabold text-brand-primary font-mono select-all">
              {currentClass.namaMatkul} {currentClass.namaKelas}
            </p>
          </div>

          <div className="flex items-center gap-3">
            <button
              onClick={handleExportPDF}
              disabled={exporting || loadingStudents || classStudents.length === 0}
              className="inline-flex items-center gap-2 bg-brand-primary hover:bg-brand-secondary text-white text-xs font-bold py-2 px-3 rounded-lg transition-colors disabled:opacity-60"
            >
              <FileDown size={14} /> {exporting ? 'Mempersiapkan...' : 'Download PDF'}
            </button>
          </div>
        </div>

        <div className="mb-4">
          {loadingStudents && <div className="text-xs text-slate-500">Memuat daftar mahasiswa...</div>}
          {studentsError && <div className="text-xs text-rose-600">{studentsError}</div>}
        </div>



        {/* Matrix Spreadsheet Grid Table precisely matching layout */}
        <div className="overflow-x-auto w-full border border-slate-200 rounded-xl max-h-[600px] mt-6">
          <table className="w-full border-collapse text-xs select-none">
            <thead>
              <tr className="bg-brand-primary text-white text-center font-bold">
                <th className="p-4 border border-purple-800/20 text-left min-w-[200px] sticky left-0 bg-brand-primary z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                  Nama Mahasiswa
                </th>
                <th className="p-3 border border-purple-800/20 min-w-[60px]">
                  Total
                </th>

                {classActivities.map((act) => {
                  const dateObj = new Date(act.tanggal);
                  const formattedDate = `${String(dateObj.getDate()).padStart(2, '0')}/${String(dateObj.getMonth() + 1).padStart(2, '0')}`;
                  return (
                    <th key={act.idAktivitas} className="p-2 border border-purple-800/20 min-w-[50px] font-mono text-[10px]" title={act.aktivitas}>
                      {formattedDate}
                    </th>
                  );
                })}
              </tr>
            </thead>
            <tbody>
              {classStudents.map((student) => {
                const totalHadir = getAttendanceTotal(student.id);
                const totalMeetings = classActivities.length;
                return (
                  <tr key={student.id} className="hover:bg-slate-50 transition-colors text-center border-b border-slate-100">
                    <td className="p-4 border border-slate-200 text-left font-bold text-slate-800 sticky left-0 bg-white shadow-[2px_0_5px_rgba(0,0,0,0.02)] pl-5">
                      {student.nama}
                    </td>
                    <td className="p-3 border border-slate-200 font-bold text-[11px] font-mono whitespace-nowrap">
                      <span className={getAttendanceWarningColor(student.id) || 'text-slate-500'}>
                        {totalHadir} / {totalMeetings}
                      </span>
                    </td>

                    {classActivities.map((act) => {
                      const statusObj = getStatusLetter(student.id, act.idAktivitas);
                      return (
                        <td key={act.idAktivitas} className="p-2 border border-slate-200">
                          <div className="flex justify-center items-center">
                            <span className={`w-6 h-6 rounded-full flex items-center justify-center font-bold text-[10px] ${statusObj.bg} shadow-xs`}>
                              {statusObj.letter}
                            </span>
                          </div>
                        </td>
                      );
                    })}
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>

        <div className="mt-6 flex flex-wrap items-center gap-6 text-[11px] font-semibold text-slate-500 bg-slate-50 rounded-xl p-4 border border-slate-100">
          <span className="font-bold uppercase text-[9px] tracking-wider text-slate-400">Keterangan:</span>
          <div className="flex items-center gap-1.5">
            <span className="w-5 h-5 bg-emerald-500 text-white rounded-full flex items-center justify-center font-bold text-[9px]">H</span>
            <span>Hadir (Check-in Valid)</span>
          </div>
          <div className="flex items-center gap-1.5">
            <span className="w-5 h-5 bg-yellow-500 text-white rounded-full flex items-center justify-center font-bold text-[9px]">S</span>
            <span>Sakit (Izin Medis)</span>
          </div>
          <div className="flex items-center gap-1.5">
            <span className="w-5 h-5 bg-orange-500 text-white rounded-full flex items-center justify-center font-bold text-[9px]">I</span>
            <span>Izin (Pemberitahuan Pendahulu)</span>
          </div>
          <div className="flex items-center gap-1.5">
            <span className="w-5 h-5 bg-rose-500 text-white rounded-full flex items-center justify-center font-bold text-[9px]">A</span>
            <span>Alfa (Tanpa Keterangan)</span>
          </div>
        </div>

      </div>
    </div>
  );
}
