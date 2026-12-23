/**
 * Tugas VIII.1-2 no.1 (versi lengkap)
 * Melengkapi Program VIII-2: memberi nama dan menampilkan nama 2 siswa lainnya.
 */
public class StudentRecordExampleLengkap {
    public static void main(String[] args) {
        // membuat 3 object StudentRecord
        StudentRecordLengkap annaRecord = new StudentRecordLengkap();
        StudentRecordLengkap beahRecord = new StudentRecordLengkap();
        StudentRecordLengkap crisRecord = new StudentRecordLengkap();

        // Memberi nama siswa
        annaRecord.setName("Anna");
        beahRecord.setName("Beah");
        crisRecord.setName("Cris");

        // Menampilkan nama siswa
        System.out.println(annaRecord.getName());
        System.out.println(beahRecord.getName());
        System.out.println(crisRecord.getName());

        // Menampilkan jumlah siswa
        System.out.println("Count=" + StudentRecordLengkap.getStudentCount());
    }
}
