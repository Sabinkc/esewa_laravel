<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eSewa Test Integration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Test Products</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('esewa.pay') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="product_name" name="product_name" value="Test Product" required>
                            </div>
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount (NPR)</label>
                                <input type="number" class="form-control" id="amount" name="amount" value="100" min="1" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Pay with eSewa</button>
                        </form>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <p class="text-muted">Test Credentials for eSewa:</p>
                    <p class="text-muted">Username: test</p>
                    <p class="text-muted">Password: test</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>