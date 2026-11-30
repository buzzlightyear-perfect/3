package OOP;

public class TestPerson {
    public static void main (String[] args){

        Person dokter = new Person();

        dokter.cetakBiodata(
            "Bhaskoro Prayoga",
            'L',
            "bandung"
        );

        System.out.println();

        dokter.cetakFisik(
            22,
            "14 Maret 2004",
            170.0f,
            60.0f
        );
    }
}
