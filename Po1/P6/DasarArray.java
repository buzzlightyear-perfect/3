public class DasarArray {
    public static void main(String[] args) {
        int[] kumpulanNilai = {78, 85, 92, 64, 88, 95, 70};

        System.out.println("Panjang Total Array: " + kumpulanNilai.length);

        System.out.println("\n--- PENELUSURAN DENGAN LOOP INDEKS TRADISIONAL ---");

        for (int i = 0; i < kumpulanNilai.length; i++) {
            System.out.println("Elemen Indeks ke-[" + i + "] = " + kumpulanNilai[i]);
        }

        System.out.println("\n--- PENELUSURAN DENGAN ENHANCED FOR-EACH ---");
        int total = 0;
        for (int nilai : kumpulanNilai) {
            System.out.print(nilai + " ");
            total += nilai;
        }

        double rataRata = (double) total / kumpulanNilai.length;
        System.out.println("\nTotal Nilai: " + total + " | Rata-rata: " + rataRata);
    }
}
