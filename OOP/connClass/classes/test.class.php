<?php

// for simple we can deleted

class Test extends Dbh {


      public function getUsers() {
            $sql = "SELECT * FROM commands";
            $stmt = $this->connect()->query($sql);
            while ($row = $stmt->fetch()) {
                  echo $row['id']. " ". $row['author']. $row['messages'] ."<br>";

            }

      }
      public function getUserStmt(int $id , string $author) {
            $sql = "SELECT * FROM commands WHERE id = ? AND author = ?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$id, $author]);
            $names = $stmt->fetchAll();

            foreach ($names as $name) {
                  echo $name['id']. " ". $name['author']. $name['messages'] ."<br>";
            }
            // return $stmt;

      }

      
      public function addUser($author, $messages) {
            $sql = "INSERT INTO commands (author, messages) VALUES (?,?)";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$author, $messages]);
            return $this->connect()->lastInsertId();
            // return $stmt;

      }



      public function updateUser($id, $author, $messages) {
            $sql = "UPDATE commands SET author=?, messages=? WHERE id=?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$author, $messages, $id]);
            return $stmt->rowCount();
      }






      public function deleteUser($id) {
            $sql = "DELETE FROM commands WHERE id=?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$id]);
      }

      
      public function getUserById($id) {
            $sql = "SELECT * FROM commands WHERE id=?";
            $stmt = $this->connect()->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
      }
}