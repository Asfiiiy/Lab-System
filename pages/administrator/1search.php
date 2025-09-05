<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    
    <title>Bootstrap Input with Search Button</title>
</head>
<body>

<div class="container mt-5">
    <form action="1search_test_report.php" method="post">
        <div class="input-group">
            <input type="text" class="form-control searchValue" id="searchValue" name="searchValue" placeholder="Search with MR# / Mobile Number" aria-label="Search" aria-describedby="searchButton">
            <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="submit" id="searchButton">Search</button>
            </div>
        </div>
    </form>
</div>

<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>

<!-- Popper.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

<!-- Bootstrap JS CDN -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>
