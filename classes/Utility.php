<?php

    class Utility{

        public static function is_email($email){
            $rsp = filter_var($email, FILTER_VALIDATE_EMAIL);

            if($rsp === false){//not a valid email
                return false;
            }
            else{//valid email
                return true;
            }
        }

        public static function clean_text($data){
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

      

    }
















