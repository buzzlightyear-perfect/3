public class Horse {
    private String nama;
    private int usia;
    private double berat;
    private String warna;
    private String jenis;

    public String getNama() {
        return nama;
    }

    public void setNama(String nama) {
        this.nama = nama;
    }

    public int getUsia() {
        return usia;
    }

    public void setUsia(int usia) {
        this.usia = usia;
    }

    public double getBerat() {
        return berat;
    }

    public void setBerat(double berat) {
        this.berat = berat;
    }

    public String getWarna() {
        return warna;
    }

    public void setWarna(String warna) {
        this.warna = warna;
    }

    public String getJenis() {
        return jenis;
    }

    public void setJenis(String jenis) {
        this.jenis = jenis;
    }

    public void cetakInformasi() {
        System.out.println("Nama: " + nama);
        System.out.println("Usia: " + usia);
        System.out.println("Berat: " + berat);
        System.out.println("Warna: " + warna);
        System.out.println("Jenis: " + jenis);
    }

    public void berlari() {
        System.out.println(nama + " sedang berlari.");
    }

    public void makan() {
        System.out.println(nama + " sedang makan rumput.");
    }
}
