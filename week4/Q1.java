public class Q1 {

    static void recurse() {
        recurse();   // no stopping condition
    }

    public static void main(String[] args) {
        // Exception: a problem the program can normally handle
        try {
            int x = Integer.parseInt("abc");
            System.out.println(x);
        } catch (NumberFormatException e) {
            System.out.println("Exception caught: " + e.getMessage());
        }

        // Error: a serious JVM problem, we usually should not catch it
        // (caught here only to show it)
        try {
            recurse();
        } catch (StackOverflowError e) {
            System.out.println("Error occurred: StackOverflowError");
        }
    }
}
