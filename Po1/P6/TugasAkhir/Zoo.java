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
            lions[i].nama = namaLion[i];
            lions[i].usia = 3 + i;
            lions[i].berat = 180 + (i * 5);
            lions[i].habitat = "Savanna";

            horses[i] = new Horse();
            horses[i].nama = namaHorse[i];
            horses[i].usia = 4 + i;
            horses[i].berat = 400 + (i * 10);
            horses[i].warna = (i % 2 == 0) ? "Cokelat" : "Hitam";
            horses[i].jenis = "Mustang";

            kangoroos[i] = new Kangoroo();
            kangoroos[i].nama = namaKangoroo[i];
            kangoroos[i].usia = 2 + i;
            kangoroos[i].berat = 60 + (i * 5);
            kangoroos[i].tinggiLompatan = 2.0 + (i * 0.5);
            kangoroos[i].habitat = "Australia";
        }

        System.out.println("=== ARRAY OF LION (length = 5) ===");
        for (int i = 0; i < lions.length; i++) {
            System.out.println("Lion[" + i + "] " + lions[i].nama + " | usia " + lions[i].usia
                    + " | berat " + lions[i].berat + " kg | " + lions[i].habitat);
        }

        System.out.println("\n=== ARRAY OF HORSE (length = 5) ===");
        for (int i = 0; i < horses.length; i++) {
            System.out.println("Horse[" + i + "] " + horses[i].nama + " | usia " + horses[i].usia
                    + " | berat " + horses[i].berat + " kg | " + horses[i].warna + " | " + horses[i].jenis);
        }

        System.out.println("\n=== ARRAY OF KANGOROO (length = 5) ===");
        for (int i = 0; i < kangoroos.length; i++) {
            System.out.println("Kangoroo[" + i + "] " + kangoroos[i].nama + " | usia " + kangoroos[i].usia
                    + " | berat " + kangoroos[i].berat + " kg | lompatan " + kangoroos[i].tinggiLompatan
                    + " m | " + kangoroos[i].habitat);
        }
    }
}
