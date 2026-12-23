/**
 * Tugas VIII-9 (versi encapsulated)
 * PrivateElevator1 dengan field private dan method public sebagai perantara,
 * sehingga test class tidak lagi mengakses field langsung.
 */
public class PrivateElevator1Encapsulated {
    private boolean bukaPintu = false;
    private int lantaiSkrg = 1;
    private int berat = 0;

    private final int KAPASITAS = 1000;
    private final int LANTAI_ATAS = 5;
    private final int LANTAI_BAWAH = 1;

    public void bukaPintu() {
        bukaPintu = true;
        System.out.println("Pintu dibuka");
    }

    public void tutupPintu() {
        bukaPintu = false;
        System.out.println("Pintu ditutup");
    }

    public boolean isBukaPintu() {
        return bukaPintu;
    }

    // naik satu lantai, tidak boleh melewati LANTAI_ATAS
    public void naikLantai() {
        if (lantaiSkrg >= LANTAI_ATAS) {
            System.out.println("Sudah di lantai teratas (" + LANTAI_ATAS + ")");
            return;
        }
        lantaiSkrg++;
        System.out.println("Naik ke lantai " + lantaiSkrg);
    }

    // turun satu lantai, tidak boleh melewati LANTAI_BAWAH
    public void turunLantai() {
        if (lantaiSkrg <= LANTAI_BAWAH) {
            System.out.println("Sudah di lantai terbawah (" + LANTAI_BAWAH + ")");
            return;
        }
        lantaiSkrg--;
        System.out.println("Turun ke lantai " + lantaiSkrg);
    }

    // pindah langsung ke lantai tertentu dengan validasi
    public void keLantai(int lantai) {
        if (lantai < LANTAI_BAWAH || lantai > LANTAI_ATAS) {
            System.out.println("Lantai " + lantai + " tidak ada. Gedung hanya "
                    + LANTAI_BAWAH + " sampai " + LANTAI_ATAS);
            return;
        }
        lantaiSkrg = lantai;
        System.out.println("Menuju lantai " + lantaiSkrg);
    }

    public int getLantaiSkrg() {
        return lantaiSkrg;
    }

    public void tambahBerat(int kg) {
        if (berat + kg > KAPASITAS) {
            System.out.println("Melebihi kapasitas " + KAPASITAS + " kg");
            return;
        }
        berat += kg;
        System.out.println("Berat sekarang " + berat + " kg");
    }

    public void kurangiBerat(int kg) {
        berat = Math.max(0, berat - kg);
        System.out.println("Berat sekarang " + berat + " kg");
    }

    public int getBerat() {
        return berat;
    }

    public boolean isOverload() {
        return berat > KAPASITAS;
    }

    public int getKapasitas() {
        return KAPASITAS;
    }
}
