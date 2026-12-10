abstract class Payment {
    abstract pay(amount: number): void; // Bắt buộc
}

class VisaPayment extends Payment {
    pay(amount: number) {
        console.log(`Visa paid ${amount}`);
    }
}

class MomoPayment extends Payment {
    pay(amount: number) {
        console.log(`Momo paid ${amount}`);
    }
}

class PaypalPayment extends Payment {
    pay(amount: number) {
        console.log(`Paypal paid ${amount}`);
    }
}