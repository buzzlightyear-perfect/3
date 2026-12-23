/**
 * Tugas VIII-10 (versi lengkap)
 * Test untuk PrivateShirt1Lengkap: karena setter tanpa validasi, semua nilai
 * diterima apa adanya (termasuk kode warna 'Z' dan stok negatif).
 */
public class PrivateShirt1LengkapTest {
    public static void main(String[] args) {
        PrivateShirt1Lengkap privShirt = new PrivateShirt1Lengkap();

        privShirt.setIdBaju(101);
        privShirt.setKeterangan("Kemeja Flanel");
        privShirt.setKodeWarna('R');
        privShirt.setHarga(150000);
        privShirt.setJmlStok(10);

        System.out.println("ID Baju    : " + privShirt.getIdBaju());
        System.out.println("Keterangan : " + privShirt.getKeterangan());
        System.out.println("Kode Warna : " + privShirt.getKodeWarna());
        System.out.println("Harga      : " + privShirt.getHarga());
        System.out.println("Stok       : " + privShirt.getJmlStok());

        // nilai salah tetap diterima karena tidak ada validasi
        privShirt.setKodeWarna('Z');
        privShirt.setHarga(-5000);
        privShirt.setJmlStok(-3);

        System.out.println("Kode Warna : " + privShirt.getKodeWarna());
        System.out.println("Harga      : " + privShirt.getHarga());
        System.out.println("Stok       : " + privShirt.getJmlStok());
    }
}
