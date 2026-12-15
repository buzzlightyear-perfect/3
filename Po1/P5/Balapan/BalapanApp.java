package Balapan;


public class BalapanApp {

    public static void main(String[] args) {

        MobilBalap mobil1 = new MobilBalap(
            "D 1234 ABC", "Ferrari", 320, 60
        );

        MobilBalap mobil2 = new MobilBalap(
            "B 5678 XYZ", "Lamborghini", 350, 80
        );

        System.out.println("=== KONDISI AWAL MOBIL ===");

        System.out.println("\nMobil 1:");
        mobil1.cetakStatusDashboard();

        System.out.println("\nMobil 2:");
        mobil2.cetakStatusDashboard();

        System.out.println("\n=== MULAI BALAPAN ===");

        mobil1.akselerasi(100);
        mobil2.akselerasi(120);

        mobil1.akselerasi(150);
        mobil2.akselerasi(180);

        System.out.println("\n=== KONDISI SETELAH AKSELERASI ===");

        System.out.println("\nMobil 1:");
        mobil1.cetakStatusDashboard();

        System.out.println("\nMobil 2:");
        mobil2.cetakStatusDashboard();

        System.out.println("\n=== PROSES PENGEREMAN ===");

        mobil1.rem(80);
        mobil2.rem(100);

        System.out.println("\nMobil 1:");
        mobil1.cetakStatusDashboard();

        System.out.println("\nMobil 2:");
        mobil2.cetakStatusDashboard();

        System.out.println("\n=== ISI BAHAN BAKAR ===");

        mobil1.isiBahanBakar(10);
        mobil2.isiBahanBakar(15);

        System.out.println("\nMobil 1:");
        mobil1.cetakStatusDashboard();

        System.out.println("\nMobil 2:");
        mobil2.cetakStatusDashboard();
    }
}
