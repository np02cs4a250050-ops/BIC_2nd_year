public class Q8 {
    public static void main(String[] args) {
        try {
            System.out.println("Outer try");
            int[] a = {10, 20};

            try {
                System.out.println(a[0] / 0);
            } catch (ArithmeticException e) {
                System.out.println("Inner catch: divide by zero");
            }

            System.out.println(a[4]);   // goes to outer catch
        } catch (ArrayIndexOutOfBoundsException e) {
            System.out.println("Outer catch: invalid index");
        }
    }
}
