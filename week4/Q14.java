public class Q14 {
    public static void main(String[] args) {
        String[] values = {"5", "0", "x"};

        for (String v : values) {
            try {
                System.out.println(50 / Integer.parseInt(v));
            } catch (ArithmeticException | NumberFormatException e) {
                System.out.println("Problem with '" + v + "': " + e.getMessage());
            }
        }
    }
}
