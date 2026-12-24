import java.util.Scanner;

public class Q9 {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        System.out.print("Enter marks (0-100): ");

        try {
            int marks = Integer.parseInt(sc.nextLine().trim());
            if (marks < 0 || marks > 100) {
                throw new IllegalArgumentException("Marks must be between 0 and 100");
            }
            System.out.println("Marks = " + marks);
        } catch (NumberFormatException e) {
            System.out.println("Please enter a whole number");
        } catch (IllegalArgumentException e) {
            System.out.println(e.getMessage());
        }
        sc.close();
    }
}
