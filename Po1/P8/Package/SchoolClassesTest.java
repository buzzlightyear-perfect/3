/**
 * Tugas VIII-5
 * Class yang menggunakan class StudentRecord dari package schoolClasses.
 */
import schoolClasses.StudentRecord;

public class SchoolClassesTest {
    public static void main(String[] args) {
        // pemakaian class dari package lain
        StudentRecord siswa = new StudentRecord();

        System.out.println("Objek StudentRecord berhasil dibuat dari package schoolClasses.");
        System.out.println("Nama class : " + siswa.getClass().getName());
        System.out.println("Package    : " + siswa.getClass().getPackageName());
    }
}
