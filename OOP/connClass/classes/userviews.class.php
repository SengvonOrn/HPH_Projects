<?php
class userviews extends User{ // extends from usersClass

       public function  showUser($name){

            $results = $this->getUser($name);

            echo "Name Auth: ". $results[0]['author'] . " Name: " . $results[0]['messages'];

       }

}