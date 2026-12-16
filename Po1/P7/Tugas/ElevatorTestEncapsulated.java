public class ElevatorTestEncapsulated {
    public static void main(String[] args) {
        ElevatorEncapsulated myElevator = new ElevatorEncapsulated();
        myElevator.openDoor();
        myElevator.closeDoor();
        myElevator.goUp();
        myElevator.goUp();
        myElevator.goUp();
        myElevator.openDoor();
        myElevator.closeDoor();
        myElevator.goDown();
        myElevator.openDoor();
        myElevator.closeDoor();
        myElevator.goDown();
        // TOP_FLOOR sekarang private, akses lewat getter
        myElevator.setFloor(myElevator.getTopFloor());
        myElevator.openDoor();
        System.out.println("Current floor: " + myElevator.getFloor());
        System.out.println("Door open? " + myElevator.checkDoorStatus());
        System.out.println("Bottom floor: " + myElevator.getBottomFloor());
    }
}
