package module5;

public class BukuTest {
    public static void main(String[] args){

        Buku buku = new Buku();

        buku.penulis = "Bhaskoro Prayoga";
        buku.judul = "Let it happen";
        buku.ISBN = "255-008-1109";

        System.out.println("penulis = " + buku.penulis);
        System.out.println("judul = " + buku.judul);
        System.out.println("ISBN = " + buku.ISBN);
    }
}
