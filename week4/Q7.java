public class Q7 {
    public static void main(String[] args) {
        String[] data = {"20", "0", "hello"};

        for (int i = 0; i <= data.length; i++) {
            try {
                int n = Integer.parseInt(data[i]);
                System.out.println("100 / " + n + " = " + 100 / n);
            } catch (ArithmeticException e) {
                System.out.println("Division by zero");
            } catch (NumberFormatException e) {
                System.out.println("Not a number: " + data[i]);
            } catch (ArrayIndexOutOfBoundsException e) {
                System.out.println("No element at index " + i);
            }
        }
    }
}
