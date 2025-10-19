

<?php
class User extends Dbh {

      protected function getUser($name) {
            $sql = "SELECT * FROM commands WHERE author = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$name]);

            //=======>
            
            $result = $stmt->fetchAll();
            return $result;

      }
      protected function setUser($name, $messages ) {
            $sql = "INSERT  INTO commands (author, messages) VALUES (?, ?)";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$name, $messages]);
      }


}

/*
   MVC, or Model-View-Controller, is a software design pattern that separates an 
   application's logic into three interconnected parts: Model, View, and Controller.
   This separation helps organize application code, improve maintainability, and promote
   reusability. 

*/