public class TugasVI1_2 {
    public static void main(String[] args) {
        int[] anArray = new int[12]; 

        for (int i = 0; i < anArray.length; i++) {
            double N = Math.pow(2, i);
            anArray[i] = (int) N;
        }

        for (int i = 0; i < anArray.length; i++) {
            System.out.println("Indeks " + i + " = " + anArray[i]);
        }
    }
}