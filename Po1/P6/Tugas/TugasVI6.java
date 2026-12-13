public class TugasVI6 {
    public static void main(String[] args) {
        int baris = 4;
        int kolom = 5;
        int[][] matriksA = new int[baris][kolom];
        int[][] matriksB = new int[baris][kolom];
        int[][] hasil = new int[baris][kolom];

        // Nilai matriks sama dengan Program VI-4: i + j
        for (int i = 0; i < baris; i++) {
            for (int j = 0; j < kolom; j++) {
                matriksA[i][j] = i + j;
                matriksB[i][j] = i + j;
            }
        }

        // Penjumlahan matriks
        for (int i = 0; i < baris; i++) {
            for (int j = 0; j < kolom; j++) {
                hasil[i][j] = matriksA[i][j] + matriksB[i][j];
            }
        }

        System.out.println("Matriks A:");
        cetak(matriksA);
        System.out.println("\nMatriks B:");
        cetak(matriksB);
        System.out.println("\nHasil Penjumlahan Matriks (A + B):");
        cetak(hasil);
    }

    static void cetak(int[][] m) {
        for (int i = 0; i < m.length; i++) {
            for (int j = 0; j < m[i].length; j++) {
                System.out.print(m[i][j] + " ");
            }
            System.out.println();
        }
    }
}
