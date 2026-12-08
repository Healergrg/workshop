<?php
require_once 'database.php';
require_once 'functions.php';

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

include 'header.php';
include 'main.php';
include 'footer.php';
?>



 
 