public class DasarArray {
    public static void main(String[] args) {
        int[] kumpulanNilai = {78, 85, 92, 64, 88, 95, 70};

        System.out.println("Panjang Total Array: " + kumpulanNilai.length);

        System.out.println("\n--- PENELUSURAN DENGAN LOOP INDEKS TRADISIONAL ---");

        for (int i = 0; i < kumpulanNilai.length; i++) {
            System.out.println("Elemen Indeks ke-[" + i + "] = " + kumpulanNilai[i]);
        }
    }
}