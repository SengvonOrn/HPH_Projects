<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <style>

            body{
                  background: blue;
                  display: flex;
                  flex-direction: row;
                  justify-content: center;
                  align-items: center;
                  height: 100vh;
                  font-family: sans-serif;
            }
            h2{
                  color: white;
                  text-align: center;
            }
            .content{
                  background: gray;
                  padding: 10px 15px;
                  border-radius: 15px;
                  width: 500px;

            }
            .firt{
                  display: flex;
                  justify-content: space-evenly;
                  align-items: center;
                  margin-top: 20px;
            }

            .firt > label{
               
                  color: white;
                  font-size: 20px;
            }
            .firt input{
                  width: 70%;
                  padding: 10px 3px;
                  border: 1px solid white;
                  border-radius: 10px;
                  outline: none;
                  font-size: 18px;


            }
            .firt .rdio{
                  display: flex;
            }
            .rdio_content{
                  display: flex;
                  justify-content: space-between;
                  width: 300px;
                  margin-left: 18px;
                  margin-top: 10px;
                  color: white;
                  font-size: 18px;
            }
            .select_content{
                  display: flex;
                  justify-content: space-between;
                  width: 450px;
                  margin-left: 18px;
                  margin-top: 15px;
                  color: white;
                  font-size: 18px;
            }
            .select_content .w{
                  width: 60px;
            }
            .address{
                  display: flex;
                  justify-content: space-between;
                  margin-top: 15px;
                  width: 95%;
                  margin-left: 18px;
                  margin-top: 15px;
                  color: white;
                  font-size: 18px;
                 

            }
            textarea{
                  width: 350px;
                  border-radius: 10px;
                  height: 120px;
                  padding: 10px 5px;
                  resize: none;
                  overflow: hidden;
            }
            .checkbox{
                  display: flex;
                  flex-direction: column;
            }
            .checkcontent{
                  display: flex;
                  width: 210px;
                  margin-top: 15px;
                  justify-content: space-between;
                  color: white;
                  margin-left: 18px;
                  
            }
            .btn-style{
                  display: flex;
                  justify-content: center;
                  margin-top: 15px;
                  gap: 18px;
            }
            button{
                  border-radius: 5px;
                  font-weight: 500;
                  outline: none;
                  border: 1px solid transparent;
                  cursor: pointer;
            }
      
         
      </style>

</head>
<body>
<section class="main_content">
      <h2>Register Form</h2>
      <div class="content">
       <form action="demoredidter.php" method="post">
            <div class="firt">
             <label>FirstName:</label>
             <input type="text" placeholder="firstname" name="firstName">
            </div>
            <div class="firt">
             <label>lastName:</label>
             <input type="text" placeholder="lastname" name="lastName">
            </div>
            <!-- ------------------- -->
            <div class="rdio_content">
             <label>Sex:</label>
             <div>
                  <input type="radio" name="sex" value="M">Male
                  <input type="radio" name="sex" value="F">Female
             </div>
            </div>
            <!-- ---------------- -->
            <div class="select_content">
             <label>Date Of Birth:</label>
             <div class="center">
                  <label >Day</label>
                  <select name="day">
                  <?php
                         $day = 10;
                         for ($i = 1; $i <= $day; $i++) {
                              echo "<option name='day' value= '$i'> $i </option>"; 
                         }
                        ?>
                        
                  </select>
                  <label >Month</label>
                  <select class="w" name="month">
                        <?php
                         $month = 12;
                         for ($i = 1; $i <= $month; $i++) {
                              echo "<option name='month' value= '$i'> $i </option>"; 
                         }
                        ?>
                  </select>
                  <label >Year</label>
                  <select class="w" name="year">
                     <?php
                        $current_yaer = date("Y");
                        for ($i = $current_yaer; $i > 2010; $i--) {
                              echo "<option name='year' value= '$i'> $i </opendir>";
                        }
                        ?>
                  </select>
             </div>
            </div>
           <!-- ------------------->
            <div class="address">
                  <label>Address</label>
                  <div class="textarea">
                    <textarea name="address"></textarea>
                  </div>
            </div>
            <!-- ------------ -->
            <div class="checkcontent">
            <label>Language</label>   
                  <div class="checkbox"> 
                        <div>
                        <input  name="language[]" type="checkbox" value="khmer">
                        <span>Khmer</span>
                        </div>
                        <div>
                        <input  name="language[]" type="checkbox" value="English">
                        <span>English</span>
                        </div>
                        <div>
                        <input name="language[]" type="checkbox"  value="Japen">
                        <span>Japen</span>
                        </div>
                        <div>
                        <input  name="language[]" type="checkbox" value="Chines">
                        <span>Chines</span>
                        </div>    
                  </div>
            </div>
            <!-- -------------- -->
            <div class="btn-style">
                  <button>select</button>
                  <button name="update" type="submit">Update</button>
                  <button name="save" type="submit"> INSERT </button>
                  <div>
                  <input type="number" name="users">
                  <button name="delet" type="submit">Delet</button>
            </div>
            </div>
       </form>
      </div>
</section>
<section class="table_content">
<div>
 <h1>My Table</h1>
 <?php
  
 ?>
</div>
</section>
</body>
</html>