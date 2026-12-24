import java.io.FileReader;
import java.io.IOException;

public class Q5 {
    public static void main(String[] args) {
        // checked: will not compile without try-catch
        try {
            FileReader fr = new FileReader("missing.txt");
            fr.close();
        } catch (IOException e) {
            System.out.println("Checked exception: " + e.getMessage());
        }

        // unchecked: compiles fine, fails at runtime
        try {
            int[] nums = {1, 2, 3};
            System.out.println(nums[3]);
        } catch (ArrayIndexOutOfBoundsException e) {
            System.out.println("Unchecked exception: " + e.getMessage());
        }
    }
}
