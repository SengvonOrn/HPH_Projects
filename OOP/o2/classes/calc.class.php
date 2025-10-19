<?php
class Calc{
    public $operator;
    public $num1;
    public $num2;

    public function  __construct(string $one, int $two, int $three){
        $this->operator = $one;
        $this->num1 = $two;
        $this->num2 = $three;
    }

   public function  calculator() {
       switch ($this->operator) {
            case 'add':
                return $this->num1 + $this->num2;
            case 'sub':
                return $this->num1 - $this->num2;
            case 'mul':
                return $this->num1 * $this->num2;
            case 'div':
                if($this->num2 == 0){
                    throw new Exception("Cannot divide by zero");
                }
                return $this->num1 / $this->num2;
            default:
                throw new Exception("Invalid operator");
        }
   }
}
