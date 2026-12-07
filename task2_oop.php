<?php
// Student ID: YOUR_STUDENT_ID
// Student Name: Nazeh Kattan
// Lab 10 - Task 2: Person and Professor OOP Diagram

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

// Demo code
$person = new Person("Ali");
echo "Person Name: " . $person->getName() . "\n";
$person->speak();

$professor = new Professor("Dr. Ahmed", 18000.50);
echo "Professor Name: " . $professor->getName() . "\n";
$professor->speak();
$professor->Teach();
?>
