<?php


function controllopsw ($psw){
if (strlen($psw) >=8) {
return true; 
}
return false;
};

function controllonbr ($psw){
for( $i = 0; $i <strlen($psw); $i++) {
if(is_numeric($psw[$i])){
return true; }
}
return false;
}

function controllolett($psw){
for( $i = 0; $i <strlen($psw); $i++) {
if(ctype_upper($psw[$i])){
return true;
}
}
return false;
}

function checkSpecial ($psw){
$specialChars = ['!', '@', "?", '#', '$', '&'];

for($i=0; $i < strlen($psw); $i++) {
if(in_array ($psw[$i], $specialChars) ){
return true;
}
}
return false;
}


function result(){
    do {
        $password = readline("inserisci la psw:   ");
    } while (!controllopsw($password) || !controllonbr($password) || !controllolett($password) || !checkSpecial($password));
   return true;
   
}

result();