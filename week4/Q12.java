public class Q12 {

    static int test(int b) {
        try {
            return 10 / b;
        } catch (ArithmeticException e) {
            return -1;
        } finally {
            System.out.println("finally executed (b = " + b + ")");
        }
    }

    public static void main(String[] args) {
        System.out.println("Returned " + test(2));
        System.out.println("Returned " + test(0));
    }
}
