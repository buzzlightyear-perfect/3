/**
 * Program VIII-7
 * Test class PublicElevator. Semua field bersifat public sehingga bisa
 * diubah langsung dari luar kelas, termasuk nilai yang tidak masuk akal
 * (misal naik ke lantai 7 padahal gedung hanya 5 lantai).
 */
public class PublicElevatorTest {
    public static void main(String args[]) {
        PublicElevator pubElevator = new PublicElevator();

        pubElevator.bukaPintu = true;  // penumpang masuk
        pubElevator.bukaPintu = false; // pintu ditutup

        // pergi ke lantai 0 dibawah gedung
        pubElevator.lantaiSkrg--;
        pubElevator.lantaiSkrg++;

        // lompat ke lantai 7 (hanya ada 5 lantai dalam gedung)
        pubElevator.lantaiSkrg = 7;
        pubElevator.bukaPintu = true;  // penumpang masuk/keluar
        pubElevator.bukaPintu = false;
        pubElevator.lantaiSkrg = 1;    // menuju lantai pertama
        pubElevator.bukaPintu = true;  // penumpang masuk/keluar

        // elevator bergerak tanpa menutup pintu
        pubElevator.lantaiSkrg++;
        pubElevator.bukaPintu = false;
        pubElevator.lantaiSkrg--;
        pubElevator.lantaiSkrg--;

        System.out.println("Lantai sekarang : " + pubElevator.lantaiSkrg);
        System.out.println("Pintu terbuka   : " + pubElevator.bukaPintu);
    }
}
