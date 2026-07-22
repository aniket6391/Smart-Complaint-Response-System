<?php
include("config.php");

// Fetch lost items
$lost = mysqli_query($conn, "SELECT * FROM lost_items ORDER BY id DESC");

// Fetch complaints
$complaints = mysqli_query($conn, "SELECT * FROM complaints ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Track System</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #141e30, #243b55);
    color: #fff;
}

.container {
    width: 90%;
    margin: 40px auto;
}

h2 {
    margin-top: 40px;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255,255,255,0.05);
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background: rgba(255,255,255,0.1);
}

tr:hover {
    background: rgba(255,255,255,0.1);
}

.status {
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
}

.pending {
    background: orange;
}

.found {
    background: green;
}

</style>

</head>

<body>

<div class="container">

    <!-- LOST ITEMS -->
    <h2>Lost Items Status</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Item</th>
            <th>Contact</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php
        $i = 1;
        while($row = mysqli_fetch_assoc($lost)){
            echo "<tr>";
            echo "<td>".$i++."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['item']."</td>";
            echo "<td>".$row['contact']."</td>";
            echo "<td>".$row['lost_date']."</td>";

            $statusClass = strtolower($row['status']);
            echo "<td><span class='status $statusClass'>".$row['status']."</span></td>";

            echo "</tr>";
        }
        ?>
    </table>

    <!-- COMPLAINTS -->
    <h2>Complaint Status</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Issue</th>
            <th>Contact</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php
        $i = 1;
        while($row = mysqli_fetch_assoc($complaints)){
            echo "<tr>";
            echo "<td>".$i++."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['issue']."</td>";
            echo "<td>".$row['contact']."</td>";
            echo "<td>".$row['complaint_date']."</td>";

            $statusClass = strtolower($row['status']);
            echo "<td><span class='status $statusClass'>".$row['status']."</span></td>";

            echo "</tr>";
        }
        ?>
    </table>

</div>

</body>
</html>