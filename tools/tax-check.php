<?php
require '../config.php';
require '../functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Check - <?php echo get_setting('org_name_en'); ?></title>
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
    </style>
</head>
<body>
    <?php include '../header.php'; ?>

    <div class="tool-container">
        <h2 class="text-center mb-4"><i class="bi bi-file-earmark-text"></i> Income Tax Checker (FY 2081/82)</h2>
        
        <form id="taxForm" onsubmit="calculateTax(event)">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Annual Income (Rs)</label>
                    <input type="number" class="form-control" id="income" required min="0">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Marital Status</label>
                    <select class="form-select" id="status">
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                    </select>
                </div>
                <div class="col-12 mt-4 text-center">
                    <button type="submit" class="btn btn-primary px-5">Calculate Tax</button>
                    <button type="button" class="btn btn-secondary ms-2" onclick="document.getElementById('result').style.display='none'">Reset</button>
                </div>
            </div>
        </form>

        <div id="result" class="mt-4" style="display: none;">
            <div class="alert alert-info">
                <h4>Calculation Result</h4>
                <table class="table table-bordered mt-3 flex-column">
                    <tr>
                        <th>Taxable Income</th>
                        <td id="resIncome"></td>
                    </tr>
                    <tr>
                        <th>Total Tax Payable</th>
                        <th class="text-danger" id="resTax"></th>
                    </tr>
                    <tr>
                        <th>Net Income</th>
                        <td class="text-success" id="resNet"></td>
                    </tr>
                </table>
                <small class="text-muted">* Based on simplified Nepal Tax Slabs for 2081/82. Does not include insurance/provident fund deductions in this quick check.</small>
            </div>
        </div>
    </div>

    <?php include '../footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function calculateTax(e) {
            e.preventDefault();
            const income = parseFloat(document.getElementById('income').value);
            const status = document.getElementById('status').value;
            let tax = 0;
            
            // Simplified Logic for 2081/82
            // Single: 5L (1%), Next 2L (10%), Next 3L (20%), Next 10L (30%), Above 20L (36%)
            // Married: 6L (1%), Next 2L (10%), Next 3L (20%), Next 9L (30%), Above 20L (36%)
            
            let slabs = [];
            if(status === 'single') {
                slabs = [
                    { limit: 500000, rate: 0.01 },
                    { limit: 200000, rate: 0.10 },
                    { limit: 300000, rate: 0.20 },
                    { limit: 1000000, rate: 0.30 }, // Upto 20L
                    { limit: Infinity, rate: 0.36 }
                ];
            } else {
                slabs = [
                    { limit: 600000, rate: 0.01 },
                    { limit: 200000, rate: 0.10 },
                    { limit: 300000, rate: 0.20 },
                    { limit: 900000, rate: 0.30 }, // Upto 20L
                    { limit: Infinity, rate: 0.36 }
                ];
            }
            
            let remainingIncome = income;
            
            for(let slab of slabs) {
                if(remainingIncome <= 0) break;
                
                let taxableAmount = Math.min(remainingIncome, slab.limit);
                
                // SST Check: If income within basic exemption (slab 1), 1% is SST.
                // Note: SST applies only if employed or certain conditions, but general calc includes it.
                // Assuming standard inclusion.
                
                tax += taxableAmount * slab.rate;
                remainingIncome -= taxableAmount;
            }
            
            document.getElementById('resIncome').innerText = 'Rs. ' + income.toLocaleString();
            document.getElementById('resTax').innerText = 'Rs. ' + tax.toLocaleString();
            document.getElementById('resNet').innerText = 'Rs. ' + (income - tax).toLocaleString();
            document.getElementById('result').style.display = 'block';
        }
    </script>
</body>
</html>
