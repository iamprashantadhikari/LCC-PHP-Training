<?php


class Student {
    public $name;
    public $age;

    function setName($name) {
        $this->name = $name;
    }

    function getName() {
        return $this->name;
    }
}

$student = new Student();
$student->setName("Rahul");
echo $student->getName();
?>