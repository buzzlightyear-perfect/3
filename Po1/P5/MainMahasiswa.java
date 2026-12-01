public class MainMahasiswa {
    public static void main(String[] args) {

        Mahasiswa mhs1 = new Mahasiswa();
        mhs1.nim = "251151001";
        mhs1.nama = "Barra";
        mhs1.jurusan = "Teknik Informatika";
        mhs1.ipk = 3.82;

        Mahasiswa mhs2 = new Mahasiswa();
        mhs2.nim = "251151045";
        mhs2.nama = "Nadhif";
        mhs2.jurusan = "Teknik Informatika";
        mhs2.ipk = 3.90;

        Mahasiswa mhs3 = new Mahasiswa();
        mhs3.nim = "2550081109";
        mhs3.nama = "Bhaskoro Prayoga";
        mhs3.jurusan = "Teknik informatika";
        mhs3.ipk = 3.40;

        Mahasiswa mhs4 = new Mahasiswa();
        mhs4.nim = "2550081108";
        mhs4.nama = "Fawaz";
        mhs4.jurusan = "Teknik informatika";
        mhs4.ipk = 3.32;

        Mahasiswa mhs5 = new Mahasiswa();
        mhs5.nim = "2550081110";
        mhs5.nama = "Yasar";
        mhs5.jurusan = "Teknik informatika";
        mhs5.ipk = 3.20;

        System.out.println("=== INFORMASI OBJEK MAHASISWA 1 ===");
        mhs1.cetakProfil();
        mhs1.belajar("Game AI");

        System.out.println("\n=== INFORMASI OBJEK MAHASISWA 2 ===");
        mhs2.cetakProfil();
        mhs2.belajar("Game Design");

        System.out.println("\n=== INFORMASI OBJEK MAHASISWA 3 ===");
        mhs2.cetakProfil();
        mhs2.belajar("Game Programmer");

        System.out.println("\n=== INFORMASI OBJEK MAHASISWA 4 ===");
        mhs2.cetakProfil();
        mhs2.belajar("Art 3d");

        System.out.println("\n=== INFORMASI OBJEK MAHASISWA 5 ===");
        mhs2.cetakProfil();
        mhs2.belajar("Game Art");
    }
}