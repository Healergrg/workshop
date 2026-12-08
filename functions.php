<?php 
function formatDuration($weeks){
	return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

//keeps only the course at one  level
function getCoursesByLevel($courses, $level){
	return array_filter($courses,fn ($course) => $course["category"]["Level"]===$level );

}
//build the Title length list
function getCourseSummaries($courses){
	return array_map(fn($course)=>$course["title"] . " (" . $course["category"]["Length"]. ")",$courses);
}
 //adds up all the course length into one number
function getTotalWeeks($courses){
	return array_reduce($courses, fn($total, $course)=> $total + (int)$course["category"]["Length"],0);
}



