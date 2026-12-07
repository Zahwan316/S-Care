<?php 
enum ALLOWED_ROLE: string{
    case GURU = 'Guru';
    case MURID = 'Murid';
    case ADMIN = 'admin';
}

enum ALLOWED_JABATAN: string{
    case WALI_KELAS = 'wali_kelas';
    case BK = 'bk';
    case MAPEL = 'mapel';
}
?>