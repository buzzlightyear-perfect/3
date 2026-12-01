package OOPHewan;

public class Zoo {
    public static void main(String[] args) {

        Lion lion1 = new Lion();
        lion1.nama = "Simba";
        lion1.usia = 5;
        lion1.berat = 190;
        lion1.habitat = "Savanna";

        Lion lion2 = new Lion();
        lion2.nama = "Mufasa";
        lion2.usia = 8;
        lion2.berat = 210;
        lion2.habitat = "Hutan";

        Horse horse1 = new Horse();
        horse1.nama = "Spirit";
        horse1.usia = 4;
        horse1.berat = 400;
        horse1.warna = "Cokelat";
        horse1.jenis = "Mustang";

        Horse horse2 = new Horse();
        horse2.nama = "Black Beauty";
        horse2.usia = 6;
        horse2.berat = 450;
        horse2.warna = "Hitam";
        horse2.jenis = "Thoroughbred";

        Kangoroo kangoroo1 = new Kangoroo();
        kangoroo1.nama = "Kiko";
        kangoroo1.usia = 3;
        kangoroo1.berat = 70;
        kangoroo1.tinggiLompatan = 2.5;
        kangoroo1.habitat = "Australia";

        Kangoroo kangoroo2 = new Kangoroo();
        kangoroo2.nama = "Kaka";
        kangoroo2.usia = 5;
        kangoroo2.berat = 80;
        kangoroo2.tinggiLompatan = 3;
        kangoroo2.habitat = "Padang Rumput";

        System.out.println("=== LION ===");
        lion1.cetakInformasi();
        lion1.mengaum();
        lion2.cetakInformasi();
        lion2.berburu();

        System.out.println("\n=== HORSE ===");
        horse1.cetakInformasi();
        horse1.berlari();
        horse2.cetakInformasi();
        horse2.makan();

        System.out.println("\n=== KANGOROO ===");
        kangoroo1.cetakInformasi();
        kangoroo1.melompat();
        kangoroo2.cetakInformasi();
        kangoroo2.makan();
    }
}