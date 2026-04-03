<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PakWheels Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">PakWheels Inventory (OOP)</h2>
    <div class="row">

    <?php
    // 1. Defining the Class
    class Car {
        // Properties
        public $make;
        public $model;
        public $price;

        // 2. Constructor: Automatically runs when object is created
        public function __construct($make, $model, $price) {
            $this->make = $make;
            $this->model = $model;
            $this->price = $price;
        }

        // 3. Method: A function inside a class
        public function getDetails() {
            return "This is a **" . $this->make . " " . $this->model . "** priced at Rs. **" . number_format($this->price) . "**";
        }
    }

    // 4. Instantiating Objects (Creating specific cars)
    $car1 = new Car("Honda", "Civic", 8500000);
    $car2 = new Car("Toyota", "Corolla", 7000000);

    // Array to loop through our objects
    $inventory = [$car1, $car2];

    foreach ($inventory as $car) {
        ?>
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title"><?php echo $car->make . " " . $car->model; ?></h5>
                    <p class="card-text">
                        <?php echo $car->getDetails(); ?>
                    </p>
                    <button class="btn btn-primary btn-sm">View Details</button>
                </div>
            </div>
        </div>
        <?php
    }
    ?>

    </div>
</div>

</body>
</html>