public class DogTest {
  public static void main(String[] args) {
    Dog dog = new Dog();
    System.out.println("Berat awal: " + dog.getWeight());
    dog.setWeight(15);
    System.out.println("Berat setelah setWeight(15): " + dog.getWeight());
  }
}
