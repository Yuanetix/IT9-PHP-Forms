<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Identity Portal</title>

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
                <div class="card-body">

                    <h3 class="card-title text-center mb-4">
                         Registration
                    </h3>

                    <form action="profile.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Job Title</label>
                            <input type="text"
                                   class="form-control"
                                   name="job"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Favorite Programming Language
                            </label>

                            <select class="form-select"
                                    name="language"
                                    required>
                                <option value="" disabled selected>
                                    Select a language
                                </option>
                                <option value="Java">Java</option>
                                <option value="Python">Python</option>
                                <option value="JavaScript">JavaScript</option>
                                <option value="C++">C++</option>
                                <option value="C#">C#</option>
                                <option value="PHP">PHP</option>
                               
                            </select>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Submit Profile
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
