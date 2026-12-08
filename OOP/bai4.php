<?php
class BanAccount {
    private float $balance = 0;

    public function __construct(float $amount = 0) {
        if ($amount < 0) {
            throw new InvalidArgumentException("Số dư không thể âm.");
        }
        $this->balance += $amount;
    }
    public function getBalance(): float {
        return $this->balance;
    }

}
$naptien = new BanAccount();
$naptien -> deposit(1000000);
$sodu = $naptien -> getBalance();
echo "Số dư hiện tại: $sodu";
?> 