package OOP;

public class Person {
    public String name;
    public char gender;
    public int age;
    public String dateOfBirth;
    public float height;
    public float weight;
    public String address;
    public void cetakBiodata(String name, char gender, String address){
        System.out.println("Nama: " + name + "\nJenis Kelamin: " + gender + "\nAlamat: " + address);
    }
    public void cetakFisik(int age, String dateOfBirth, float height, float weight){
        System.out.println("umur:" + age);
        System.out.println("tanggal lahir:" + dateOfBirth);
        System.out.println("tinggi: " + height);
        System.out.println("berat: " + weight);
    }
}
