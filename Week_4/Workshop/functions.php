<?php
// Exercise 12
function formatDuration($weeks)
{
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Exercise 13
function getCoursesByLevel($courses, $level)
{
    return array_filter($courses, fn($course) => $course["category"]["Level"] === $level);
}

// Exercise 14
function getCourseSummaries($courses)
{
    return array_map(fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")", $courses);
}

// Exercise 15
function getTotalWeeks($courses)
{
    return array_reduce($courses, fn($total, $course) => $total + (int)explode(" ", $course["category"]["Length"])[0], 0);
}
