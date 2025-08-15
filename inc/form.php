<?php
$firstname = $_POST['firstname'] ?? '';
$lastname  = $_POST['lastname'] ?? '';
$email     = $_POST['email'] ?? '';


$errors = array(
    'firstNameError' => '',
    'lastNameError' => '',
    'emailError' => '',
);

if (isset($_POST['submit'])) {
    //echo $firstname . " " . $lastname . " " . $email;

    if (empty($firstname)) {
        $errors['firstNameError'] = 'يرجي إدخال الاسم الاول';
    }
    if (empty($lastname)) {
        $errors['lastNameError'] = 'يرجي إدخال الاسم الاخير';
    }
    if (empty($email)) {
        $errors['emailError'] = 'يرجي إدخال الايميل';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['emailError'] = 'يرجي إدخال إيميل صحيح';
    } 


    if (!array_filter($errors)) {
        $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
        $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        try {

            $sql = "SELECT * FROM users WHERE email='$email'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
            } else {
                $sql = "INSERT INTO users(firstname, lastname, email)
                    VALUES ('$firstname', '$lastname', '$email')";
                    mysqli_query($conn, $sql);

                    header('Location: ' . $_SERVER['PHP_SELF']); 
                    exit;  
            }
        } catch (mysqli_sql_exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($firstname)){
        $firstname = '';
    }
    if (empty($lastname)) {
        $lastname  = '';
    }
    if (empty($email)) {
        $email     = '';
    }
    
}

?>