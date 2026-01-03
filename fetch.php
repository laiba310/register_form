<?php
$connection = new mysqli('localhost', 'root', '', 'registration form'); 

if ($connection->connect_error) {
    die("Connection Failed: " . $connection->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200 min-h-screen flex justify-center p-6">
<div class="bg-white w-full max-w-6xl p-8 rounded shadow mt-10">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-6"> Registered Users </h2>
        <?php
        $sql = "SELECT * FROM register";
        $result = $connection->query($sql);

        if ($result->num_rows > 0) {
            echo "<div class='overflow-x-auto'>
                 <table class='w-full border border-gray-300'>
                <thead class='bg-teal-600 text-white'>
                            <tr>
                                <th class='border px-6 py-3 text-left'>ID</th>
                                <th class='border px-6 py-3 text-left'>Firstname</th>
                                <th class='border px-6 py-3 text-left'>Lastname</th>
                                <th class='border px-6 py-3 text-left'>DOB</th>
                                <th class='border px-6 py-3 text-left'>Email</th>
                                <th class='border px-6 py-3 text-left'>Number</th>
                            </tr>
                        </thead>
                        <tbody>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr class='text-gray-700 border-b hover:bg-gray-100 transition-all duration-200'>
                        <td class='border px-6 py-3'>".$row['id']."</td>
                        <td class='border px-6 py-3'>".$row['Firstname']."</td>
                        <td class='border px-6 py-3'>".$row['Lastname']."</td>
                        <td class='border px-6 py-3'>".$row['DOB']."</td>
                        <td class='border px-6 py-3'>".$row['Email']."</td>
                        <td class='border px-6 py-3'>".$row['Number']."</td>
                      </tr>";
            }
            echo "</tbody></table></div>";
        } else {
            echo "<p class='text-center text-red-600 font-semibold text-lg'>No records found!</p>";
        }

        $connection->close();
        ?>
    </div>

</body>
</html>
