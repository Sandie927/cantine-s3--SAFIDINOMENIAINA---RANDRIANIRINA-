<?php
    class Controller{
        public static function delai_controll($datePremierJour, $dateDuJour){
            $d1 = \DateTime::createFromFormat('!Y-m-d', trim((string) $datePremierJour));
            $d2 = \DateTime::createFromFormat('!Y-m-d', trim((string) $dateDuJour));

            $delay = $d2->diff($d1)->days;

            if($delay < 2){
                return " R3 : Le delay que vous demander est trop proche";
            }

            return null;
        }
    }