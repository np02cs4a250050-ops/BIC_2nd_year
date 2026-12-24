/*
 Exception hierarchy

 Object
   Throwable
     Error
       OutOfMemoryError
       StackOverflowError
     Exception
       IOException              (checked)
         FileNotFoundException  (checked)
       SQLException             (checked)
       RuntimeException         (unchecked)
         ArithmeticException
         NullPointerException
         IllegalArgumentException
           NumberFormatException
         IndexOutOfBoundsException
           ArrayIndexOutOfBoundsException

 Checked = compiler forces us to catch or declare it
 Unchecked = RuntimeException, Error and their subclasses
*/
public class Q3 {

    static void show(Throwable t) {
        System.out.print(t.getClass().getSimpleName());
        Class<?> c = t.getClass().getSuperclass();
        while (c != Object.class) {
            System.out.print(" -> " + c.getSimpleName());
            c = c.getSuperclass();
        }
        System.out.println();
    }

    public static void main(String[] args) {
        show(new ArithmeticException());
        show(new ArrayIndexOutOfBoundsException());
        show(new java.io.FileNotFoundException());
        show(new StackOverflowError());
    }
}
