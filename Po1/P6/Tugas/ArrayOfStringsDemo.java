public class ArrayOfStringsDemo {
    public static void main(String[] args) {
        String[] anArray = {"String One", "String Two", "String Three"};
        char[] arChar = {'a', 'b', 'c'};

        for (int i = 0; i < anArray.length; i++) {
            System.out.println(anArray[i].toLowerCase());
        }

        System.out.print("Isi arChar: ");
        for (int i = 0; i < arChar.length; i++) {
            System.out.print(arChar[i] + " ");
        }
        System.out.println();
    }
}