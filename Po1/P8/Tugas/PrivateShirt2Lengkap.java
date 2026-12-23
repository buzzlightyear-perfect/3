/**
 * Tugas VIII-12 (versi lengkap)
 * PrivateShirt2: getter/setter lengkap dengan validasi.
 * Nilai yang salah ditolak, nilai lama tetap dipakai.
 */
public class PrivateShirt2Lengkap {
    private int idBaju = 0;
    private String keterangan = "-Keterangan Diperlukan-";
    private char kodeWarna = 'U';
    private double harga = 0.0;
    private int jmlStok = 0;

    public int getIdBaju() {
        return idBaju;
    }

    public void setIdBaju(int id) {
        if (id <= 0) {
            System.out.println("idBaju salah, harus lebih besar dari 0");
            return;
        }
        idBaju = id;
    }

    public String getKeterangan() {
        return keterangan;
    }

    public void setKeterangan(String ket) {
        if (ket == null || ket.trim().isEmpty()) {
            System.out.println("keterangan salah, tidak boleh kosong");
            return;
        }
        keterangan = ket;
    }

    public char getKodeWarna() {
        return kodeWarna;
    }

    public void setKodeWarna(char kode) {
        switch (kode) {
        case 'R':
        case 'G':
        case 'B':
        case 'U':
            kodeWarna = kode;
            break;
        default:
            System.out.println("kodeWarna salah, gunakan R, G, atau B");
        }
    }

    public double getHarga() {
        return harga;
    }

    public void setHarga(double h) {
        if (h < 0) {
            System.out.println("harga salah, tidak boleh negatif");
            return;
        }
        harga = h;
    }

    public int getJmlStok() {
        return jmlStok;
    }

    public void setJmlStok(int stok) {
        if (stok < 0) {
            System.out.println("jmlStok salah, tidak boleh negatif");
            return;
        }
        jmlStok = stok;
    }
}
