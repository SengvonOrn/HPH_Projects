<?php

class Dbh {
      private $host = "localhost";
      private $user = "root";
      private $passwrod = "seng#12\$\$von";
      private $dbname = "ajax";

      protected function connect() {
            $dsn = 'mysql:host='. $this->host . ';dbname='. $this->dbname;
            $pdo = new PDO($dsn, $this->user, $this->passwrod);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
      }
}


