public class Q4 {
    public static void main(String[] args) {
        // loop so that all three exceptions can be seen
        for (int choice = 1; choice <= 3; choice++) {
            try {
                if (choice == 1) {
                    System.out.println(5 / 0);
                } else if (choice == 2) {
                    int[] arr = new int[3];
                    System.out.println(arr[5]);
                } else {
                    String s = null;
                    System.out.println(s.length());
                }
            } catch (ArithmeticException e) {
                System.out.println("Arithmetic problem: " + e.getMessage());
            } catch (ArrayIndexOutOfBoundsException e) {
                System.out.println("Wrong array index");
            } catch (NullPointerException e) {
                System.out.println("The string is null");
            }
        }
    }
}
