package OOPHewan;

public class Kangoroo {
    public String nama;
    public int usia;
    public double berat;
    public double tinggiLompatan;
    public String habitat;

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