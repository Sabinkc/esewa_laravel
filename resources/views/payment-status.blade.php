<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Payment Status</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-{{ $transactionData['status'] == 'Success' ? 'success' : 'danger' }} text-center">
                            <h4 class="alert-heading">Payment {{ $transactionData['status'] }}</h4>
                        </div>
                        
                        <div class="mt-4">
                            <p><strong>Transaction ID:</strong> {{ $transactionData['transaction_id'] }}</p>
                            <p><strong>Product Name:</strong> {{ $transactionData['product_name'] }}</p>
                            <p><strong>Amount:</strong> NPR {{ number_format($transactionData['amount'], 2) }}</p>
                            <p><strong>Status:</strong> {{ $transactionData['status'] }}</p>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="/" class="btn btn-primary">Make Another Payment</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>