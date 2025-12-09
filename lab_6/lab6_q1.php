<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <title>Lab 6 Q1</title> 
    <style>
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        table, th, td {
            border: 2px solid black;
        }

        th {
            text-align: left;
        }

    </style>
</head> 
<body> 
    <?php  
    $name = "Qurratu'Aini binti Roslan"; 
    $matric = "AI230054";
    $course = "Bip";
    $yearOfStudy = "3";
    $address = "No.5, Jalan Duku 4, Taman Kota Jaya";
    ?> 
    <table> 
        <tr>
            <th>Name</th>
            <td><?php echo "$name"; ?></td>  
        </tr>
        <tr>
            <th>Matric Number</th>
            <td><?php echo "$matric"; ?></td>  
        </tr>      
        <tr>
            <th>Course</th>
            <td><?php echo "$course"; ?></td>  
        </tr>        
        <tr>
            <th>Year of study</th>
            <td><?php echo "$yearOfStudy"; ?></td>  
        </tr>          
        <tr>
            <th>Address</th>
            <td><?php echo "$address"; ?></td>  
        </tr>        
    </table> 
</body> 
</html>