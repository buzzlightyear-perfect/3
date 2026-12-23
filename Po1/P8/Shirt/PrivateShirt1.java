/**
 * Program VIII-10
 * Contoh kelas dengan field private dan satu pasang getter/setter.
 *
 * TUGAS (belum dikerjakan):
 * Buatlah method get dan set untuk idBaju, keterangan, harga, dan jmlStok.
 */
public class PrivateShirt1 {
    // ID default untuk baju
    private int idBaju = 0;

    // default
    private String keterangan = "-Keterangan Diperlukan-";

    // Kode warna R=Merah, G=Hijau, B=Biru, U=Tidak Ditentukan
    private char kodeWarna = 'U';

    // Harga default untuk semua barang
    private double harga = 0.0;

    // Default untuk jumlah barang
    private int jmlStok = 0;

    public char getKodeWarna() {
        return kodeWarna;
    }

    public void setKodeWarna(char kode) {
        kodeWarna = kode;
    }
    // Tugas : Buatlah method get dan set untuk idBaju,
    // keterangan, harga, dan jmlStok
}
