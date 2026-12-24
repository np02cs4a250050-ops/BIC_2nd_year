import java.io.*;

public class Q21 {
    public static void main(String[] args) {
        FileWriter fw = null;
        try {
            fw = new FileWriter("output.txt");
            fw.write("Testing finally block");
            System.out.println("Data written");
        } catch (IOException e) {
            System.out.println("Error: " + e.getMessage());
        } finally {
            // close the file whether or not there was an error
            try {
                if (fw != null) {
                    fw.close();
                    System.out.println("File closed");
                }
            } catch (IOException e) {
                System.out.println("Could not close file");
            }
        }
    }
}
