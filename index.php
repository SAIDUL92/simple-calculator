<?php
include_once('./config/database.php');

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $expression = $_POST['expression'];
}

?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Calculator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, sans-serif;
        }

        body {
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .calculator {
            width: 350px;
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .display {
            width: 100%;
            height: 70px;
            background: #f9fafb;
            border: none;
            border-radius: 10px;
            text-align: right;
            font-size: 2rem;
            padding: 10px;
            margin-bottom: 20px;
            outline: none;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .btn {
            padding: 20px;
            background: #e5e7eb;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background: #d1d5db;
            transform: translateY(-2px);
        }

        .btn.operator {
            background: #3b82f6;
            color: #fff;
        }

        .btn.operator:hover {
            background: #2563eb;
        }

        .btn.equal {
            grid-column: span 2;
            background: #10b981;
            color: #fff;
        }

        .btn.equal:hover {
            background: #059669;
        }

        .btn.clear {
            background: #ef4444;
            color: #fff;
        }

        .btn.clear:hover {
            background: #dc2626;
        }
    </style>
</head>

<body>

    <form method="post" id="calculatorForm">
        <input type="hidden" name="expression" id="expression">
        <div class="calculator">
            <input type="text" id="display" class="display"
                value="<?php echo isset($expression) ? eval ('return ' . $expression . ';') : '' ?>" disabled />
            <div class="buttons">
                <button type="button" class="btn clear" onclick="clearDisplay()">C</button>
                <button type="button" class="btn" onclick="appendValue('/')">÷</button>
                <button type="button" class="btn" onclick="appendValue('*')">×</button>
                <button type="button" class="btn" onclick="appendValue('-')">−</button>

                <button type="button" class="btn" onclick="appendValue('7')">7</button>
                <button type="button" class="btn" onclick="appendValue('8')">8</button>
                <button type="button" class="btn" onclick="appendValue('9')">9</button>
                <button type="button" class="btn" onclick="appendValue('+')">+</button>

                <button type="button" class="btn" onclick="appendValue('4')">4</button>
                <button type="button" class="btn" onclick="appendValue('5')">5</button>
                <button type="button" class="btn" onclick="appendValue('6')">6</button>
                <button type="button" class="btn" onclick="appendValue('.')">.</button>

                <button type="button" class="btn" onclick="appendValue('1')">1</button>
                <button type="button" class="btn" onclick="appendValue('2')">2</button>
                <button type="button" class="btn" onclick="appendValue('3')">3</button>
                <button type="button" class="btn" onclick="deleteLast()">⌫</button>

                <button type="button" class="btn" onclick="appendValue('0')">0</button>
                <button type="submit" class="btn equal" onclick="setExpression()">=</button>
            </div>
        </div>
    </form>
    <script>
        const display = document.getElementById('display');
        const expressionInput = document.getElementById('expression');

        function appendValue(value) {
            display.value += value;
        }

        function clearDisplay() {
            display.value = '';
        }

        function deleteLast() {
            display.value = display.value.slice(0, -1);
        }

        // Before submitting, set hidden input
        function setExpression() {
            if (display.value.trim() === '') {
                alert('Enter a value first');
                return false;
            }
            expressionInput.value = display.value;
        }
    </script>

</body>

</html>