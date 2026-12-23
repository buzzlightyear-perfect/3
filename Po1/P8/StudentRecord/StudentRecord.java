/**
 * Program VIII-1 / VIII-3
 * Kelas StudentRecord hasil penggabungan snippet konstruktor (VIII-1)
 * dengan kerangka kelas lengkap (VIII-3).
 *
 * Catatan modul:
 * - VIII-1 hanya menampilkan potongan konstruktor, diminta digabung ke Program VII-9a.
 * - VIII-3 memakai konstruktor default yang menaikkan counter objek.
 *
 * TUGAS LAB (belum dikerjakan, lihat komentar di dalam kode)
 */
public class StudentRecord {
    private String name;
    private String address;
    private int age;
    private double mathGrade;
    private double englishGrade;
    private double scienceGrade;
    private double average;

    // tugas VIII.1-3 : deklarasikan studentCount sebagai variabel static
    public static int STUDENTCOUNT;

    // constructor default
    public StudentRecord() {
        // beberapa kode inisialisasi di sini
        STUDENTCOUNT++;
    }

    // dan seterusnya
    // tugas lab : lengkapi konstruktor
    // berisi 3 konstruktor lainnya yang telah Anda tambahkan

    /**
     * Menghasilkan nama dari siswa
     */
    public String getName() {
        return name;
    }

    /**
     * mengubah nama siswa
     */
    public void setName(String temp) {
        name = temp;
    }

    // tugas lab : lengkapi seluruh method setter and getter
    // dari semua variabel private
    // mulai dari address hingga average
    // lihat contoh pada setter dan getter name

    // area penulisan kode lain

    /**
     * Menghitung rata-rata nilai matematika, bahasa inggris, ilmu pengetahuan
     */
    public double getAverage() {
        double result = 0;
        result = (mathGrade + englishGrade + scienceGrade) / 3;
        return result;
    }

    // tugas lab : tambahkan method untuk menghitung total nilai siswa tersebut

    public static int getStudentCount() {
        return STUDENTCOUNT;
    }

    public void print(String temp) {
        System.out.println("Name : " + name);
        System.out.println("Address : " + address);
        System.out.println("Age : " + age);
    }

    public void print(double eGrade, double mGrade, double sGrade) {
        System.out.println("Name : " + name);
        System.out.println("Math Grade : " + mGrade);
        System.out.println("English Grade : " + eGrade);
        System.out.println("Science Grade : " + sGrade);
    }
}
