<?php
require '../config.php';
require '../functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMI Calculator - <?php echo get_setting('org_name_en'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/footer.css">
    <style>
        .tool-container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .result-box {
            background: var(--bg-light);
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            display: none;
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="tool-container">
        <h2 class="text-center mb-4"><i class="bi bi-calculator"></i> EMI Calculator</h2>
        
        <form id="emiForm" onsubmit="calculateEMI(event)">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Loan Amount (Rs)</label>
                    <input type="number" class="form-control" id="amount" required min="1000">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Interest Rate (% p.a)</label>
                    <input type="number" class="form-control" id="rate" required step="0.1" min="0.1">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tenure (Months)</label>
                    <input type="number" class="form-control" id="months" required min="1">
                </div>
                <div class="col-12 mt-4 text-center">
                    <button type="submit" class="btn btn-primary px-5">Calculate</button>
                    <button type="button" class="btn btn-secondary ms-2" onclick="resetForm()">Reset</button>
                </div>
            </div>
        </form>

        <div id="result" class="result-box">
            <h4 class="text-center mb-3">Loan Summary</h4>
            <div class="row text-center">
                <div class="col-md-4">
                    <p class="text-muted mb-1">Monthly EMI</p>
                    <h3 class="text-primary" id="emiValue">Rs. 0</h3>
                </div>
                <div class="col-md-4">
                    <p class="text-muted mb-1">Total Interest</p>
                    <h4 class="text-danger" id="interestValue">Rs. 0</h4>
                </div>
                <div class="col-md-4">
                    <p class="text-muted mb-1">Total Payment</p>
                    <h4 class="text-success" id="totalValue">Rs. 0</h4>
                </div>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function calculateEMI(e) {
            e.preventDefault();
            
            const P = parseFloat(document.getElementById('amount').value);
            const r = parseFloat(document.getElementById('rate').value) / 12 / 100;
            const n = parseFloat(document.getElementById('months').value);

            // EMI Formula: P * r * (1 + r)^n / ((1 + r)^n - 1)
            const emi = P * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1);
            const totalPayment = emi * n;
            const totalInterest = totalPayment - P;

            document.getElementById('emiValue').innerText = 'Rs. ' + emi.toFixed(2);
            document.getElementById('interestValue').innerText = 'Rs. ' + totalInterest.toFixed(2);
            document.getElementById('totalValue').innerText = 'Rs. ' + totalPayment.toFixed(2);
            
            document.getElementById('result').style.display = 'block';
        }

        function resetForm() {
            document.getElementById('emiForm').reset();
            document.getElementById('result').style.display = 'none';
        }
    </script>
</body>
</html>
