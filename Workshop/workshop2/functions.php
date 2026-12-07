<?php

function formatDuration($weeks) {
	return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
	return array_values(array_filter(
		$courses,
		fn($course) => $course["level"] === $level
	));
}

function getCourseSummaries($courses) {
	return array_map(
		fn($course) => $course["title"] . " (" . formatDuration($course["weeks"]) . ")",
		$courses
	);
}

function getTotalWeeks($courses) {
	return array_reduce(
		$courses,
		fn($total, $course) => $total + (int) $course["weeks"],
		0
	);
}