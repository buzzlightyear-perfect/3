package OOPHewan;
public class Lion {
    public String nama;
    public int usia;
    public double berat;
    public String habitat;

    public void cetakInformasi() {
        System.out.println("Nama Singa: " + nama);
        System.out.println("Usia: " + usia + " tahun");
        System.out.println("Berat: " + berat + " kg");
        System.out.println("Habitat: " + habitat);
    }

    public void mengaum() {
        System.out.println(nama + " sedang mengaum.");
    }

    public void berburu() {
        System.out.println(nama + " sedang berburu.");
    }
}
