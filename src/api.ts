// src/api.ts
import { User, Role } from './types';

const normalizeRole = (rawRole?: string): Role => {
  if (!rawRole) return Role.Mahasiswa;
  const r = rawRole.toLowerCase();
  if (r === 'd' || r === 'dosen') return Role.Dosen;
  return Role.Mahasiswa;
};

export async function login(username: string, password: string, role: 'mahasiswa' | 'dosen'): Promise<User | null> {
  try {
    const res = await fetch('/php-source/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'include',
      body: JSON.stringify({
        username: username.trim(),
        password,
        role: role === 'dosen' ? 'd' : 'm'
      })
    });

    const json = await res.json().catch(() => null);
    if (!res.ok || !json || !json.success || !json.user) return null;

    const fetched: any = json.user;
    return {
      id: String(fetched.id),
      username: String(fetched.username),
      nama: String(fetched.nama ?? ''),
      role: normalizeRole(fetched.role),
      detail: String(fetched.detail ?? ''),
      fakultas: fetched.fakultas ?? undefined,
      programStudi: fetched.programStudi ?? undefined,
      foto: fetched.foto ?? undefined
    };
  } catch (err) {
    console.error('Login error', err);
    return null;
  }
}


export async function getClasses() {
  const res = await fetch('/php-source/get_classes.php');
  return res.json();
}

export async function getAbsences(studentId: string) {
  const res = await fetch(`/php-source/get_absences.php?id=${studentId}`);
  return res.json();
}
