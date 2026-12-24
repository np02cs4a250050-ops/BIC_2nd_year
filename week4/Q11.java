public class Q11 {

    static void divide(int a, int b) {
        try {
            System.out.println("Answer: " + a / b);
        } catch (ArithmeticException e) {
            System.out.println("Cannot divide by zero");
        } finally {
            System.out.println("finally block runs");
        }
    }

    public static void main(String[] args) {
        divide(10, 2);
        divide(10, 0);
    }
}
