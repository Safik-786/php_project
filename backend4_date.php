<?php  
    // echo $_REQUEST['dob'];
    // Read file name
    // echo $_REQUEST['myfile'] ;           // it will give only file name

    // Recommended
    // $_FILES['myfile'] will give 2d array
    
    print_r($_FILES['myfile']);
    $a= array(2, 4, 'safik', 4, 'fg');
    print_r($a);


        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            echo "Date of Birth: " . $_REQUEST['dob'] . "<br><br>";

            if (isset($_FILES['myfile'])) {
                $file = $_FILES['myfile'];

                // Display file details
                print_r($file);
                echo "File Name: " . $file['name'] . "<br>";
                echo "File Type: " . $file['type'] . "<br>";
                echo "File Size: " . $file['size'] . " bytes<br>";
                echo "Temporary File Location: " . $file['tmp_name'] . "<br>";
                $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                echo $file_extension. '<br>';

                // Move the uploaded file to a destination directory
                $destination = "uploads/" . $file['name'];
                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    echo "File uploaded successfully!";
                } else {
                    echo "File upload failed!";
                }
            } else {
                echo "No file uploaded or there was an error during the file upload.";
            }
        }

?>