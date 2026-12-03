import java.util.Scanner;

public class Q5 {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        System.out.print("Enter the side length: ");
        double side = sc.nextDouble();
        System.out.println("Area of square: " + (side * side));
        sc.close();
    }
}
