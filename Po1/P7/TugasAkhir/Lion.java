public class Lion {
    private String nama;
    private int usia;
    private double berat;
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

    public String getHabitat() {
        return habitat;
    }

    public void setHabitat(String habitat) {
        this.habitat = habitat;
    }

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
