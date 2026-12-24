import java.util.Scanner;

public class Q19 {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);

        // keep asking until the input is valid
        while (true) {
            System.out.print("Enter a number: ");
            if (!sc.hasNextLine()) {
                break;
            }
            try {
                int n = Integer.parseInt(sc.nextLine().trim());
                System.out.println("Square = " + (long) n * n);
                break;
            } catch (NumberFormatException e) {
                System.out.println("Invalid input, try again");
            }
        }
        sc.close();
    }
}
