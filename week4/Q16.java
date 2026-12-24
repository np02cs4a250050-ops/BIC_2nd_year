public class Q16 {

    static void process() {
        try {
            int[] a = new int[2];
            a[2] = 1;
        } catch (ArrayIndexOutOfBoundsException e) {
            System.out.println("Caught in process()");
            throw e;   // rethrow
        }
    }

    public static void main(String[] args) {
        try {
            process();
        } catch (ArrayIndexOutOfBoundsException e) {
            System.out.println("Caught again in main(): " + e.getMessage());
        }
    }
}
