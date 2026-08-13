<?php
$units = "";
$bill = 0;
$calculated = false;
$slab1 = 0;
$slab2 = 0;
$slab3 = 0;
$slab4 = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $units = (float)$_POST["units"];

    if ($units < 0) {
        $units = 0;
    }

    if ($units <= 50) {

        $slab1 = $units * 3.50;
        $bill = $slab1;

    } elseif ($units <= 150) {

        $slab1 = 50 * 3.50;
        $slab2 = ($units - 50) * 4.00;
        $bill = $slab1 + $slab2;

    } elseif ($units <= 250) {

        $slab1 = 50 * 3.50;
        $slab2 = 100 * 4.00;
        $slab3 = ($units - 150) * 5.20;

        $bill = $slab1 + $slab2 + $slab3;

    } else {

        $slab1 = 50 * 3.50;
        $slab2 = 100 * 4.00;
        $slab3 = 100 * 5.20;
        $slab4 = ($units - 250) * 6.50;

        $bill = $slab1 + $slab2 + $slab3 + $slab4;
    }

    $calculated = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VoltCalc | Electricity Bill Calculator</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 20%, #243b55 0%, transparent 30%),
                radial-gradient(circle at 90% 80%, #00c6ff 0%, transparent 30%),
                linear-gradient(135deg, #07111f, #102a43, #07111f);

            color: white;
            padding: 30px 15px;
            overflow-x: hidden;
        }

        /* Background circles */

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(0, 229, 255, 0.08);
            filter: blur(5px);
            z-index: -1;
        }

        body::before {
            top: -100px;
            left: -100px;
        }

        body::after {
            bottom: -100px;
            right: -100px;
        }

        .main-container {
            width: 100%;
            max-width: 1050px;
            margin: auto;
        }

        /* Header */

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 70px;
            height: 70px;
            margin: auto;
            border-radius: 22px;
            background: linear-gradient(135deg, #00e5ff, #0072ff);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 38px;
            box-shadow: 0 0 35px rgba(0, 229, 255, 0.35);
            transform: rotate(-5deg);
        }

        .header h1 {
            margin-top: 18px;
            font-size: 38px;
            letter-spacing: 1px;
        }

        .header h1 span {
            color: #00e5ff;
        }

        .header p {
            margin-top: 8px;
            color: #a9bdd0;
            font-size: 15px;
        }

        /* Main Grid */

        .calculator-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 25px;
            padding: 30px;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        }

        /* Calculator */

        .card-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .card-subtitle {
            color: #9fb4c8;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #d9e8f5;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 17px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 22px;
        }

        input {
            width: 100%;
            padding: 17px 20px 17px 55px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 14px;
            outline: none;
            background: rgba(0,0,0,0.25);
            color: white;
            font-size: 18px;
            transition: 0.3s;
        }

        input::placeholder {
            color: #758da3;
        }

        input:focus {
            border-color: #00e5ff;
            box-shadow: 0 0 0 4px rgba(0,229,255,0.1);
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 22px;
        }

        .calculate-btn,
        .reset-btn {
            border: none;
            padding: 15px;
            border-radius: 13px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .calculate-btn {
            flex: 1;
            color: #00131f;
            background: linear-gradient(135deg, #00e5ff, #00a8ff);
            box-shadow: 0 8px 25px rgba(0, 229, 255, 0.2);
        }

        .calculate-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 229, 255, 0.35);
        }

        .reset-btn {
            width: 90px;
            color: white;
            background: rgba(255,255,255,0.1);
        }

        .reset-btn:hover {
            background: rgba(255,255,255,0.18);
        }

        /* Slabs */

        .slab-list {
            margin-top: 20px;
        }

        .slab {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 13px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.07);
            transition: 0.3s;
        }

        .slab:hover {
            background: rgba(0,229,255,0.08);
            transform: translateX(4px);
        }

        .slab-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .slab-icon {
            width: 35px;
            height: 35px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            background: rgba(0,229,255,0.1);
            color: #00e5ff;
        }

        .slab-name {
            font-size: 14px;
        }

        .slab-unit {
            color: #8ea6ba;
            font-size: 12px;
            margin-top: 3px;
        }

        .rate {
            color: #00e5ff;
            font-weight: bold;
        }

        /* Result */

        .result-card {
            margin-top: 25px;
            padding: 25px;
            border-radius: 20px;
            background: linear-gradient(
                135deg,
                rgba(0,229,255,0.15),
                rgba(0,114,255,0.1)
            );
            border: 1px solid rgba(0,229,255,0.25);
        }

        .result-label {
            color: #9fb4c8;
            font-size: 13px;
        }

        .total {
            font-size: 40px;
            font-weight: 800;
            color: #00e5ff;
            margin: 5px 0 20px;
        }

        .unit-result {
            color: #dceaf5;
            font-size: 14px;
        }

        /* Breakdown */

        .breakdown {
            margin-top: 20px;
        }

        .breakdown h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .break-row {
            display: flex;
            justify-content: space-between;
            padding: 9px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            color: #b9cbd9;
            font-size: 13px;
        }

        .break-row:last-child {
            border-bottom: none;
        }

        /* Empty state */

        .empty-state {
            height: 100%;
            min-height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #8098ad;
        }

        .empty-icon {
            font-size: 65px;
            margin-bottom: 15px;
            opacity: 0.7;
        }

        .empty-state h3 {
            color: #c9d8e5;
            margin-bottom: 7px;
        }

        /* Footer */

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #71899e;
            font-size: 12px;
        }

        /* Responsive */

        @media(max-width: 750px) {

            body {
                padding: 20px 12px;
            }

            .calculator-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 29px;
            }

            .glass-card {
                padding: 23px;
            }

            .total {
                font-size: 34px;
            }
        }

    </style>

</head>

<body>

<div class="main-container">

    <!-- Header -->

    <div class="header">

        <div class="logo">
            ⚡
        </div>

        <h1>
            Volt<span>Calc</span>
        </h1>

        <p>
            Smart & simple electricity bill calculator
        </p>

    </div>


    <!-- Main -->

    <div class="calculator-grid">

        <!-- Calculator Card -->

        <div class="glass-card">

            <div class="card-title">
                Calculate Your Bill
            </div>

            <div class="card-subtitle">
                Enter your monthly electricity consumption
            </div>

            <form method="POST">

                <label for="units">
                    Electricity Units Consumed
                </label>

                <div class="input-wrapper">

                    <span class="input-icon">⚡</span>

                    <input
                        type="number"
                        id="units"
                        name="units"
                        placeholder="e.g. 180"
                        min="0"
                        step="1"
                        value="<?php echo htmlspecialchars($units); ?>"
                        required
                    >

                </div>

                <div class="button-group">

                    <button type="submit" class="calculate-btn">
                        ⚡ Calculate Bill
                    </button>

                    <button
                        type="button"
                        class="reset-btn"
                        onclick="window.location.href='index.php'"
                    >
                        Reset
                    </button>

                </div>

            </form>


            <!-- Slab Rates -->

            <div class="slab-list">

                <div class="slab">

                    <div class="slab-left">

                        <div class="slab-icon">1</div>

                        <div>
                            <div class="slab-name">
                                First 50 Units
                            </div>

                            <div class="slab-unit">
                                0 – 50 units
                            </div>
                        </div>

                    </div>

                    <div class="rate">
                        ₹3.50 / unit
                    </div>

                </div>


                <div class="slab">

                    <div class="slab-left">

                        <div class="slab-icon">2</div>

                        <div>
                            <div class="slab-name">
                                Next 100 Units
                            </div>

                            <div class="slab-unit">
                                51 – 150 units
                            </div>
                        </div>

                    </div>

                    <div class="rate">
                        ₹4.00 / unit
                    </div>

                </div>


                <div class="slab">

                    <div class="slab-left">

                        <div class="slab-icon">3</div>

                        <div>
                            <div class="slab-name">
                                Next 100 Units
                            </div>

                            <div class="slab-unit">
                                151 – 250 units
                            </div>
                        </div>

                    </div>

                    <div class="rate">
                        ₹5.20 / unit
                    </div>

                </div>


                <div class="slab">

                    <div class="slab-left">

                        <div class="slab-icon">4</div>

                        <div>
                            <div class="slab-name">
                                Above 250 Units
                            </div>

                            <div class="slab-unit">
                                251+ units
                            </div>
                        </div>

                    </div>

                    <div class="rate">
                        ₹6.50 / unit
                    </div>

                </div>

            </div>

        </div>


        <!-- Result Card -->

        <div class="glass-card">

            <?php if ($calculated): ?>

                <div class="card-title">
                    Your Electricity Bill
                </div>

                <div class="card-subtitle">
                    Estimated monthly energy charges
                </div>


                <div class="result-card">

                    <div class="result-label">
                        TOTAL AMOUNT
                    </div>

                    <div class="total">
                        ₹<?php echo number_format($bill, 2); ?>
                    </div>

                    <div class="unit-result">
                        ⚡ <?php echo number_format($units, 0); ?> units consumed
                    </div>

                </div>


                <div class="breakdown">

                    <h3>
                        Bill Breakdown
                    </h3>


                    <?php if ($slab1 > 0): ?>

                        <div class="break-row">

                            <span>
                                First 50 units
                            </span>

                            <span>
                                ₹<?php echo number_format($slab1, 2); ?>
                            </span>

                        </div>

                    <?php endif; ?>


                    <?php if ($slab2 > 0): ?>

                        <div class="break-row">

                            <span>
                                Next 100 units
                            </span>

                            <span>
                                ₹<?php echo number_format($slab2, 2); ?>
                            </span>

                        </div>

                    <?php endif; ?>


                    <?php if ($slab3 > 0): ?>

                        <div class="break-row">

                            <span>
                                Next 100 units
                            </span>

                            <span>
                                ₹<?php echo number_format($slab3, 2); ?>
                            </span>

                        </div>

                    <?php endif; ?>


                    <?php if ($slab4 > 0): ?>

                        <div class="break-row">

                            <span>
                                Above 250 units
                            </span>

                            <span>
                                ₹<?php echo number_format($slab4, 2); ?>
                            </span>

                        </div>

                    <?php endif; ?>


                    <div class="break-row"
                         style="color:#00e5ff;font-weight:bold;font-size:15px;">

                        <span>
                            Total
                        </span>

                        <span>
                            ₹<?php echo number_format($bill, 2); ?>
                        </span>

                    </div>

                </div>

            <?php else: ?>

                <div class="empty-state">

                    <div class="empty-icon">
                        💡
                    </div>

                    <h3>
                        Ready to Calculate
                    </h3>

                    <p>
                        Enter your electricity units<br>
                        to see your estimated bill.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <div class="footer">
        VoltCalc • Electricity Bill Calculator
        <br>
        Based on the provided unit-wise tariff slabs
    </div>

</div>

</body>
</html>
