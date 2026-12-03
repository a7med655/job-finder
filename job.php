<?php
$conn = mysqli_connect("localhost", "root", "", "job-finder");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM jobs WHERE id = $id");

$job = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>Job Finder</h1>

    <div class="block job-details">

        <?php if ($job): ?>

            <h2><?php echo $job['title']; ?></h2>

            <p><strong>Company:</strong> <?php echo $job['company']; ?></p>

            <p><strong>Location:</strong> <?php echo $job['location']; ?></p>

            <p><strong>Required Skill:</strong> <?php echo $job['skill']; ?></p>

            <p><strong>Salary:</strong> <?php echo $job['salary']; ?></p>

            <h3>Job Description</h3>

            <p><?php echo nl2br($job['description']); ?></p>

        <?php else: ?>

            <p>Job not found.</p>

        <?php endif; ?>

        <a class="view-btn" href="index.php">Back to Jobs</a>

    </div>

</body>
</html>