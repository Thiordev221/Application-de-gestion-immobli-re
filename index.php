<?php

    require_once('db.php');
    session_start();

    include_once('header.php');


    if(!empty($_SESSION)){
        include_once('navbar.php');
        if(isset($_GET['page'])){
            
            $page = $_GET["page"];
    
            switch($page){
               case 'home':
                    include_once("home.php");
                    break;
                case 'proprietaires':
                    include_once("proprietaires/proprietaires_liste.php");
                    break;
                    case 'proprietes':
                    include_once('proprietes/proprietes_liste.php');
                    break;
                case 'locataires':
                    include_once('locataires/locataires_liste.php');
                    break;
                    case 'contrats':
                    include_once('contrats/contrats_liste.php');
                    break;  
                case 'deconnexion':
                    session_unset();  
                    header("location:index.php");
                    break;
                }
            }
    }else{
        include_once("pageconnexion.php");
    }

?>