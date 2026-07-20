<?php

$name = $_POST['name'];
$age = $_POST['age'];
$email = $_POST['email'];

// Positive Response
if (!empty($name) && $age >= 18 && filter_var($email, FILTER_VALIDATE_EMAIL))
{
    echo "<h2 style='color:green;'>Form Submitted Successfully!</h2>";
    echo "Welcome <b>$name</b><br>";
    echo "Age: $age<br>";
    echo "Email: $email";
}
else
{
    // Negative Response
    echo "<h2 style='color:red;'>Form Submission Failed!</h2>";

    if(empty($name))
        echo "Name is required.<br>";

    if($age < 18)
        echo "Age must be 18 or above.<br>";

    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        echo "Enter a valid email address.<br>";
}

?>