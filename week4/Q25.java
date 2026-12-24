public class Q25 {

    // throws: only declares that the method may pass on an exception
    static void readValue(int x) throws Exception {
        check(x);
    }

    // throw: actually creates and throws the exception
    static void check(int x) throws Exception {
        if (x == 0) {
            throw new Exception("Value cannot be zero");
        }
        System.out.println("Value is " + x);
    }

    public static void main(String[] args) {
        try {
            readValue(5);
            readValue(0);
        } catch (Exception e) {
            System.out.println(e.getMessage());
        }
    }
}
