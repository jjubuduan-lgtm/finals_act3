<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["reg_name"]);
    $email = htmlspecialchars($_POST["reg_email"]);
    $gender = isset($_POST["reg_gender"]) ? $_POST["reg_gender"] : "";
    $course = htmlspecialchars($_POST["reg_course"]);
    $hobbies = !empty($_POST["reg_hobbies"]) ? implode(", ", $_POST["reg_hobbies"]) : "None";
    $message = htmlspecialchars($_POST["reg_message"]);

    echo "<div style='background:#111; color:#fff; padding:10px; margin-top:20px; border-left:4px solid #f1c40f;'>
            <h3>Registration Successful!</h3>
            Name: $name <br>
            Email: $email <br>
            Gender: $gender <br>
            Course: $course <br>
            Hobbies: $hobbies <br>
            Message: $message
          </div>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lab 20: Student Registration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #000; /* Batman black */
            color: #fff;
            margin: 20px;
        }
        h1 {
            color: #f1c40f; /* Batman yellow */
        }
        form {
            background: #111;
            padding: 20px;
            border-radius: 6px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            background: #000;
            color: #fff;
            border: 1px solid #444;
        }
        input[type="radio"], input[type="checkbox"] {
            width: auto;
        }
        input[type="submit"], input[type="reset"] {
            background: #f1c40f;
            color: #000;
            border: none;
            padding: 8px 15px;
            margin-top: 15px;
            cursor: pointer;
        }
        input[type="submit"]:hover, input[type="reset"]:hover {
            background: #fff;
        }
    </style>
</head>
<body>

<h1>Lab 20: Mini Project – Student Registration Form</h1>
<p><strong>Objective:</strong> Apply all concepts.</p>
<p><strong>Instructions:</strong> Create a complete form with:</p>
<ul>
    <li>Name</li>
    <li>Email</li>
    <li>Gender</li>
    <li>Course</li>
    <li>Hobbies</li>
    <li>Message</li>
</ul>
<p><strong>Requirements:</strong> ✔ Validation ✔ Sanitization ✔ Clean output ✔ Error handling</p>

<form method="post">
    <label>Name</label>
    <input type="text" name="reg_name" required>

    <label>Email</label>
    <input type="email" name="reg_email" required>

    <label>Gender</label>
    <input type="radio" name="reg_gender" value="Male"> Male
    <input type="radio" name="reg_gender" value="Female"> Female
    <input type="radio" name="reg_gender" value="Other"> Other

    <label>Course</label>
    <select name="reg_course" required>
        <option value="">Choose a Course</option>
        <option value="BSIT">BSIT</option>
        <option value="BSOA">BSOA</option>
        <option value="CSS">CSS</option>
    </select>

    <label>Hobbies</label>
    <input type="checkbox" name="reg_hobbies[]" value="Playing Games"> Playing Games
    <input type="checkbox" name="reg_hobbies[]" value="Going Outside"> Going Outside
    <input type="checkbox" name="reg_hobbies[]" value="Mobile Legends"> Mobile Legends

    <label>Message</label>
    <textarea name="reg_message" rows="3" required></textarea>

    <input type="submit" value="Register">
    <input type="reset" value="Reset">
</form>

</body>
</html>
