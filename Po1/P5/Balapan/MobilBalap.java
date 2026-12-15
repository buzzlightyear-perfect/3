package Balapan;


public class MobilBalap {

    public String platNomor;
    public String merkMobil;
    public int kecepatanMaksimal;
    public int kecepatanSaatIni;
    public double kapasitasBahanBakar;
    public double bahanBakarSaatIni;

    public MobilBalap(String platNomor, String merkMobil,
                      int kecepatanMaksimal, double kapasitasBahanBakar) {
        this.platNomor = platNomor;
        this.merkMobil = merkMobil;
        this.kecepatanMaksimal = kecepatanMaksimal;
        this.kapasitasBahanBakar = kapasitasBahanBakar;
        this.kecepatanSaatIni = 0;
        this.bahanBakarSaatIni = kapasitasBahanBakar;
    }

    public void akselerasi(int tambahan) {
        if (tambahan <= 0) {
            System.out.println("Tambahan kecepatan harus positif.");
            return;
        }

        if (bahanBakarSaatIni < 0.5) {
            System.out.println("Bahan bakar tidak cukup!");
            return;
        }

        kecepatanSaatIni += tambahan;

        if (kecepatanSaatIni > kecepatanMaksimal) {
            kecepatanSaatIni = kecepatanMaksimal;
        }

        bahanBakarSaatIni -= 0.5;

        System.out.println(merkMobil + " berakselerasi.");
    }

    public void rem(int pengurangan) {
        if (pengurangan <= 0) {
            System.out.println("Pengurangan harus positif.");
            return;
        }

        kecepatanSaatIni -= pengurangan;

        if (kecepatanSaatIni < 0) {
            kecepatanSaatIni = 0;
        }
    }

    public void isiBahanBakar(double liter) {
        if (liter > 0) {
            bahanBakarSaatIni += liter;

            if (bahanBakarSaatIni > kapasitasBahanBakar) {
                bahanBakarSaatIni = kapasitasBahanBakar;
            }
        }
    }

    public void cetakStatusDashboard() {
        double persentase = (bahanBakarSaatIni / kapasitasBahanBakar) * 100;

        System.out.println("Plat Nomor: " + platNomor);
        System.out.println("Merk Mobil: " + merkMobil);
        System.out.println("Kecepatan: " + kecepatanSaatIni + " km/jam");
        System.out.println("Sisa Bahan Bakar: " + bahanBakarSaatIni + " liter");
        System.out.println("Persentase Bahan Bakar: " + persentase + "%");
    }
}
