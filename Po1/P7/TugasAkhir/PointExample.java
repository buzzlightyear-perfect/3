public class PointExample {
    public static void main(String[] args) {
        Point titik = new Point(10, 20, 15);
        System.out.println("Awal -> x=" + titik.getX() + " y=" + titik.getY() + " z=" + titik.getZ());

        titik.geser(5, 5, 5);
        System.out.println("geser(dx,dy,dz) -> x=" + titik.getX() + " y=" + titik.getY() + " z=" + titik.getZ());

        titik.geser(3);
        System.out.println("geser(dx) -> x=" + titik.getX() + " y=" + titik.getY() + " z=" + titik.getZ());

        titik.geser(2, 4);
        System.out.println("geser(dx,dy) -> x=" + titik.getX() + " y=" + titik.getY() + " z=" + titik.getZ());
    }
}
