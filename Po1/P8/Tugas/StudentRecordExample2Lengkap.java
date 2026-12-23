/**
 * Tugas VIII.3-VIII.4 (versi lengkap)
 * Melengkapi Program VIII-4: memakai seluruh konstruktor, setter, dan
 * overload method print yang sudah jadi di StudentRecordLengkap.
 */
public class StudentRecordExample2Lengkap {
    public static void main(String[] args) {
        // membuat 3 object StudentRecord
        StudentRecordLengkap dayu = new StudentRecordLengkap();
        StudentRecordLengkap lani = new StudentRecordLengkap();
        StudentRecordLengkap bambang = new StudentRecordLengkap();

        // versi baru sesuai konstruktor yang ditambahkan
        StudentRecordLengkap karyono = new StudentRecordLengkap("Karyono");
        StudentRecordLengkap songjongki = new StudentRecordLengkap("Song Jong-Ki", "Cibaduyut");
        StudentRecordLengkap masbejo = new StudentRecordLengkap(80, 90, 100);

        // M menyatakan jenis kelamin
        StudentRecordLengkap ujang = new StudentRecordLengkap("Ujang Ronaldo", 'M');

        // memberi nama siswa
        dayu.setName("Dayu Anderson");
        lani.setName("Lani Rukoyah");
        bambang.setName("Cristopher Bambang");

        // menampilkan nama siswa "Dayu"
        System.out.println(dayu.getName());

        // menampilkan jumlah siswa
        System.out.println("Count=" + StudentRecordLengkap.getStudentCount());

        StudentRecordLengkap annaRecord = new StudentRecordLengkap();
        annaRecord.setName("Anna");
        annaRecord.setAddress("Philipina");
        annaRecord.setAge(15);
        annaRecord.setJenisKelamin('F');
        annaRecord.setMathGrade(80);
        annaRecord.setEnglishGrade(95.5);
        annaRecord.setScienceGrade(100);

        // overload method
        annaRecord.print(annaRecord.getName());
        annaRecord.print(annaRecord.getEnglishGrade(),
                annaRecord.getMathGrade(),
                annaRecord.getScienceGrade());
    }
}
