

<?php
// -------->
date_default_timezone_set("Asia/Phnom_Penh");
$myTime = date("Y-m-d H:i:s"); // Formats the date and time
echo $myTime;
// ------->
$myText = "Hello World";
echo $myText .= " I'm sengvon". "<br>";
//--------->

$x = true; 
echo $x ? "True" : "False";


 
?>

<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<body>
      <h1 id="clock"></h1>


<script> 
    setInterval(showTime, 1000);
    function showTime() {
        // Getting current time and date
        let time = new Date();
        let hour = time.getHours();
        let min = time.getMinutes();
        let sec = time.getSeconds();
        am_pm = "AM";
        if (hour >= 12) {
            if (hour > 12) hour -= 12;
            am_pm = "PM";
        } else if (hour == 0) {
            hr = 12;
            am_pm = "AM";
        }

        hour = hour < 10 ? "0" + hour : hour;
        min = min < 10 ? "0" + min : min;
        sec = sec < 10 ? "0" + sec : sec;

        let currentTime =
            hour +
            ":" +
            min +
            ":" +
            sec +
            am_pm;
        document.getElementById(
            "clock"
        ).innerHTML = currentTime;
    }
    showTime();
</script>
</body>
</html>

