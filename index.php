<?php
include 'connect.php';

// Handle AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_calculation'])) {
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $operation = $_POST['operation'];
    $result = $_POST['result'];

    $stmt = $conn->prepare("INSERT INTO calculations (n1, n2, operation, result) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ddsd", $n1, $n2, $operation, $result);
    $stmt->execute();
    $stmt->close();

    echo "Calculation saved";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/128/6451/6451492.png">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="calculator">
        <h2 class="text-center mb-4">Kalkulator <span class="calc-title"></span><!--<i class="fas fa-calculator"></i>--></h2>
        <form id="calcForm">
            <div class="mb-3">
                <label for="n1">N1 :</label>
                <input type="number" class="form-control" id="n1" placeholder="Masukkan nilai ke-1" required>
            </div>
            <div class="mb-3">
                <label for="n2">N2 :</label>
                <input type="number" class="form-control" id="n2" placeholder="Masukkan nilai ke-2" required>
            </div>
            <div class="mb-3">
                <label for="operation">Operasi :</label>
                <select class="form-select" id="operation" required>
                    <option value=""> Pilih Operasi</option>
                    <option value="+"> Tambah (+)</option>
                    <option value="-"> Kurang (-)</option>
                    <option value="*"> Kali (x)</option>
                    <option value="/"> Bagi (:)</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="operation">Hasil :</label>
                <div class="result" id="result">Hasil akan tampil disini</div>
            </div>
            <div class="mb-3">
                <button type="button" class="btn btn-outline-success w-100" id="calculate-btn"><i class="fa-solid fa-calculator"></i> Hitung</button>
            
                <button type="button" class="btn btn-outline-secondary w-100" id="clear-btn"><i class="fa-solid fa-broom"></i> Clear</button>
            </div>
        </form>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calculateBtn = document.getElementById('calculate-btn');
            const clearBtn = document.getElementById('clear-btn');
            const n1Input = document.getElementById('n1');
            const n2Input = document.getElementById('n2');
            const operationSelect = document.getElementById('operation');
            const resultDiv = document.getElementById('result');

            function createRipple(event) {
                const button = event.currentTarget;
                const circle = document.createElement('span');
                const diameter = Math.max(button.clientWidth, button.clientHeight);
                const radius = diameter / 2;

                const rect = button.getBoundingClientRect();
                const x = event.clientX - rect.left;
                const y = event.clientY - rect.top;

                circle.style.width = circle.style.height = `${diameter}px`;
                circle.style.left = `${x - radius}px`;
                circle.style.top = `${y - radius}px`;
                circle.classList.add('ripple');

                const ripple = button.getElementsByClassName('ripple')[0];

                if (ripple) {
                    ripple.remove();
                }

                button.appendChild(circle);
            }

            calculateBtn.addEventListener('click', createRipple);
            clearBtn.addEventListener('click', createRipple);

            calculateBtn.addEventListener('click', function() {
                const n1 = parseFloat(n1Input.value);
                const n2 = parseFloat(n2Input.value);
                const operation = operationSelect.value;

                if (isNaN(n1) || isNaN(n2) || !operation) {
                    resultDiv.textContent = 'Masukkan angka yang valid dan pilih jenis operasi!';
                    resultDiv.style.color = '#DC143C';
                    return;
                }

                let result;
                switch (operation) {
                    case '+':
                        result = n1 + n2;
                        break;
                    case '-':
                        result = n1 - n2;
                        break;
                    case '*':
                        result = n1 * n2;
                        break;
                    case '/':
                        if (n2 === 0) {
                            resultDiv.textContent = 'Tidak dapat dibagi dengan nol';
                            resultDiv.style.color = '#DC143C';
                            return;
                        }
                        result = n1 / n2;
                        break;
                }

                resultDiv.textContent = result.toLocaleString();
                resultDiv.style.color = '#1DCD9F';

                // Save to database via AJAX
                const xhr = new XMLHttpRequest();
                xhr.open('POST', '', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        console.log('Calculation saved to database');
                    }
                };
                xhr.send(`save_calculation=1&n1=${encodeURIComponent(n1)}&n2=${encodeURIComponent(n2)}&operation=${encodeURIComponent(operation)}&result=${encodeURIComponent(result)}`);
            });

            clearBtn.addEventListener('click', function() {
                n1Input.value = '';
                n2Input.value = '';
                operationSelect.value = '';
                resultDiv.textContent = 'Hasil akan tampil disini';
                resultDiv.style.color = '#F8F4EC';
            });
        });
    </script>
    <script type="text/javascript" src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script>
        var typed = new Typed('.calc-title', {
            strings: ['Simple', 'Cepat', 'Mudah'],
            typeSpeed: 120,
            backSpeed: 120,
            loop: true
        });
    </script>
</body>
</html>