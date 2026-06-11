<?php
/**
 * Assignment: Course Enrollment System
 * Brings together Abstraction, Inheritance, Encapsulation, and Polymorphism.
 */

// ================== ABSTRACTION ==================
// The Course base class cannot be instantiated directly
abstract class Course {
    protected $courseName;

    public function __construct($name) {
        $this->courseName = $name;
    }

    // Subclasses must define how they calculate their fee
    abstract public function getCourseFee();

    public function getCourseName() {
        return $this->courseName;
    }
}

// ================== INHERITANCE + POLYMORPHISM ==================
// TechnicalCourse extends the abstract Course class
class TechnicalCourse extends Course {
    private $fee; // Encapsulation

    public function __construct($name, $fee) {
        parent::__construct($name); // Call parent constructor
        $this->fee = $fee;
    }

    // Provide implementation for abstract method
    public function getCourseFee() {
        return $this->fee;
    }
}

// ================== DEPENDENCY INJECTION / COMPOSITION ==================
class Student {
    private $name;
    private $course; // Holds a Course object

    // Fixed additional fees (Encapsulated)
    private $registrationFee = 500;
    private $examFee = 800;

    // The Student constructor requires a Course object (Dependency Injection)
    public function __construct($name, Course $course) {
        $this->name = $name;
        $this->course = $course;
    }

    public function calculateTotalFee() {
        return $this->course->getCourseFee() +
               $this->registrationFee +
               $this->examFee;
    }

    public function showDetails() {
        return "
        Student Name: <b>{$this->name}</b><br>
        Course: <b>{$this->course->getCourseName()}</b><br>
        Course Fee: ${$this->course->getCourseFee()}<br>
        Registration Fee: ${$this->registrationFee}<br>
        Exam Fee: ${$this->examFee}<br>
        <b>Total Fee: ${$this->calculateTotalFee()}</b>
        ";
    }
}

// ================== FORM HANDLING ==================
$output = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $courseType = $_POST['course'];

    // Instantiating specific courses based on input
    if ($courseType == "php") {
        $course = new TechnicalCourse("PHP Basics", 2000);
    } elseif ($courseType == "web") {
        $course = new TechnicalCourse("Web Development", 3000);
    } else {
        $course = new TechnicalCourse("Data Science", 4000);
    }

    // Pass the created Course object into the Student object
    $student = new Student($name, $course);
    $output = $student->showDetails();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Fee System</title>
</head>
<body>

<h2>Course Fee Calculation</h2>

<form method="post">
    Student Name:
    <input type="text" name="name" required><br><br>

    Select Course:
    <select name="course">
        <option value="php">PHP Basics</option>
        <option value="web">Web Development</option>
        <option value="data">Data Science</option>
    </select><br><br>

    <button type="submit">Calculate Fee</button>
</form>

<hr>
<?php echo $output; ?>

</body>
</html>
