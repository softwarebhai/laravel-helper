<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel Price Helper Example</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-5">
    <div class="container">
        <h1 class="mb-4">
            Laravel Price Helper Demo
        </h1>

        <div class="card p-3 mb-3">
            <h4>Original Price:</h4>
            <p class="fs-4 text-center">
                {{ formatPriceBDT($productPrice) }}
            </p>
        </div>

        <div class="card p-3">
            <h4>Discount Price:</h4>
            <p class="fs-4 text-center">
                {{ formatPriceBDT($discountPrice) }}
            </p>
        </div>

        <hr>

        <p>
            <strong>Without Decimals: </strong> {{ formatPriceBDT($productPrice, 0) }}
        </p>
    </div>
</body>
</html>