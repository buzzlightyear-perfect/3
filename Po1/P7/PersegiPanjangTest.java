public class PersegiPanjangTest {
  public static void main(String[] args) {
    PersegiPanjang p = new PersegiPanjang();
    p.setDimensi(8, 5);
    System.out.println("Panjang: " + p.panjang);
    System.out.println("Lebar: " + p.lebar);
    System.out.println("Luas: " + p.hitungLuas());
    System.out.println("Keliling: " + p.hitungKeliling());
  }
}
