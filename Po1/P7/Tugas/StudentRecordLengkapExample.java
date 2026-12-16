public class StudentRecordLengkapExample {
  public static void main(String[] args) {
    StudentRecordLengkap annaRecord = new StudentRecordLengkap();
    StudentRecordLengkap beahRecord = new StudentRecordLengkap();
    StudentRecordLengkap crisRecord = new StudentRecordLengkap();

    annaRecord.setName("Anna");
    beahRecord.setName("Beah");
    crisRecord.setName("Cris");

    annaRecord.setAddress("Cimahi");
    annaRecord.setAge(19);
    annaRecord.setMathGrade(80);
    annaRecord.setEnglishGrade(90);
    annaRecord.setScienceGrade(70);

    System.out.println("Nama: " + annaRecord.getName());
    System.out.println("Alamat: " + annaRecord.getAddress());
    System.out.println("Usia: " + annaRecord.getAge());
    System.out.println("Rata-rata: " + annaRecord.getAverage());
    System.out.println("Nama: " + beahRecord.getName());
    System.out.println("Nama: " + crisRecord.getName());
    System.out.println("Count=" + StudentRecordLengkap.getStudentCount());
  }
}
