<?php

$conn = mysqli_connect("localhost", "root", "", "job-finder");

$jobs = [];

if ($conn) {

mysqli_set_charset($conn, "utf8mb4");

$result = mysqli_query($conn, "SELECT * FROM jobs");

if ($result) {

while ($row = mysqli_fetch_assoc($result)) {

$jobs[] = $row;

}

}

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<title>Job Finder</title>

<link rel="stylesheet" href="css/style.css?v=<?php echo filemtime(__DIR__ . '/css/style.css'); ?>">

</head>

<body>

<h1>Ahmed Ehab C8 , Marwan Ahmed C4 , Ahmed Khaled C10 </h1>

<h1>Job Finder</h1>



<div class="block">

<div class="filters">

<select id="location">

<option value="">All Locations</option>

<option value="Cairo">Cairo</option>

<option value="Giza">Giza</option>

<option value="Alexandria">Alexandria</option>

<option value="Remote">Remote</option>

</select>



<input type="text" id="skill" placeholder="skill here...">



<button onclick="loadJobs()">Filter</button>

</div>



<div id="jobs"></div>

</div>



<script>

var jobs = <?php echo json_encode($jobs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

</script>

<script src="js/script.js"></script>
 <!-- Calculator Section -->
    <div class="block">
        <h2>Calculator</h2>
        <div class="filters">
            <input id="calc-a" type="number" placeholder="Num 1">
            <select id="calc-op">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
            </select>
            <input id="calc-b" type="number" placeholder="Num 2">
            <button type="button" onclick="runCalc()">=</button>
            <span id="calc-res"></span>
        </div>
    </div>

    <script>
        var jobs = <?php echo json_encode($jobs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

        function runCalc() {
            const a = Number(document.getElementById('calc-a').value);
            const b = Number(document.getElementById('calc-b').value);
            const op = document.getElementById('calc-op').value;

            let result;
            if (op === '+') result = a + b;
            else if (op === '-') result = a - b;
            else if (op === '*') result = a * b;
            else if (op === '/') result = b === 0 ? 'Error' : a / b;

            document.getElementById('calc-res').textContent = result;
        }
    </script>
</body>

</html>