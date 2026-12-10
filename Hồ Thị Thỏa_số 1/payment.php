<?php
abstract class Payment
{
    abstract public function pay(float $amount): string;
}

class VisaPayment extends Payment
{
    public function pay(float $amount): string
    {
        return 'Bạn thanh toán ' . number_format($amount, 0, '.', '.') . ' bằng VisaPayment.';
    }   

class MomoPayment extends Payment
{
    public function pay(float $amount): string
    {
        return 'Bạn thanh toán ' . number_format($amount, 0, '.', '.') . ' bằng MomoPayment.';
    }
}

class PaypalPayment extends Payment
{
    public function pay(float $amount): string
    {
        return 'Bạn thanh toán ' . number_format($amount, 0, '.', '.') . ' bằng PaypalPayment.';
    }
}
