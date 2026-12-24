// extends Exception, so it is checked
class LowBalanceException extends Exception {
    LowBalanceException(String msg) {
        super(msg);
    }
}

public class Q17 {
    static double balance = 500;

    static void withdraw(double amt) throws LowBalanceException {
        if (amt > balance) {
            throw new LowBalanceException("Not enough balance");
        }
        balance -= amt;
        System.out.println("Balance left: " + balance);
    }

    public static void main(String[] args) {
        // checked: compiler makes us handle it
        try {
            withdraw(200);
            withdraw(1000);
        } catch (LowBalanceException e) {
            System.out.println("Checked: " + e.getMessage());
        }

        // unchecked: no handling required, caught here so the program doesn't crash
        try {
            String s = null;
            s.length();
        } catch (NullPointerException e) {
            System.out.println("Unchecked: NullPointerException");
        }
    }
}
