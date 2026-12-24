import java.util.InputMismatchException;
import java.util.Scanner;

class NegativeNumberException extends Exception {
    NegativeNumberException(String msg) {
        super(msg);
    }
}

public class Q6 {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        try {
            System.out.print("Enter a number: ");
            int n = sc.nextInt();
            if (n < 0) {
                throw new NegativeNumberException("Number cannot be negative");
            }
            System.out.println("You entered " + n);
        } catch (NegativeNumberException e) {
            System.out.println(e.getMessage());
        } catch (InputMismatchException e) {
            System.out.println("That is not an integer");
        }
        sc.close();
    }
}
