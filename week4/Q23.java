class EmptyNameException extends Exception {
    EmptyNameException() {
        super("Name cannot be empty");
    }
}

class InvalidMarksException extends Exception {
    InvalidMarksException(int m) {
        super("Invalid marks: " + m);
    }
}

public class Q23 {

    static void addStudent(String name, int marks)
            throws EmptyNameException, InvalidMarksException {
        if (name.isEmpty()) {
            throw new EmptyNameException();
        }
        if (marks < 0 || marks > 100) {
            throw new InvalidMarksException(marks);
        }
        System.out.println("Added " + name + " (" + marks + ")");
    }

    public static void main(String[] args) {
        String[] names = {"Ram", "", "Sita"};
        int[] marks = {80, 70, 120};

        for (int i = 0; i < names.length; i++) {
            try {
                addStudent(names[i], marks[i]);
            } catch (EmptyNameException e) {
                System.out.println(e.getMessage());
            } catch (InvalidMarksException e) {
                System.out.println(e.getMessage());
            }
        }
    }
}
