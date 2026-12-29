<?php
// Name: Kelvin Owusu Lawson
// Student ID: 22453052
// Question 1
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];
    private string $name;

    public function __construct(
        public readonly string $studentId,
        string $name
    ) {
        // the ID must be exactly 8 digits
        if (!preg_match('/^[0-9]{8}$/D', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits");
        }
        // use the setter so the name is checked too
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === "") {
            throw new InvalidArgumentException("Name cannot be empty");
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/D', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    // returns null if the course has not been added
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }
        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}
