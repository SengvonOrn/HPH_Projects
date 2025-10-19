<?php
class House {
    private $name;
    private $address;

    public function __construct($name, $address) {
        $this->name = $name;
        $this->address = $address;
    }

    public function getAddress() {
        return $this->address;
    }
}
