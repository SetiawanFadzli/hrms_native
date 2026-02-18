<?php 
class Financial_AnnuityLoan {
  private $aP;
  private $tP;
  private $rate;
  private $amount;
  private $monthlyPayment;
  private $periodSpec;
  
  
  public function __construct($annualPeriods, $totalPeriods, $interestRate, $amount) {
    $this->aP = $annualPeriods;
    $this->tP = $totalPeriods;
    $this->rate = $interestRate;
    $this->amount = $amount;
    $this->monthlyPayment = null;
    $this->periodSpecification = null;
  }
  
  public function monthlyPayment() {
    if ($this->monthlyPayment != null) {
      return $this->monthlyPayment;
    }
    $i = 1 / (1 + ($this->rate / $this->aP)); 
    $this->monthlyPayment = ((1 - $i) * $this->amount) / ($i * (1 - pow($i, $this->tP)));
    return $this->monthlyPayment;
  }

  
  public function periodSpecification() {
    if ($this->periodSpec != null) {
      return $this->periodSpec;
    }

    $pmt = $this->monthlyPayment();
    $periodrate = $this->rate / $this->aP;
    $debt = $this->amount;

    $val = array();
    for ($i = 0; $i < $this->tP; $i++) {
      $interest = $debt * $periodrate;
      $payment = $pmt - $interest;
      $debt -= $payment;

      $val[] = array('period' => $i + 1,
                     'interest' => round($interest, 2),
                     'payment' => round($payment, 2),
                     'debt' => round($debt, 2));
    }

    $this->periodSpec = $val;
    return $val;
  }
}