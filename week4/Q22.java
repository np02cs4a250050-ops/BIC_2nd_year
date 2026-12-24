import java.io.File;
import java.io.FileNotFoundException;
import java.util.Scanner;

public class Q22 {
    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);
        System.out.print("Enter file name: ");
        String name = input.nextLine();

        try (Scanner file = new Scanner(new File(name))) {
            while (file.hasNextLine()) {
                System.out.println(file.nextLine());
            }
        } catch (FileNotFoundException e) {
            System.out.println("File not found: " + name);
        }
        input.close();
    }
}
