public class Kangoroo {
    private String nama;
    private int usia;
    private double berat;
    private double tinggiLompatan;
    private String habitat;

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

    public double getTinggiLompatan() {
        return tinggiLompatan;
    }

    public void setTinggiLompatan(double tinggiLompatan) {
        this.tinggiLompatan = tinggiLompatan;
    }

    public String getHabitat() {
        return habitat;
    }

    public void setHabitat(String habitat) {
        this.habitat = habitat;
    }

    public void cetakInformasi() {
        System.out.println("Nama: " + nama);
        System.out.println("Usia: " + usia);
        System.out.println("Berat: " + berat);
        System.out.println("Tinggi Lompatan: " + tinggiLompatan);
        System.out.println("Habitat: " + habitat);
    }

    public void melompat() {
        System.out.println(nama + " sedang melompat.");
    }

    public void makan() {
        System.out.println(nama + " sedang makan.");
    }
}
