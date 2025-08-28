<xaiArtifact artifact_id="261714de-2e09-481e-9681-772ec6fc3559" artifact_version_id="87984420-e87a-442f-bf65-bd6559343095" title="index.php" contentType="text/html">
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickBooks Clone - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            text-align: center;
            padding: 50px 0;
            color: #2c3e50;
        }
        header h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        header p {
            font-size: 1.2em;
            color: #34495e;
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        .feature-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-card h3 {
            color: #2980b9;
            margin-bottom: 10px;
        }
        .cta {
            text-align: center;
            margin: 40px 0;
        }
        .cta button {
            padding: 15px 30px;
            font-size: 1.2em;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .cta button:hover {
            background: #3498db;
        }
        @media (max-width: 768px) {
            header h1 {
                font-size: 2em;
            }
            .feature-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Welcome to QuickBooks Clone</h1>
            <p>Your all-in-one solution for financial management, invoicing, and reporting.</p>
        </header>
        <section class="features">
            <div class="feature-card">
                <h3>Invoice Management</h3>
                <p>Create, send, and track professional invoices with ease.</p>
            </div>
            <div class="feature-card">
                <h3>Expense Tracking</h3>
                <p>Monitor your expenses and categorize transactions effortlessly.</p>
            </div>
            <div class="feature-card">
                <h3>Financial Reports</h3>
                <p>Generate insightful monthly and yearly financial summaries.</p>
            </div>
        </section>
        <div class="cta">
            <button onclick="navigateTo('signup.php')">Get Started</button>
        </div>
    </div>
    <script>
        function navigateTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="0b53b40b-9b7b-48f0-9059-3dd3d3353df5" artifact_version_id="b04e4307-08a4-4d22-9107-ede211a5349d" title="signup.php" contentType="text/html">
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbi1xuhcmq3szy');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        $success = "Registration successful! Redirecting to login...";
        header("refresh:2;url=login.php");
    } else {
        $error = "Error: Username or email already exists.";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - QuickBooks Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .signup-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #34495e;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            transition: background 0.3s;
        }
        button:hover {
            background: #3498db;
        }
        .message {
            text-align: center;
            margin-top: 10px;
            color: #27ae60;
        }
        .error {
            color: #c0392b;
        }
        .link {
            text-align: center;
            margin-top: 15px;
        }
        .link a {
            color: #2980b9;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .signup-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
        <?php if ($success) { echo "<p class='message'>$success</p>"; } ?>
        <?php if ($error) { echo "<p class='message error'>$error</p>"; } ?>
        <form method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Sign Up</button>
        </form>
        <div class="link">
            <p>Already have an account? <a href="#" onclick="navigateTo('login.php')">Login</a></p>
        </div>
    </div>
    <script>
        function navigateTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="c8c013aa-96a0-4716-93d4-de88d6bdf425" artifact_version_id="228695b9-3cc6-4763-8601-d90f13bfa1fe" title="login.php" contentType="text/html">
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbi1xuhcmq3szy');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No user found with that email.";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - QuickBooks Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #34495e;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            transition: background 0.3s;
        }
        button:hover {
            background: #3498db;
        }
        .message {
            text-align: center;
            margin-top: 10px;
            color: #c0392b;
        }
        .link {
            text-align: center;
            margin-top: 15px;
        }
        .link a {
            color: #2980b9;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .login-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if ($error) { echo "<p class='message'>$error</p>"; } ?>
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <div class="link">
            <p>Don't have an account? <a href="#" onclick="navigateTo('signup.php')">Sign Up</a></p>
        </div>
    </div>
    <script>
        function navigateTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="081d436e-2116-4c8e-bb60-68f40d4251b5" artifact_version_id="c97df557-0711-4f94-b1ae-e636f68eda9e" title="dashboard.php" contentType="text/html">
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbi1xuhcmq3szy');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Fetch financial summary
$income = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE user_id = $user_id AND type = 'income'")->fetch_assoc()['total'] ?? 0;
$expense = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE user_id = $user_id AND type = 'expense'")->fetch_assoc()['total'] ?? 0;
$balance = $income - $expense;

// Fetch recent transactions
$transactions = $conn->query("SELECT * FROM transactions WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - QuickBooks Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f5f7fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .card h3 {
            color: #34495e;
            margin-bottom: 10px;
        }
        .card p {
            font-size: 1.5em;
            color: #2980b9;
        }
        .transactions {
            margin-top: 40px;
        }
        .transactions h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #2980b9;
            color: white;
        }
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            .navbar a {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="#" onclick="navigateTo('dashboard.php')">Dashboard</a>
            <a href="#" onclick="navigateTo('invoices.php')">Invoices</a>
            <a href="#" onclick="navigateTo('transactions.php')">Transactions</a>
            <a href="#" onclick="navigateTo('reports.php')">Reports</a>
        </div>
        <a href="#" onclick="navigateTo('logout.php')">Logout</a>
    </div>
    <div class="container">
        <h2>Financial Dashboard</h2>
        <div class="summary">
            <div class="card">
                <h3>Total Income</h3>
                <p>$<?php echo number_format($income, 2); ?></p>
            </div>
            <div class="card">
                <h3>Total Expenses</h3>
                <p>$<?php echo number_format($expense, 2); ?></p>
            </div>
            <div class="card">
                <h3>Balance</h3>
                <p>$<?php echo number_format($balance, 2); ?></p>
            </div>
        </div>
        <div class="transactions">
            <h2>Recent Transactions</h2>
            <table>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Description</th>
                </tr>
                <?php while ($row = $transactions->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['transaction_date']; ?></td>
                        <td><?php echo ucfirst($row['type']); ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td>$<?php echo number_format($row['amount'], 2); ?></td>
                        <td><?php echo $row['description']; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    <script>
        function navigateTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="f92e26bf-3fe7-4095-aeb3-bce769bd9510" artifact_version_id="759e053f-56f7-47f3-bbaa-5710d91e9e1c" title="invoices.php" contentType="text/html">
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbi1xuhcmq3szy');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_name = $_POST['client_name'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO invoices (user_id, client_name, amount, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isds", $user_id, $client_name, $amount, $status);

    if ($stmt->execute()) {
        $success = "Invoice created successfully!";
    } else {
        $error = "Error creating invoice.";
    }
    $stmt->close();
}

$invoices = $conn->query("SELECT * FROM invoices WHERE user_id = $user_id ORDER BY created_at DESC");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices - QuickBooks Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f5f7fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #34495e;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }
        button {
            padding: 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
        }
        button:hover {
            background: #3498db;
        }
        .message {
            text-align: center;
            margin-bottom: 10px;
        }
        .message.success {
            color: #27ae60;
        }
        .message.error {
            color: #c0392b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #2980b9;
            color: white;
        }
        .action-btn {
            padding: 8px;
            margin: 0 5px;
            cursor: pointer;
        }
        .action-btn.pdf {
            background: #27ae60;
        }
        .action-btn.email {
            background: #f39c12;
        }
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            .navbar a {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="#" onclick="navigateTo('dashboard.php')">Dashboard</a>
            <a href="#" onclick="navigateTo('invoices.php')">Invoices</a>
            <a href="#" onclick="navigateTo('transactions.php')">Transactions</a>
            <a href="#" onclick="navigateTo('reports.php')">Reports</a>
        </div>
        <a href="#" onclick="navigateTo('logout.php')">Logout</a>
    </div>
    <div class="container">
        <h2>Create Invoice</h2>
        <?php if ($success) { echo "<p class='message success'>$success</p>"; } ?>
        <?php if ($error) { echo "<p class='message error'>$error</p>"; } ?>
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="client_name">Client Name</label>
                    <input type="text" id="client_name" name="client_name" required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="number" step="0.01" id="amount" name="amount" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="draft">Draft</option>
                        <option value="sent">Sent</option>
                        <option value="paid">Paid</option>
                        <option value="overdue">Overdue</option>
                    </select>
                </div>
                <button type="submit">Create Invoice</button>
            </form>
        </div>
        <h2>Your Invoices</h2>
        <table>
            <tr>
                <th>Client Name</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $invoices->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['client_name']; ?></td>
                    <td>$<?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo ucfirst($row['status']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <button class="action-btn pdf" onclick="downloadPDF(<?php echo $row['id']; ?>)">Download PDF</button>
                        <button class="action-btn email" onclick="sendEmail(<?php echo $row['id']; ?>)">Send Email</button>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <script>
        function navigateTo(page) {
            window.location.href = page;
        }
        function downloadPDF(invoiceId) {
            // Placeholder for PDF download (requires server-side PDF generation)
            alert('PDF download for invoice ' + invoiceId + ' would be generated here.');
        }
        function sendEmail(invoiceId) {
            // Placeholder for email sending
            alert('Email for invoice ' + invoiceId + ' would be sent here.');
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="065e9b0a-22e9-44a4-b8ac-1a4013b77178" artifact_version_id="00989870-f683-4b13-a9c0-194b0958d270" title="transactions.php" contentType="text/html">
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbi1xuhcmq3szy');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $transaction_date = $_POST['transaction_date'];

    $stmt = $conn->prepare("INSERT INTO transactions (user_id, type, category, amount, description, transaction_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdss", $user_id, $type, $category, $amount, $description, $transaction_date);

    if ($stmt->execute()) {
        $success = "Transaction added successfully!";
    } else {
        $error = "Error adding transaction.";
    }
    $stmt->close();
}

$transactions = $conn->query("SELECT * FROM transactions WHERE user_id = $user_id ORDER BY transaction_date DESC");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - QuickBooks Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f5f7fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #34495e;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }
        button {
            padding: 12px;
            background: #2980b9;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
        }
        button:hover {
            background: #3498db;
        }
        .message {
            text-align: center;
            margin-bottom: 10px;
        }
        .message.success {
            color: #27ae60;
        }
        .message.error {
            color: #c0392b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #2980b9;
            color: white;
        }
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            .navbar a {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="#" onclick="navigateTo('dashboard.php')">Dashboard</a>
            <a href="#" onclick="navigateTo('invoices.php')">Invoices</a>
            <a href="#" onclick="navigateTo('transactions.php')">Transactions</a>
            <a href="#" onclick="navigateTo('reports.php')">Reports</a>
        </div>
        <a href="#" onclick="navigateTo('logout.php')">Logout</a>
    </div>
    <div class="container">
        <h2>Add Transaction</h2>
        <?php if ($success) { echo "<p class='message success'>$success</p>"; } ?>
        <?php if ($error) { echo "<p class='message error'>$error</p>"; } ?>
        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="number" step="0.01" id="amount" name="amount" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" id="description" name="description">
                </div>
                <div class="form-group">
                    <label for="transaction_date">Date</label>
                    <input type="date" id="transaction_date" name="transaction_date" required>
                </div>
                <button type="submit">Add Transaction</button>
            </form>
        </div>
        <h2>Your Transactions</h2>
        <table>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Description</th>
            </tr>
            <?php while ($row = $transactions->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['transaction_date']; ?></td>
                    <td><?php echo ucfirst($row['type']); ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td>$<?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo $row['description']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <script>
        function navigateTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="124caf60-46c3-46d0-8c86-142da9f0ef75" artifact_version_id="b52b8785-d1be-4261-85f4-a8c0c67f1d8b" title="reports.php" contentType="text/html">
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'up0ghncfmfakv', 'vznwqmh2glra', 'dbi1xuhcmq3szy');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Fetch monthly summary
$monthly_data = $conn->query("SELECT DATE_FORMAT(transaction_date, '%Y-%m') as month, 
    SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) as income,
    SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) as expense
    FROM transactions WHERE user_id = $user_id GROUP BY month ORDER BY month DESC LIMIT 12");

$chart_data = [];
while ($row = $monthly_data->fetch_assoc()) {
    $chart_data[] = [
        'month' => $row['month'],
        'income' => $row['income'],
        'expense' => $row['expense']
    ];
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - QuickBooks Clone</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f5f7fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        canvas {
            max-width: 100%;
        }
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                text-align: center;
            }
            .navbar a {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="#" onclick="navigateTo('dashboard.php')">Dashboard</a>
            <a href="#" onclick="navigateTo('invoices.php')">Invoices</a>
            <a href="#" onclick="navigateTo('transactions.php')">Transactions</a>
            <a href="#" onclick="navigateTo('reports.php')">Reports</a>
        </div>
        <a href="#" onclick="navigateTo('logout.php')">Logout</a>
    </div>
    <div class="container">
        <h2>Financial Reports</h2>
        <div class="chart-container">
            <canvas id="financialChart"></canvas>
        </div>
    </div>
    <script>
        function navigateTo(page) {
            window.location.href = page;
        }

        const chartData = <?php echo json_encode($chart_data); ?>;
        const ctx = document.getElementById('financialChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.map(data => data.month),
                datasets: [
                    {
                        label: 'Income',
                        data: chartData.map(data => data.income),
                        backgroundColor: '#27ae60',
                    },
                    {
                        label: 'Expense',
                        data: chartData.map(data => data.expense),
                        backgroundColor: '#c0392b',
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Amount ($)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="7359040c-e9fe-4e7d-b1e4-272eba314ddf" artifact_version_id="1e145556-1011-4193-a98a-8b10bf075d91" title="logout.php" contentType="text/html">
<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
?>
</xaiArtifact>
