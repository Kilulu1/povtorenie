<?php

require_once __DIR__ . '/student.php';
require_once __DIR__ . '/group.php';

function printStudentInfo(Student $student): void
{
    printf(
        "Студент: %-20s | Средний балл: %.2f | Оценки: [%s]\n",
        $student->getFullName(),
        $student->getAverage(),
        implode(', ', $student->getGrades())
    );
}

function printGroupInfo(Group $group): void
{
    printf(
        "Группа: %s | Студентов: %d | Средний балл группы: %.2f\n",
        $group->getGroupName(),
        $group->getStudentCount(),
        $group->getGroupAverage()
    );
}

$ivan   = new Student('Иван',   'Петров',  [4, 5, 3, 5]);
$maria  = new Student('Мария',  'Сидорова', [5, 5, 4, 5]);
$alexey = new Student('Алексей', 'Кузнецов');

$alexey->addGrade(3);
$alexey->addGrade(4);
$alexey->addGrade(4);

$group = new Group('SD-31');
$group->addStudent($ivan);
$group->addStudent($maria);
$group->addStudent($alexey);

echo "=== Студенты ===\n";
foreach ($group->getStudents() as $student) {
    printStudentInfo($student);
}

echo "\n--- Группа ---\n";
printGroupInfo($group);

echo "\n---- Лучший студент ---\n";
$best = $group->getBestStudent();
if ($best !== null) {
    printStudentInfo($best);
}
