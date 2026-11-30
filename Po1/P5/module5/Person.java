package module5;

public class Person {
    public String name;
    public char gender;
    public int age;
    public String dateOfBirth;
    public float height;
    public float weight;
    public String address;

    public void cetakBiodata() {
        System.out.println("Nama: " + name);
        System.out.println("Gender: " + gender);
        System.out.println("Umur: " + age);
        System.out.println("Tanggal Lahir: " + dateOfBirth);
        System.out.println("Alamat: " + address);
    }

    public void cetakFisik() {
        System.out.println("Tinggi Badan: " + height + " cm");
        System.out.println("Berat Badan: " + weight + " kg");
    }
}