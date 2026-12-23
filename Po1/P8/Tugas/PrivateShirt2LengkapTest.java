/**
 * Tugas VIII-12 (versi lengkap)
 * Test untuk PrivateShirt2Lengkap: kode warna salah dan harga/stok negatif
 * ditolak, sehingga nilai lama tetap dipakai.
 */
public class PrivateShirt2LengkapTest {
    public static void main(String[] args) {
        PrivateShirt2Lengkap privShirt = new PrivateShirt2Lengkap();

        privShirt.setIdBaju(101);
        privShirt.setKeterangan("Kemeja Flanel");
        privShirt.setKodeWarna('R');
        privShirt.setHarga(150000);
        privShirt.setJmlStok(10);

        System.out.println("Kode Warna : " + privShirt.getKodeWarna());

        // semua penolakan di bawah ini tidak mengubah nilai sebelumnya
        privShirt.setKodeWarna('Z');
        privShirt.setHarga(-5000);
        privShirt.setJmlStok(-3);
        privShirt.setIdBaju(0);
        privShirt.setKeterangan("  ");

        System.out.println("--- Setelah input salah ---");
        System.out.println("ID Baju    : " + privShirt.getIdBaju());
        System.out.println("Keterangan : " + privShirt.getKeterangan());
        System.out.println("Kode Warna : " + privShirt.getKodeWarna());
        System.out.println("Harga      : " + privShirt.getHarga());
        System.out.println("Stok       : " + privShirt.getJmlStok());
    }
}
