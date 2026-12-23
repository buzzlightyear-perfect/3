/**
 * Tugas VIII-9 (versi lengkap)
 * Test class yang sama alurnya dengan Program VIII-9, tetapi memakai method
 * public karena field PrivateElevator1Encapsulated sudah private.
 */
public class PrivateElevator1EncapsulatedTest {
    public static void main(String[] args) {
        PrivateElevator1Encapsulated privElevator = new PrivateElevator1Encapsulated();

        privElevator.bukaPintu();   // penumpang masuk
        privElevator.tutupPintu();  // pintu ditutup

        // pergi ke lantai 0 dibawah gedung: ditolak karena LANTAI_BAWAH = 1
        privElevator.turunLantai();
        privElevator.naikLantai();

        // lompat ke lantai 7 (hanya ada 5 lantai dalam gedung): ditolak
        privElevator.keLantai(7);
        privElevator.bukaPintu();   // penumpang masuk/keluar
        privElevator.tutupPintu();

        privElevator.keLantai(1);   // menuju lantai pertama
        privElevator.bukaPintu();   // penumpang masuk/keluar

        // elevator bergerak tanpa menutup pintu
        privElevator.naikLantai();
        privElevator.tutupPintu();
        privElevator.turunLantai();
        privElevator.turunLantai();

        // uji kapasitas
        privElevator.tambahBerat(600);
        privElevator.tambahBerat(500);
        privElevator.kurangiBerat(600);

        System.out.println("--- Status akhir ---");
        System.out.println("Lantai sekarang : " + privElevator.getLantaiSkrg());
        System.out.println("Pintu terbuka   : " + privElevator.isBukaPintu());
        System.out.println("Berat           : " + privElevator.getBerat() + " kg");
        System.out.println("Overload?       : " + privElevator.isOverload());
    }
}
