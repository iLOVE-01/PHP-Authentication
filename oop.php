<?php
class Car
{
    public $brandName;
    private $model;
    public $year;
    public $color;
    public $engineType;
    private $orientation;
    public $mileage;
    protected $chassisNumber;
    public $transmissionType;
    public $fuelType;
    public $price;
    public $sitType;
    public $isElectric;
    public $carryCapacity;
    public $carType;
    public $tyreRadius;
    public $airbagCount;
    public $hasSunroof;
    public $hasNavigationSystem;
    public $hasBluetooth;

    public function move($obj)
    {
        echo 'I can move' . $obj . $this->brandName;
    }
    public function __construct($brandName = null, $model = null, $year = null, $color = null, $engineType = null, $orientation = null, $mileage = null, $chassisNumber = null, $transmissionType = null, $fuelType = null, $price = null, $sitType = null, $isElectric = null, $carryCapacity = null, $carType = null, $tyreRadius = null, $airbagCount = null, $hasSunroof = null, $hasNavigationSystem = null, $hasBluetooth = null)
    {
        $this->brandName = $brandName;
        $this->model = $model;
        $this->year = $year;
        $this->color = $color;
        $this->engineType = $engineType;
        $this->orientation = $orientation;
        $this->mileage = $mileage;
        $this->chassisNumber = $chassisNumber;
        $this->transmissionType = $transmissionType;
        $this->fuelType = $fuelType;
        $this->price = $price;
        $this->sitType = $sitType;
        $this->isElectric = $isElectric;
        $this->carryCapacity = $carryCapacity;
        $this->carType = $carType;
        $this->tyreRadius = $tyreRadius;
        $this->airbagCount = $airbagCount;
        $this->hasSunroof = $hasSunroof;
        $this->hasNavigationSystem = $hasNavigationSystem;
        $this->hasBluetooth = $hasBluetooth;

        echo 'Brand Name ' . $this->brandName . '<br>';
        echo 'Model: ' . $this->model . '<br>';
        echo 'Year: ' . $this->year . '<br>';
        echo 'Color: ' . $this->color . '<br>';
        echo 'Engine Type: ' . $this->engineType . '<br>';
        echo 'Orientation: ' . $this->orientation . '<br>';
        echo 'Mileage: ' . $this->mileage . '<br>';
        echo 'Chassis Number: ' . $this->chassisNumber . '<br>';
        echo 'Transmission Type: ' . $this->transmissionType . '<br>';
        echo 'Fuel Type: ' . $this->fuelType . '<br>';
        echo 'Price: ' . $this->price . '<br>';
        echo 'Sit Type: ' . $this->sitType . '<br>';
        echo 'Is Electric: ' . ($this->isElectric ? 'Yes' : 'No') . '<br>';
        echo 'Carry Capacity: ' . $this->carryCapacity . '<br>';
        echo 'Car Type: ' . $this->carType . '<br>';
        echo 'Tyre Radius: ' . $this->tyreRadius . '<br>';
        echo 'Airbag Count: ' . $this->airbagCount . '<br>';
        echo 'Has Sunroof: ' . ($this->hasSunroof ? 'Yes' : 'No') . '<br>';
        echo 'Has Navigation System: ' . ($this->hasNavigationSystem ? 'Yes' : 'No') . '<br>';
        echo 'Has Bluetooth: ' . ($this->hasBluetooth ? 'Yes' : 'No') . '<br>';
    }


}

$myCar = new Car('Toyota', 'Corolla', 2020, 'Red', 'Hybrid', 'Lefty', 15000, '1234567890', 'Automatic', 'Petrol', 20000, 'Leather', true, 500, 'Sedan', 16, 6, true, true, true);

echo '<br>';
echo '----------------------------------------<br>';




class Laptops
{
    public $operatingSystem;
    public $keyboardCharacter;
    public $bandName;
    public $hasFingerprint;
    private $hasFaceUnlock;
    public $batteryType;
    public $isTouchscreen;
    public $amount;
    public $processor;
    public $RAMSize;
    public $storageType;
    public $hasBluetooth;
    public $hasHDMIInterface;


    public function __construct($os, $kC, $bN, $hF, $hUF, $bT, $iT, $a, $p, $RAMS, $sT, $hB, $hHDMI)
    {
        $this->operatingSystem = $os;
        $this->keyboardCharacter = $kC;
        $this->bandName = $bN;
        $this->hasFingerprint = $hF;
        $this->hasFaceUnlock = $hUF;
        $this->batteryType = $bT;
        $this->isTouchscreen = $iT;
        $this->amount = $a;
        $this->processor = $p;
        $this->RAMSize = $RAMS;
        $this->storageType = $sT;
        $this->hasBluetooth = $hB;
        $this->hasHDMIInterface = $hHDMI;


        echo 'Operating System: ' .$this->operatingSystem. '<br>';
        echo 'Keyboard Character: ' .$this->keyboardCharacter. '<br>';
        echo 'Brand Name: ' .$this->bandName. '<br>';
        echo 'Has Fingerprint: ' . ($this->hasFingerprint ? 'Yes' : 'No') . '<br>';
        echo 'Has Face Unlock: ' . ($this->hasFaceUnlock ? 'Yes' : 'No') . '<br>';
        echo 'Battery Type: ' .$this->batteryType. '<br>';
        echo 'Is Touchscreen: ' . ($this->isTouchscreen ? 'Yes' : 'No') . '<br>';
        echo 'Amount: ' .$this->amount. '<br>';
        echo 'Processor: ' .$this->processor. '<br>';
        echo 'RAM Size: ' .$this->RAMSize. '<br>';
        echo 'Storage Type: ' .$this->storageType. '<br>';
        echo 'Has Bluetooth: ' . ($this->hasBluetooth ? 'Yes' : 'No') . '<br>';
        echo 'Has HDMI Interface: ' . ($this->hasHDMIInterface ? 'Yes' : 'No') . '<br>';


    }
}

$myLaptop = new Laptops('windows', 80, 'HP', true, true, 'Lithium battery', true, '$700', 'Microprocessor', '16GB', 'SSD', 'yes' , 'yes' );


?>