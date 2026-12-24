<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get details based on NRIC Number</title>
</head>
<body>

    <?php
    function extractIC($nric) 
   {
        // Validation make sure user enter 12 character of IC number

      if (strlen($nric) != 12) {
        return "Invalid IC Format, Please enter 12 Character Only";
       }

       $year = substr($nric,0,2);
       $month = substr($nric,2,2);
       $day = substr($nric,4,2);

       //check gender
       $lastDigit = substr($nric, -1);
       $gender = ($lastDigit % 2 !=0) ? "Male" : "Female";

       //convert tahun
       $dob_year = ($year > 26) ? "19" . $year : "20" .$year;

       $currentYear = date("Y");
       $age = $currentYear - $dob_year;

       //Place of Birth
       $kod_negeri = substr($nric,6,2);

       if(in_array($kod_negeri, ['14','54','56','57'])){
        $negeri = "Kuala Lumpur";
       }elseif (in_array($kod_negeri,['11','45','46'])){
        $negeri = "Terenganu";
       }elseif (in_array($kod_negeri,['03','28','29'])){
        $negeri = "Kelantan"; 
       }

       return "
       <strong>IC Number : </strong> $nric <br>
       <strong>Date of Birth : </strong> $day - $month - $dob_year <br>
       <strong>Gender : </strong> $gender <br>
       <strong>Age : </strong> $age <br>
       <strong>Place of Birth : </strong> $negeri <br>
       ";


       echo "Year : " .$year . "<br>";
       echo "Month : " .$month . "<br>";
       echo "Day : " .$day . "<br>";
       echo "Gender : " .$gender . "<br>";
       echo "Age : " .$age . "<br>";
       echo "Place of birth : " .$negeri . "<br>";
    }

    echo extractIC("070117140220");

    echo date("d/M/Y");
    ?>
    
</body>
</html>