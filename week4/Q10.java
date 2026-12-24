import java.io.*;

public class Q10 {

    static void readFirstLine(String name) throws IOException {
        BufferedReader br = new BufferedReader(new FileReader(name));
        System.out.println(br.readLine());
        br.close();
    }

    public static void main(String[] args) {
        try {
            readFirstLine("abc.txt");
        } catch (IOException e) {
            System.out.println("Handled in main: " + e.getMessage());
        }
    }
}
