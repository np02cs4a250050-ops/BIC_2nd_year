public class Q15 {

    static void method3() throws Exception {
        throw new Exception("Problem started in method3");
    }

    static void method2() throws Exception {
        method3();
    }

    static void method1() throws Exception {
        method2();
    }

    public static void main(String[] args) {
        try {
            method1();
        } catch (Exception e) {
            System.out.println("Caught in main: " + e.getMessage());
            e.printStackTrace();
        }
    }
}
