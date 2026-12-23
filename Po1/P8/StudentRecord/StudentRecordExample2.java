/**
 * Program VIII-4
 * Nama class pada modul adalah StudentRecordExample, sama dengan Program VIII-2.
 * Di sini class diubah namanya menjadi StudentRecordExample2 agar kedua program
 * bisa berada dalam satu folder tanpa bentrok.
 *
 * TUGAS VIII.3-VIII.4 (belum dikerjakan):
 * - Lengkapi konstruktor di StudentRecord: (String), (String,String),
 *   (double,double,double), dan (String,char) sesuai baris komentar di bawah.
 * - Lengkapi seluruh setter/getter (address, age, mathGrade, englishGrade, scienceGrade).
 */
public class StudentRecordExample2 {
    public static void main(String[] args) {
        // membuat 3 object StudentRecord
        StudentRecord dayu = new StudentRecord();
        StudentRecord lani = new StudentRecord();
        StudentRecord bambang = new StudentRecord();

        // versi baru sesuai konstruktor yang ditambahkan
        // tugas lab : jika tidak ada konstruktor ini,
        // wajib anda tambahkan di kelas StudentRecord
        StudentRecord karyono = new StudentRecord("Karyono");
        StudentRecord songjongki = new StudentRecord("Song Jong-Ki", "Cibaduyut");
        StudentRecord masbejo = new StudentRecord(80, 90, 100);

        // tugas lab : M menyatakan jenis kelamin. silahkan tambahkan variabel ini
        StudentRecord ujang = new StudentRecord("Ujang Ronaldo", 'M');

        // memberi nama siswa
        dayu.setName("Dayu Anderson");
        lani.setName("Lani Rukoyah");
        bambang.setName("Cristopher Bambang");

        // menampilkan nama siswa "Dayu"
        System.out.println(dayu.getName());

        // menampilkan jumlah siswa
        System.out.println("Count=" + StudentRecord.getStudentCount());

        StudentRecord annaRecord = new StudentRecord();
        annaRecord.setName("Anna");
        annaRecord.setAddress("Philipina");
        annaRecord.setAge(15);
        annaRecord.setMathGrade(80);
        annaRecord.setEnglishGrade(95.5);
        annaRecord.setScienceGrade(100);

        // overload method
        annaRecord.print(annaRecord.getName());
        annaRecord.print(annaRecord.getEnglishGrade(),
                annaRecord.getMathGrade(),
                annaRecord.getScienceGrade());
        annaRecord.print(annaRecord.getName());
    }
}
