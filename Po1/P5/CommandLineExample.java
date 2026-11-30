public class CommandLineExample {
    public static void main(String[] args) {

        if (args.length < 2) {
            System.out.println("Masukkan dua angka sebagai argumen!");
            return;
        }

        double a = Double.parseDouble(args[0]);
        double b = Double.parseDouble(args[1]);

        double sum = a + b;
        double difference = a - b;
        double product = a * b;

        System.out.println("sum = " + formatNumber(sum));
        System.out.println("difference = " + formatNumber(difference));
        System.out.println("product = " + formatNumber(product));

        if (b != 0) {
            double quotient = a / b;
            System.out.println("quotient = " + formatNumber(quotient));
        } else {
            System.out.println("quotient = tidak terdefinisi (pembagian dengan nol)");
        }
    }

    private static String formatNumber(double value) {
        if (value == (long) value) {
            return Long.toString((long) value);
        }

        return Double.toString(value);
    }
}