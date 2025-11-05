<?php      
    session_start(); // Start the session
    include('connection.php');  

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['tb1'];  
        $password = $_POST['tb2'];  

        // Prevent SQL Injection
        $username = stripcslashes($username);  
        $password = stripcslashes($password);  
        $username = mysqli_real_escape_string($con, $username);  
        $password = mysqli_real_escape_string($con, $password);  

        $sql = "SELECT * FROM branch WHERE USERNAME = '$username' AND PASS = '$password'";  
        $result = mysqli_query($con, $sql);  
        $count = mysqli_num_rows($result);  

        if ($count == 1) {  
            $_SESSION['username'] = $username; // Store username in session

            // Redirect to index.html after successful login
            header("Location: home.html");
            exit();
        } else {  
            echo "<script>
                    alert('Login failed. Invalid username or password.');
                    window.location.href = 'login.html';
                  </script>";
        }     
    }

    mysqli_close($con);
?>  
