public class ProgramVI5 {
    public static void main(String[] args) {
        int baris = 4;
        int kolom = 5;
        int[][] matrix = new int[baris][kolom];

        // Mengisi nilai matriks = indeks baris + indeks kolom
        for (int i = 0; i < matrix.length; i++) {
            for (int j = 0; j < matrix[i].length; j++) {
                matrix[i][j] = i + j;
            }
        }

        // Menampilkan matriks
        for (int i = 0; i < matrix.length; i++) {
            for (int j = 0; j < matrix[i].length; j++) {
                System.out.print(matrix[i][j] + " ");
            }
            System.out.println();
        }
    }
}