/**
 * Tugas VIII.1-2 / VIII.3 / VIII.4 (versi lengkap)
 * Kelas StudentRecord dengan 5 konstruktor (overloading), static counter,
 * seluruh setter/getter, dan method total nilai.
 *
 * Seluruh TODO pada StudentRecord.java (root) sudah dikerjakan di sini.
 */
public class StudentRecordLengkap {
    private String name;
    private String address;
    private int age;
    private double mathGrade;
    private double englishGrade;
    private double scienceGrade;
    private double average;

    // M menyatakan jenis kelamin
    private char jenisKelamin;

    // variabel static: milik kelas, bukan milik objek
    private static int STUDENTCOUNT;

    // 1. constructor default
    public StudentRecordLengkap() {
        STUDENTCOUNT++;
    }

    // 2. constructor dengan nama
    public StudentRecordLengkap(String temp) {
        this.name = temp;
        STUDENTCOUNT++;
    }

    // 3. constructor dengan nama dan alamat
    public StudentRecordLengkap(String name, String address) {
        this.name = name;
        this.address = address;
        STUDENTCOUNT++;
    }

    // 4. constructor dengan tiga nilai
    public StudentRecordLengkap(double mGrade, double eGrade, double sGrade) {
        this.mathGrade = mGrade;
        this.englishGrade = eGrade;
        this.scienceGrade = sGrade;
        this.average = getAverage();
        STUDENTCOUNT++;
    }

    // 5. constructor dengan nama dan jenis kelamin
    public StudentRecordLengkap(String name, char jenisKelamin) {
        this.name = name;
        this.jenisKelamin = jenisKelamin;
        STUDENTCOUNT++;
    }

    // ---- getter dan setter ----

    public String getName() {
        return name;
    }

    public void setName(String name) {
        this.name = name;
    }

    public String getAddress() {
        return address;
    }

    public void setAddress(String address) {
        this.address = address;
    }

    public int getAge() {
        return age;
    }

    public void setAge(int age) {
        this.age = age;
    }

    public double getMathGrade() {
        return mathGrade;
    }

    public void setMathGrade(double mathGrade) {
        this.mathGrade = mathGrade;
        this.average = getAverage();
    }

    public double getEnglishGrade() {
        return englishGrade;
    }

    public void setEnglishGrade(double englishGrade) {
        this.englishGrade = englishGrade;
        this.average = getAverage();
    }

    public double getScienceGrade() {
        return scienceGrade;
    }

    public void setScienceGrade(double scienceGrade) {
        this.scienceGrade = scienceGrade;
        this.average = getAverage();
    }

    public double getAverage() {
        double result = 0;
        result = (mathGrade + englishGrade + scienceGrade) / 3;
        return result;
    }

    public char getJenisKelamin() {
        return jenisKelamin;
    }

    public void setJenisKelamin(char jenisKelamin) {
        this.jenisKelamin = jenisKelamin;
    }

    // method untuk menghitung total nilai siswa
    public double getTotal() {
        return mathGrade + englishGrade + scienceGrade;
    }

    public static int getStudentCount() {
        return STUDENTCOUNT;
    }

    // ---- overload method print ----

    public void print(String nama) {
        System.out.println("Name : " + name);
        System.out.println("Address : " + address);
        System.out.println("Age : " + age);
        System.out.println("Jenis Kelamin : " + jenisKelamin);
    }

    public void print(double eGrade, double mGrade, double sGrade) {
        System.out.println("Name : " + name);
        System.out.println("Math Grade : " + mGrade);
        System.out.println("English Grade : " + eGrade);
        System.out.println("Science Grade : " + sGrade);
        System.out.println("Average : " + getAverage());
        System.out.println("Total : " + getTotal());
    }
}
