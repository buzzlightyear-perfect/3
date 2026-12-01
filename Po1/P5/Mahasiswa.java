public class Mahasiswa {

    // 1. Atribut Instance (State / Keadaan Objek)
    String nim;
    String nama;
    String jurusan;
    double ipk;

    // 2. Metode Perilaku (Behavior / Tindakan)
    void belajar(String mataKuliah) {
        System.out.println(nama + " sedang tekun mempelajari mata kuliah " + mataKuliah + ".");
    }

    void cetakProfil() {
        System.out.println("NIM : " + nim);
        System.out.println("Nama Lengkap : " + nama);
        System.out.println("Jurusan : " + jurusan);
        System.out.println("IPK Kumulatif : " + ipk);
    }
}