
package OOP;

public class TestPerson {
    public static void main(String[] args) {

        Person dokter = new Person();

        dokter.cetakBiodata(
            "Bhaskoro Prayoga",
            'L',
            "Bandung"
        );

        dokter.cetakFisik(
            20,
            "01 Januari 2006",
            170,
            60
        );
    }
}
