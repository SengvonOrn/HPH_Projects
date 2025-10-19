
<?php
        $result = "";
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $value1 = $_POST['Value1'];
            $value2 = $_POST['Value2'];
            $operation = $_POST['Result'];
          
            if(isset($_POST['plus'])){
                $result = $value1 + $value2;
            

            }
            if(isset($_POST['minus'])){
                $result = $value1 - $value2;
            

            }
            if(isset($_POST['k'])){
                $result = $value1 * $value2;
            

            }
            if(isset($_POST['e'])){
                $result = $value1 / $value2;
            

            }
            if(isset($_POST['d'])){
                $result = $value1 % $value2;
            

            }
            // --------------------------
       
            function convertMonthToKhmer($month) {
                $khmerMonths = [
                    1 => 'មករា',
                    2 => 'កុម្ភៈ',
                    3 => 'មីនា',
                    4 => 'មេសា',
                    5 => 'ឧសភា',
                    6 => 'មិថុនា',
                    7 => 'កក្កដា',
                    8 => 'សីហា',
                    9 => 'កញ្ញា',
                    10 => 'តុលា',
                    11 => 'វិច្ឆិកា',
                    12 => 'ធ្នូ'
                ];
                return $khmerMonths[(int)$month];
            }
        
            
            function convertNumberToKhmer($number) {
                $khmerDigits = ['០', '១', '២', '៣', '៤', '៥', '៦', '៧', '៨', '៩', '១០', '១១', '១២'];
                $khmerNumber = '';
                $digits = str_split($number);
                foreach ($digits as $digit) {
                    $khmerNumber .= $khmerDigits[(int)$digit];
                }
                return $khmerNumber;
            }
            
           
            date_default_timezone_set('Asia/Phnom_Penh');
            $year = date('Y');
            $month = date('m');
            $day = date('d');
        
           
            $khmerYear = convertNumberToKhmer($year);
            $khmerMonth = convertMonthToKhmer($month);
            $khmerDay = convertNumberToKhmer($day);

            $date = "<h2>ថ្ងៃទី $khmerDay ខែ $khmerMonth ឆ្នាំ $khmerYear</h2>";
            echo $date;
      
        }
        //========================>
        function my_funtion(){
            echo "hello world";
        }
        if(isset($_POST['event'])){
           my_funtion();

        }

   

        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <style>
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container > .contain{
            background: dodgerblue;
            padding: 10px 15px;
            border-radius: 5px;
        }
        .form-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .form-container > .btn-container {
            display: flex;
            justify-content: space-evenly;
        }

        .btn{
          font-family: sans-serif;
          padding: 4px 8px;
          background-color: gray;
          outline: none;
          font-weight: 5000;
          border-radius: 5px;
          cursor: pointer;
        }
        .tb{
            width: 100%;
        }
    </style>
</head>
<body>
<section class="container">
    <div class="contain">
        <form action="" method="post" class="form-container">
            <h1 >

            <?php

                    function table($row, $col=3) {
                        echo "<table class='tb' border='2' cellpadding='0' cellspacing='0' align='center'>";
                        for ($i = 0; $i < $row; $i++) {
                            echo "<tr>";
                            for ($j = 0; $j < $col; $j++) {
                                echo "<td>" . ($i + $j)  . "</td>";
                            }
                            echo "</tr>";
                        }
                        echo "</table>";
                    }

                    table(3,1);
            ?>
            </h1>
            <div>
                <label>Value1</label>
                <input type="text" name="Value1" required>
            </div>
            <div>
                <label>Value2</label>
                <input type="text" name="Value2" required>
            </div>
            <div>
                <label>Result</label>
                <input type="text" name="Result" value="<?php echo $result  ?>" readonly>
            </div>
            <div class="btn-container">
                <button type="submit" name="plus"  class="btn">+</button>
                <button type="submit" name="minus"  class="btn">-</button>
                <button type="submit" name="k" class="btn">*</button>
                <button type="submit" name="e" class="btn">/</button>
                <button type="submit" name="d" class="btn">%</button>
                <button type="submit" name="event" class="btn">events</button>
            </div>
        </form>
    </div>
</section>
</body>
</html>
