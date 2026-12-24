public class Q24 {
    public static void main(String[] args) {
        String[] prices = {"100", "250", "abc", "50"};
        int total = 0;

        // one bad value should not stop the whole program
        for (String p : prices) {
            try {
                total += Integer.parseInt(p);
            } catch (NumberFormatException e) {
                System.out.println("Skipping bad value: " + p);
            }
        }

        System.out.println("Total = " + total);
    }
}
