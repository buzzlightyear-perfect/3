package OOPHewan;

public class Horse {
    public String nama;
    public int usia;
    public double berat;
    public String warna;
    public String jenis;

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