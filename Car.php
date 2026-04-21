
<?php
class Car {
  private $id;
  private $name;
  private $distance;

  function __construct($id, $name, $distance) {
    $this->id = $id;
    $this->name = $name;
    $this->distance = $distance;
  }
      public function setDistance($newDistance)
    {
        $this->distance = $newDistance;
    }
    public function getDistance()
    {
        return $this->distance;
    }
  function getDetails() {
    echo "ID: ". $this->id . " Name: " . $this->name . "  distance: " . $this->distance ."\n";
  }
}
$car1 = new car(1,'Volvo',92000);
// $car1->set_details(1,'Volvo',92000); 
// $car = setDistance(100);
$car1->getDetails(); 
$car2 =new car(2,'bmw',300000);
$car2->getDetails(); 
?>

