/**
 * Tugas VIII-10 (versi lengkap)
 * PrivateShirt1 dengan getter/setter untuk idBaju, keterangan, harga, jmlStok.
 * Validasi belum ada, sama seperti perilaku Program VIII-11.
 */
public class PrivateShirt1Lengkap {
    private int idBaju = 0;
    private String keterangan = "-Keterangan Diperlukan-";
    private char kodeWarna = 'U';
    private double harga = 0.0;
    private int jmlStok = 0;

    public int getIdBaju() {
        return idBaju;
    }

    public void setIdBaju(int id) {
        idBaju = id;
    }

    public String getKeterangan() {
        return keterangan;
    }

    public void setKeterangan(String ket) {
        keterangan = ket;
    }

    public char getKodeWarna() {
        return kodeWarna;
    }

    public void setKodeWarna(char kode) {
        kodeWarna = kode;
    }

    public double getHarga() {
        return harga;
    }

    public void setHarga(double h) {
        harga = h;
    }

    public int getJmlStok() {
        return jmlStok;
    }

    public void setJmlStok(int stok) {
        jmlStok = stok;
    }
}
