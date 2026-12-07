<?php
// Student ID: YOUR_STUDENT_ID
// Student Name: Nazeh Kattan
// Lab 10: PHP and MariaDB (All Tasks Combined)

// ==========================================
// Task 1: Power Function
// ==========================================
function power($base, $exponent) {
    if ($exponent == 0) {
        return 1;
    }
    if ($exponent < 0) {
        return 1 / power($base, -$exponent);
    }
    return $base * power($base, $exponent - 1);
}

echo "=== Task 1: Power Function ===\n";
echo "2^5 = " . power(2, 5) . "\n";
echo "3^4 = " . power(3, 4) . "\n\n";

// ==========================================
// Task 2: Person & Professor Class Diagram
// ==========================================
class Person {
    private string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function speak(): void {
        echo $this->name . " is speaking.\n";
    }

    public function getName(): string {
        return $this->name;
    }
}

class Professor extends Person {
    private float $salary;

    public function __construct(string $name, float $salary) {
        parent::__construct($name);
        $this->salary = $salary;
    }

    public function Teach(): void {
        echo $this->getName() . " is teaching (Salary: " . $this->salary . ").\n";
    }
}

echo "=== Task 2: OOP Demo ===\n";
$person = new Person("Ali");
echo "Person Name: " . $person->getName() . "\n";
$person->speak();

$professor = new Professor("Dr. Ahmed", 18000.50);
echo "Professor Name: " . $professor->getName() . "\n";
$professor->speak();
$professor->Teach();
echo "\n";

// ==========================================
// Task 3: Database Connection & SHOW DATABASES
// ==========================================
echo "=== Task 3: SHOW DATABASES ===\n";
$host = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SHOW DATABASES;");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row["Database"] . "\n";
    }
} else {
    echo "No databases found.\n";
}

$conn->close();
?>
