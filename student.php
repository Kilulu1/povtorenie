<?php

class Student
{
    private string $firstName;
    private string $lastName;
    private array $grades = [];

    public function __construct(string $firstName, string $lastName, array $grades = [])
    {
        $this->firstName = $firstName;
        $this->lastName  = $lastName;
        foreach ($grades as $grade) {
            $this->addGrade($grade);
        }
    }

    public function addGrade(float $grade): void
    {
        if ($grade < 0 || $grade > 100) {
            throw new InvalidArgumentException("Оценка должна быть в диапазоне 0..100");
        }
        $this->grades[] = $grade;
    }

    public function getAverage(): float
    {
        if (empty($this->grades)) {
            return 0.0;
        }
        return array_sum($this->grades) / count($this->grades);
    }

    public function getFirstName(): string { return $this->firstName; }
    public function getLastName(): string  { return $this->lastName; }
    public function getGrades(): array     { return $this->grades; }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }
}