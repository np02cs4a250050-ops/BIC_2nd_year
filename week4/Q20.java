public class Q20 {

    static void loadData() throws Exception {
        try {
            Integer.parseInt("12a");
        } catch (NumberFormatException e) {
            throw new Exception("Could not load data", e);
        }
    }

    public static void main(String[] args) {
        try {
            loadData();
        } catch (Exception e) {
            System.out.println(e.getMessage());
            System.out.println("Cause: " + e.getCause());
        }
    }
}
