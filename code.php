<?php
$connection = mysqli_connect("localhost", "root","","phpform");



if(isset($_POST['upload'])){
    $image_name = $_FILES['file']['name'];
    $tmp_name = $_FILES['file']['tmp_name'];
    $image_size = $_FILES['file']['size'];
    $image_type = pathinfo($image_name, PATHINFO_EXTENSION);
    $destination = "./image/".$image_name;

// echo move_uploaded_file($tmp_name, $destination);

if($image_size <= 5000000){
    if($image_type == 'jpeg' || $image_type == 'jpg' || $image_type == 'png' || $image_type == 'jfif' ){
        if(move_uploaded_file($tmp_name , $destination)){
            $query = mysqli_query($connection ,"INSERT INTO file_uploading (file_name)values('$image_name')" );
            if($query){
                echo "<script>
                alert('image upload successfully')
                location.assign('fetchimage.php')
                </script>";
            }
        

            }
                            else{
                    echo"<script>
                    alert ('image not found')
                    location.assign('file.php')
                    
                    </script>";
                }
        
    }else{
                    echo"<script>
                    alert ('file format not suppported')
                    location.assign('file.php')
                    
                    </script>";
                }


}else{
                    echo"<script>
                    alert ('invaid file size')
                    location.assign('file.php')
                    
                    </script>";
                }



//  echo  "<pre>";
//  echo print_r($_FILES['file']);
// echo "</pre>";
}


?>