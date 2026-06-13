import React, { useState, useEffect } from 'react';
import { Html5Qrcode } from 'html5-qrcode';

const QRCodeScanner: React.FC = () => {
  const [scanResult, setScanResult] = useState<string | null>(null);
  const [isScanning, setIsScanning] = useState<boolean>(false);

  useEffect(() => {
    // Fungsi pembersihan saat komponen ditutup
    return () => {
      stopScan();
    };
  }, []);

  const startScan = async () => {
    setIsScanning(true);
    const scanner = new Html5Qrcode('reader');
    
    try {
      await scanner.start(
        { facingMode: 'environment' }, // Menggunakan kamera belakang secara otomatis
        {
          fps: 10, // Frame per detik
          qrbox: { width: 250, height: 250 }, // Ukuran area kotak scan
        },
        (decodedText) => {
          // Callback jika scan berhasil
          setScanResult(decodedText);
          // Berhenti otomatis setelah scan sukses
          stopScan(); 
        },
        (errorMessage) => {
          // Callback jika terjadi error saat membaca/scan (bisa diabaikan untuk log biasa)
          // console.log(errorMessage);
        }
      );
    } catch (err) {
      console.error('Gagal mengakses kamera:', err);
      setIsScanning(false);
      alert('Tidak dapat mengakses kamera. Pastikan izin kamera telah diberikan.');
    }
  };

  const stopScan = async () => {
    try {
      const scanner = new Html5Qrcode('reader');
      if (scanner.isScanning) {
        await scanner.stop();
        await scanner.clear();
      }
    } catch (err) {
      console.error('Gagal menghentikan scanner:', err);
    } finally {
      setIsScanning(false);
    }
  };

  return (
    <div style={{ textAlign: 'center', padding: '20px' }}>
      <h2>QR Code Scanner</h2>
      
      {/* Elemen wajib dengan id="reader" */}
      <div id="reader" style={{ width: '100%', maxWidth: '500px', margin: '0 auto' }}></div>

      <div style={{ marginTop: '20px' }}>
        {!isScanning ? (
          <button onClick={startScan} style={{ padding: '10px 20px', fontSize: '16px', cursor: 'pointer' }}>
            Mulai Scan
          </button>
        ) : (
          <button onClick={stopScan} style={{ padding: '10px 20px', fontSize: '16px', cursor: 'pointer', backgroundColor: 'red', color: 'white' }}>
            Berhentikan Scan
          </button>
        )}
      </div>

      <div style={{ marginTop: '20px' }}>
        <h3>Hasil Scan:</h3>
        <p style={{ wordBreak: 'break-all', fontWeight: 'bold' }}>
          {scanResult ? scanResult : 'Belum ada QR Code yang di-scan'}
        </p>
      </div>
    </div>
  );
};

export default QRCodeScanner;
