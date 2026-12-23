/**
 * Program VIII-9
 * Test class PrivateElevator1.
 *
 * Catatan: isi class ini sengaja dipertahankan seperti di modul. Karena semua
 * field PrivateElevator1 sudah private, baris-baris seperti
 * privElevator.bukaPintu = true; TIDAK bisa dikompilasi. Inilah materi yang
 * ingin ditunjukkan modul: akses langsung dari luar kelas sudah tidak diizinkan,
 * sehingga perlu method public (getter/setter) sebagai perantara.
 */
public class PrivateElevator1Test {
    public static void main(String args[]) {
        PrivateElevator1 privElevator = new PrivateElevator1();

        privElevator.bukaPintu = true;  // penumpang masuk
        privElevator.bukaPintu = false; // pintu ditutup
        // pergi ke lantai 0 dibawah gedung
        privElevator.lantaiSkrg--;
        privElevator.lantaiSkrg++;

        // lompat ke lantai 7 (hanya ada 5 lantai dalam gedung)
        privElevator.lantaiSkrg = 7;
        privElevator.bukaPintu = true;  // penumpang masuk/keluar
        privElevator.bukaPintu = false;
        privElevator.lantaiSkrg = 1;    // menuju lantai pertama
        privElevator.bukaPintu = true;  // penumpang masuk/keluar
        privElevator.lantaiSkrg++;      // elevator bergerak tanpa menutup pintu
        privElevator.bukaPintu = false;
        privElevator.lantaiSkrg--;
        privElevator.lantaiSkrg--;
    }
}
