/**
 * Program VIII-2
 * Contoh pemakaian kelas StudentRecord (Program VIII-1/VIII-3).
 *
 * TUGAS VIII.1-2 (belum dikerjakan):
 * 1. Tambahkan code untuk 2 siswa lainnya (lihat baris komentar!)
 */
public class StudentRecordExample {
    public static void main(String[] args) {
        // membuat 3 object StudentRecord
        StudentRecord annaRecord = new StudentRecord();
        StudentRecord beahRecord = new StudentRecord();
        StudentRecord crisRecord = new StudentRecord();

        // Memberi nama siswa
        annaRecord.setName("Anna");

        // lengkapi untuk nama 2 siswa lainnya!

        // Menampilkan nama siswa "Anna"
        System.out.println(annaRecord.getName());

        // lengkapi untuk 2 nama lainnya

        // Menampilkan jumlah siswa
        System.out.println("Count=" + StudentRecord.getStudentCount());
    }
}
