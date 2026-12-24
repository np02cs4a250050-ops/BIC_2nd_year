import java.io.*;

public class Q13 {
    public static void main(String[] args) {
        // create a sample file first
        try (PrintWriter pw = new PrintWriter("sample.txt")) {
            pw.println("Hello");
            pw.println("This is workshop 4");
        } catch (FileNotFoundException e) {
            System.out.println("Could not create file");
            return;
        }

        // reader is closed automatically
        try (BufferedReader br = new BufferedReader(new FileReader("sample.txt"))) {
            String line;
            while ((line = br.readLine()) != null) {
                System.out.println(line);
            }
        } catch (IOException e) {
            System.out.println("Error reading file: " + e.getMessage());
        }
    }
}
