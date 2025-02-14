<?php
	


// Pasta para onde iremos fazer o upload

$uploaddir = '../../uploads/';

$file = $uploaddir.basename($_FILES['file']['name']);

 
if (move_uploaded_file($_FILES['file']['tmp_name'], $file)) {

  echo "success";

} else {

    echo "error";
}

		
	
                        
