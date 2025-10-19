<?php

class usercontroller extends User{
      public  function createUser($name, $messages){
        $this->setUser($name, $messages);
      }

}