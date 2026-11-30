package module5;

public class PersonTest {
    public static void main(String[] args) {

        Person orang = new Person();

        orang.name = "Bhaskoro Prayoga Utomo";
        orang.gender = 'L';
        orang.age = 20;
        orang.dateOfBirth = "01 Januari 2006";
        orang.height = 170;
        orang.weight = 60;
        orang.address = "Bandung";

        System.out.println("=== BIODATA ===");
        orang.cetakBiodata();

        System.out.println("\n=== DATA FISIK ===");
        orang.cetakFisik();
    }
}