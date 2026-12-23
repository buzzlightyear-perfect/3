/**
 * Program VIII-12
 * Versi PrivateShirt dengan validasi pada setKodeWarna.
 *
 * TUGAS (belum dikerjakan): lengkapi class ini
 * (getter/setter untuk idBaju, keterangan, harga, jmlStok, plus validasi).
 */
public class PrivateShirt2 {
    private int idBaju = 0;                                    // ID default untuk baju
    private String keterangan = "-Keterangan Diperlukan-";      // default

    // Kode warna R=Merah, G=Hijau, B=Biru, U=Tidak Ditentukan
    private char kodeWarna = 'U';
    private double harga = 0.0;                                 // Harga default semua barang
    private int jmlStok = 0;                                    // Default jumlah barang

    public char getKodeWarna() {
        return kodeWarna;
    }

    public void setKodeWarna(char kode) {
        switch (kode) {
        case 'R':
        case 'G':
        case 'B':
            kodeWarna = kode;
            break;
        default:
            System.out.println("kodeWarna salah, gunakan R, G, atau B");
        }
    }

    // Tugas : lengkapi class ini
}
