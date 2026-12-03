class Rectangle {
    private double width;
    private double height;

    public Rectangle(double width, double height) {
        this.width = width;
        this.height = height;
    }

    @Override
    public String toString() {
        return "Rectangle[width=" + width + ", height=" + height + "]";
    }
}

public class Q12 {
    public static void main(String[] args) {
        Rectangle r = new Rectangle(5.0, 3.5);
        System.out.println(r);
    }
}
