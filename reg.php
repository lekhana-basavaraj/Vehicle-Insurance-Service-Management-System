<?php

 $reg_num = $_POST["reg_num"];
 $reg_date = $_POST["reg_date"];
 $make = $_POST["make"];
 $variant = $_POST["variant"];
 $model = $_POST["model"];
 $type = filter_input(INPUT_POST,"type",FILTER_VALIDATE_INT);
 $year = $_POST["year"];
 $insurance_name = $_POST["insurancecompanyname"];
 $insuranceexpirydate = $_POST["date"];
 $financername = $_POST["financername"];
 $claime = filter_input(INPUT_POST,"claime",FILTER_VALIDATE_INT);
 $idv = $_POST["idv"];
 $ncb = $_POST["ncb"];
 $ownername = $_POST["ownername"];
 $phonenumber = $_POST["Telephone"];
 $callback = $_POST["callback"];
 $remarks1 = $_POST["remarks1"];
 $remarks2 = $_POST["remarks2"];

$host = "localhost";
$dbname = "registration_db"; 
$username = "root";
$password = "";

$conn = mysqli_connect(hostname: $host, 
                       username: $username, 
                       password: $password,
                       database: $dbname);

if (mysqli_connect_errno()) {
  die("Connection error: " . mysqli_connect_error());
}

$sql = "INSERT INTO registration (registration_number, registration_date, make, variant, model, type, manufacture_year, insurance_companyname, insurance_expiry_date, financer_name, claime, idv, ncb,owner_name,phone_number,call_back,remarks_1, remarks_2)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,  ?, ?, ?, ?)";

  $stmt = mysqli_stmt_init($conn);

  if ( ! mysqli_stmt_prepare($stmt, $sql)) {
     die(mysqli_error($conn));
  }

  mysqli_stmt_bind_param($stmt, "sssssissssisssssss",
                         $reg_num,
                         $reg_date,
                         $make,
                         $variant,
                         $model,
                         $type,
                         $year,
                         $insurance_name,
                         $insuranceexpirydate,
                         $financername,
                         $claime,
                         $idv,
                         $ncb,
                         $ownername,
                         $phonenumber,
                         $callback,
                         $remarks1,
                         $remarks2);

  mysqli_stmt_execute($stmt);

  echo "Record saved.";