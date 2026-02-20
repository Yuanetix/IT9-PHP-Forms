<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$username = htmlspecialchars($_POST['username'] ?? '');
$job = htmlspecialchars($_POST['job'] ?? '');
$language = htmlspecialchars($_POST['language'] ?? '');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Created</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body text-center">

                    <h3 class="card-title mb-4">
                        Profile Successfully Created!
                    </h3>

                    <p>
                        <strong>Username:</strong>
                        <?php echo $username; ?>
                    </p>

                    <p>
                        <strong>Job Title:</strong>
                        <?php echo $job; ?>
                    </p>

                    <p>
                        <strong>Favorite Programming Language:</strong>
                        <?php echo $language; ?>
                    </p>

                    <a href="index.php"
                       class="btn btn-secondary mt-3">
                        Create Another Profile
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
