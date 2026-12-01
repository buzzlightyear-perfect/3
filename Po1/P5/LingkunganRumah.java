import java.awt.Color;

public class LingkunganRumah {

    public static void main(String args[]) {

        Kucing sibengal = new Kucing();
        Kucing garfield = new Kucing();

        sibengal.warnaBulu = new Color(0, 1, 1);
        sibengal.nama = "Bengal Mujaer";
        sibengal.usia = 1;
        sibengal.bb = 4.5;

        sibengal.diadopsi("Rezki");

        garfield.warnaBulu = new Color(0, 2, 1);
        garfield.nama = "kunyit";
        garfield.usia = 2;
        garfield.bb = 2.3;

        garfield.dilepas("Bhaskoro");

        System.out.println("INFORMASI KUCING");
        System.out.println("KUCING 1");
        sibengal.cetakInformasi();
        System.out.println("KUCING 2");
        garfield.cetakInformasi();
    }
}