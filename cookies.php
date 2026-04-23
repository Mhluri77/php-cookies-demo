<?php
\\ Create cookies with a 1 hour expiration
setcookie("first_name", "John", time() + 3600, "/");
setcookie("last_name", "Smith", time() + 3600, "/");
setcookie("student_number", "123456789", time() + 3600, "/");
setcookie("created_time", date("Y-m-d H:i:s"), time() + 3600, "/");

//Display cookies
if(isset($_COOKIE["first_name"])) { 
echo "Fisrt Name: "  . $_COOKIE["first_name"]  . "<br>";
}
if(isset($_COOKIE["last_name"]))  {
echo "Last Name: "   .  $_COOKIE["last_name"]  .  "<br>";
}
if(isset($_COOKIE["student_number"]))  {
echo "Student Number: "  .  $_COOKIE["student_number"] .  "<br>";
}
if(isset($_COOKIE["created_time"]))  {
echo "Created Time: "  .  $_COOKIE["created_time"]  .  "<br>";
}
?>
