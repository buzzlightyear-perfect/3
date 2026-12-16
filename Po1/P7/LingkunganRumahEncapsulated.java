import java.awt.Color;

public class LingkunganRumahEncapsulated {

    public static void main(String args[]) {

        KucingEncapsulated sibengal = new KucingEncapsulated();
        KucingEncapsulated garfield = new KucingEncapsulated();

        sibengal.setWarnaBulu(new Color(0, 1, 1));
        sibengal.setNama("Bengal Mujaer");
        sibengal.setUsia(1);
        sibengal.setBb(4.5);
        sibengal.diadopsi("Rezki");

        garfield.setWarnaBulu(new Color(0, 2, 1));
        garfield.setNama("kunyit");
        garfield.setUsia(2);
        garfield.setBb(2.3);
        garfield.dilepas("Bhaskoro");

        System.out.println("INFORMASI KUCING");
        System.out.println("KUCING 1");
        sibengal.cetakInformasi();
        System.out.println("KUCING 2");
        garfield.cetakInformasi();
    }
}
