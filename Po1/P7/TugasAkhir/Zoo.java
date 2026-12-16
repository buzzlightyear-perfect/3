public class Zoo {
    public static void main(String[] args) {
        Lion[] lions = new Lion[5];
        Horse[] horses = new Horse[5];
        Kangoroo[] kangoroos = new Kangoroo[5];

        String[] namaLion = {"Simba", "Mufasa", "Nala", "Scar", "Kiara"};
        String[] namaHorse = {"Spirit", "Black Beauty", "Thunder", "Bucephalus", "Silver"};
        String[] namaKangoroo = {"Kiko", "Kaka", "Roo", "Joey", "Kangy"};

        for (int i = 0; i < 5; i++) {
            lions[i] = new Lion();
            lions[i].setNama(namaLion[i]);
            lions[i].setUsia(3 + i);
            lions[i].setBerat(180 + (i * 5));
            lions[i].setHabitat("Savanna");

            horses[i] = new Horse();
            horses[i].setNama(namaHorse[i]);
            horses[i].setUsia(4 + i);
            horses[i].setBerat(400 + (i * 10));
            horses[i].setWarna((i % 2 == 0) ? "Cokelat" : "Hitam");
            horses[i].setJenis("Mustang");

            kangoroos[i] = new Kangoroo();
            kangoroos[i].setNama(namaKangoroo[i]);
            kangoroos[i].setUsia(2 + i);
            kangoroos[i].setBerat(60 + (i * 5));
            kangoroos[i].setTinggiLompatan(2.0 + (i * 0.5));
            kangoroos[i].setHabitat("Australia");
        }

        System.out.println("=== ARRAY OF LION (length = 5) ===");
        for (int i = 0; i < lions.length; i++) {
            System.out.println("Lion[" + i + "] " + lions[i].getNama() + " | usia " + lions[i].getUsia()
                    + " | berat " + lions[i].getBerat() + " kg | " + lions[i].getHabitat());
        }

        System.out.println("\n=== ARRAY OF HORSE (length = 5) ===");
        for (int i = 0; i < horses.length; i++) {
            System.out.println("Horse[" + i + "] " + horses[i].getNama() + " | usia " + horses[i].getUsia()
                    + " | berat " + horses[i].getBerat() + " kg | " + horses[i].getWarna() + " | " + horses[i].getJenis());
        }

        System.out.println("\n=== ARRAY OF KANGOROO (length = 5) ===");
        for (int i = 0; i < kangoroos.length; i++) {
            System.out.println("Kangoroo[" + i + "] " + kangoroos[i].getNama() + " | usia " + kangoroos[i].getUsia()
                    + " | berat " + kangoroos[i].getBerat() + " kg | lompatan " + kangoroos[i].getTinggiLompatan()
                    + " m | " + kangoroos[i].getHabitat());
        }
    }
}
