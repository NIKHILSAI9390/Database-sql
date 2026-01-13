<?php
    $conn = mysqli_connect("sysmysql8.auburn.edu", "nzr0066", "Nikhil@889765", "nzr0066db");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>

<?php
    function fetch_all($mysqli_result) {
        $rows = array();
        if (mysqli_num_rows($mysqli_result) > 0) {
            while ($row = mysqli_fetch_assoc($mysqli_result)) {
                array_push($rows, $row);
            }
        }
        return $rows;
    }

    function get_rows($database_connection, $table_name) {
        $rows = array();
        $sql = "SELECT * FROM {$table_name}";
        $result = mysqli_query($database_connection, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                array_push($rows, $row);
            }
        }
        return $rows;
    }

    function get_tables($database_connection) {
        $tables = array();
        $result = mysqli_query($database_connection, "SHOW TABLES");
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            array_push($rows, $row);
        }
        $tables_in_database_name_array = array_keys($rows[0]);
        $tables_in_database_name = $tables_in_database_name_array[0];
        for ($i = 0; $i < count($rows); $i++) {
            array_push($tables, $rows[$i][$tables_in_database_name]);
        }
        return $tables;
    }

    function get_attributes($database_connection, $table_name) {
        $sql = "SELECT * FROM {$table_name}";
        $result = mysqli_query($database_connection, $sql);
        $row = mysqli_fetch_assoc($result);
        $attributes = array_keys($row);
        return $attributes;
    }

    function print_table($database_connection, $table_name) {
        $attributes = get_attributes($database_connection, $table_name);
        $tuples = get_rows($database_connection, $table_name);
        print("<table>\n");
        print("<tr>\n");
        for ($i = 0; $i < count($attributes); $i++) {
            print("<th>{$attributes[$i]}</th>\n");
        }
        print("</tr>\n");
        for ($j = 0; $j < count($tuples); $j++) {
            print("<tr>\n");
            foreach ($attributes as $attribute) {
                print("<td>{$tuples[$j][$attribute]}</td>\n");
            }
            print("</tr>\n");
        }
        print("</table>\n");
    }

    function print_tables($database_connection) {
        $tables = get_tables($database_connection);
        foreach ($tables as $table) {
            print("<h3>{$table}</h3>");
            print_table($database_connection, $table);
            print("<br><br>");
        }
    }

    function html_table($data) {
        $row = mysqli_fetch_assoc($data);
        $rows = array();
        array_push($rows, $row);
        $attributes = array_keys($row);
        if (mysqli_num_rows($data) > 0) {
            while ($row = mysqli_fetch_assoc($data)) {
                array_push($rows, $row);
            }
        }
        print("<table>\n");
        print("<tr>\n");
        for ($i = 0; $i < count($attributes); $i++) {
            print("<th>{$attributes[$i]}</th>\n");
        }
        print("</tr>\n");
        for ($j = 0; $j < count($rows); $j++) {
            print("<tr>\n");
            foreach ($attributes as $attribute) {
                print("<td>{$rows[$j][$attribute]}</td>\n");
            }
            print("</tr>\n");
        }
        print("</table>\n");
    }

    function print_query_result($database_connection, $mysql_query) {
        $word = "drop";
        if (strpos($mysql_query, $word) !== false) {
            print("Drop is not an accepted operation.");
        } else {
            $result = mysqli_query($database_connection, $mysql_query);
            if ($result) {
                html_table($result);
            } else {
                echo mysqli_error($database_connection);
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Bookstore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&family=Roboto+Mono&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FFF3E0;
            font-family: 'Arial', sans-serif;
            color: #4E342E;
        }
        .nav {
            padding: 40px;
            background-color: #8E44AD;
            color: #ffffff;
            font-family: 'Verdana', sans-serif;
            text-align: center;
        }
        .credit {
            font-size: 16px;
            color: #E67E22;
            font-style: italic;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            border: 1px solid #B0BEC5;
        }
        th, td {
            padding: 15px;
            border: 1px solid #B0BEC5;
            text-align: left;
        }
        th {
            background-color: #26A69A;
            color: #ffffff;
            font-family: 'Arial', sans-serif;
        }
        textarea {
            width: 100%;
            height: 130px;
            padding: 10px;
            font-size: 18px;
            margin: 12px 10px;
            border: 1px solid #BDBDBD;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
            resize: none;
            overflow-y: auto;
            overflow-x: hidden;
        }
        input[type="submit"], input[type="button"] {
            width: auto;
            padding: 10px;
            margin: 12px 5px;
            border: 1px solid #BDBDBD;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: 'Courier New', monospace;
        }
        input[type="submit"] {
            background-color: #388E3C;
            color: #ffffff;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #2E7D32;
        }
        input[type="button"] {
            background-color: #D32F2F;
            color: #ffffff;
            cursor: pointer;
        }
        input[type="button"]:hover {
            background-color: #C62828;
        }
        .query {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px 0px rgba(0,0,0,0.2);
        }
    </style>
    <script>
        function validateQuery() {
            var query = document.getElementById('sql-query').value;
            var bannedWords = ['drop', 'delete', 'update', 'insert'];
            for (var i = 0; i < bannedWords.length; i++) {
                if (query.toLowerCase().includes(bannedWords[i])) {
                    alert('Potentially harmful query detected (' + bannedWords[i] + '). Please remove this operation from your query.');
                    return false;
                }
            }
            return true;
        }
    </script>
</head>
<body>
    <nav class="nav">
        <i class="fas fa-book fa-2x"></i> Online Bookstore
        <div class="credit">Website by Nikhilsai</div>
    </nav>
    <div class="query">
        <h3>Enter SQL Query</h3>
        <form action="" method="post" onsubmit="return validateQuery()">
            <textarea name="query" id="sql-query" placeholder="Enter your SQL query here..."></textarea>
            <input type="submit" name="submit" value="Submit">
            <input type="button" value="Clear" onclick="document.getElementById('sql-query').value=''">
        </form>
        <?php
            if (isset($_POST["submit"])) {
                $sql_query = $_POST["query"];
                $query = stripslashes($sql_query);
                print_query_result($conn, $query);
            }
        ?>
    </div>
</body>
</html>
