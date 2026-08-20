<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width">
        <meta name="robots" content="index, follow">
        <link href="https://fonts.googleapis.com/css2?family=Nanum+Gothic&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Fuzzy+Bubbles:wght@400;700&display=swap" rel="stylesheet">
        <title>Chaiolithvalv | Your request has been accepted!</title>
        <meta property="og:title" content="Chaiolithvalv | Your request has been accepted!" />
        <meta property="og:image" content="brand.svg"/>
        
        <meta property="og:description" content="Chaiolithvalv | Your request has been accepted!">
        <meta name="description" content="Chaiolithvalv | Your request has been accepted!">

        <link rel="stylesheet" href="source/style/bootstrap.css">
        <link rel="stylesheet" href="source/style/bootstrap-icons.css">
        <link rel="stylesheet" href="source/style/jquery.fancybox.css">
        <link rel="stylesheet" href="source/style/slick.css">
        <link rel="stylesheet" href="source/style/slick-theme.css">
        <link rel="stylesheet" href="source/style/animate.css">


        <script src="source/script/jquery-3.7.1.js"></script>
        <script src="source/script/bootstrap.js"></script>
        <script src="source/script/wow.min.js"> </script>
        <script src="source/script/slick.min.js"></script>
        

        <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Ubuntu+Condensed&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">
        <link rel="shortcut icon" href="brand.svg" type="image/x-icon">
        <style>


            body{
                direction: ltr;
                font-family: 'League Spartan', sans-serif !important;
                font-size: 17px;
                margin: 0;
                padding: 0px;
                color: #727272;
            }

            a {
                text-decoration: none;
            }

            h1,
            h2,
            h3,
            h4,
            h5,
            h6,
            p {
                margin-top: 0;
                margin-bottom: 0;
            }

            h1,
            h2,
            h3,
            h4,
            h5,
            h6 {
            color: #081828;
            }

            ul {
                padding-left: 0;
                margin-top: 0;
                margin-bottom: 0;
                list-style: none;
                padding-inline-start: 0;
            }

            img {
                display: block;
            }

            .no-scroll {
            overflow-y: hidden;
            }
            

            .link {
                text-decoration: none;
            }

            .link:hover,
            .link:focus {
                color: inherit;
                cursor: pointer;
            }

           
            section .container {
                padding-left: 12px;
                padding-right: 12px;
                margin-left: auto;
                margin-right: auto;
                max-width: 1200px !important;
            }


            @media screen and (min-width: 576px) and (max-width: 991px) {
                section .container {
                    padding-left: 15px;
                    padding-right: 15px;
                }
            }

            @media screen and (min-width: 992px) {
                section .container {
                    padding-left: 19px;
                    padding-right: 19px;
                }
            }

            .header-fp {
                position: absolute;
                z-index: 10;
                width: 100%;
                background-color: transparent;
                padding: 18px 0;
            }

            @media screen and (min-width: 992px) {
                .header-fp {
                    padding: 0;
                }
            }


            .header-fp.active {
                background-color: #fff;
                position: fixed;
            }

            .nav-inner {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .logo-link {
                color: #ffffff;
                display: flex;
                align-items: center;
                gap: 10px;
                font-size: 30px;
                line-height: 1.1;
            }

            @media screen and (min-width: 576px) {
                .logo-link {
                    font-size: 32px;
                }
            }

            @media screen and (min-width: 992px) {
                .logo-link {
                    font-size: 34px;
                }
            }

            .logo-link:hover {
                color: #ffffff;
            }

            .header-fp.active .logo-link,
            .header-fp.active .logo-link:hover {
                color: #000000;
            }

            .logo-link__img {
                height: 36px;
            }

            @media screen and (min-width: 576px) {
                .logo-link__img {
                    height: 38px;
                }
            }

            @media screen and (min-width: 992px) {
                    .logo-link__img {
                    height: 40px;
                }
            }

            .menu-btn-fp {
                width: 30px;
                height: 30px;
                position: relative;
                z-index:2;
                overflow: hidden;
            }

            @media screen and (min-width: 992px) {
                .menu-btn-fp {
                    display: none;
                }
            }

            .menu-btn-fp span {
                width: 30px;
                height: 2px;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-color: #ffffff;
                transition: all 0.5s;
            }

            .menu-btn-fp span:nth-of-type(2) {
                top: calc(50% - 5px);
            }
            .menu-btn-fp span:nth-of-type(3) {
                top: calc(50% + 5px);
            }

          
            .menu-btn-fp.active span:nth-of-type(1) {
                display: none;
            }

            .menu-btn-fp.active span:nth-of-type(2) {
                top: 50%;
                transform: translate(-50%, 0%) rotate(45deg);  
            }

            .menu-btn-fp.active span:nth-of-type(3) {
                top: 50%;
                transform: translate(-50%, 0%) rotate(-45deg); 
            }
 
            .mob-menu-fp {
                display: none;
                position: absolute;
                top: 62px !important;
                left: 0;
                width: 100%;
                background-color: #fff;
                z-index: 9;
                box-shadow: 0px 15px 20px 0px rgba(0, 0, 0, 0.1);
                padding: 10px 20px;
                max-height: 350px;
                overflow-y: scroll;
                border-top: 1px solid #eee;
                border-radius: 8px;
                transform: translateX(-100%);
	            transition: transform 0.5s; 
            }

            .mob-menu-fp.active {
                display: block;
                transform: translateX(0);
            }

            .mob-menu-fp li {
                list-style-type: none;
            }

            .mob-nav-bar-fp {
                display: flex;
                flex-direction: column;
                padding-left: 0;
                list-style: none;
            }

            .mob-nav-bar-fp__list a {
                padding: 12px 16px !important;
                color: #051441;
                display: block;
            }
            .mob-nav-bar-fp__item {
                position: relative;
            }

            .header-fp.active .menu-btn-fp span {
                background-color: #000000;
            }

            @media screen and (min-width: 992px) {
                .menu-btn-fp {
                    display: none;
                }
            }

            .is-hidden {
                display: none;
            }

        
            @media screen and (max-width: 991px) {
                .nav {
                    display: none;
                }
            }

         
            @media screen and (max-width: 991px) {
                .nav-bar {
                    display: none;
                }
            }

            .nav-bar__list {
                display: flex;
                gap: 38px;
                padding: 35px 0;

            }

            .nav-bar__link {
                color: #ffffff;
                text-align: center;
            }

            .header-fp.active .nav-bar__link {
                color: #000000;
            }

            .nav-bar__link:hover,
            .header-fp.active .nav-bar__link:hover {
                color: #4A47A3;
            } 

            .hero-area {
                position: relative;
                background-image: linear-gradient(to right, rgba(47, 48, 58, 0.4), rgba(47, 48, 58, 0.4)), url("uploads/background-1600x9000.jpg");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-color: #081828;
                z-index: 0;
            }

            .hero-inner {
                padding: 110px 0 80px 0;
                max-width: 500px;
                text-align: center;    
                margin-left: auto;
                margin-right: auto;
            }

            @media screen and (min-width: 576px) {
                .hero-inner {
                    padding: 150px 0 100px 0;
                    max-width: 500px;
                    text-align: center;
                }
            }

            @media screen and (min-width: 992px) {
                .hero-inner {
                    padding: 240px 0 140px 20px;
                    max-width: 500px;
                    text-align: start;
                    margin: 0;
                }
            }

            .welcome-title {
                font-size: 18px;
                line-height: 1.4;
                color: #ffffff;
                line-height: 1.33;
                visibility: hidden;
                animation-delay: 0.2s;
            }

            @media screen and (min-width: 576px) {
                .welcome-title {
                    font-size: 20px;
                }
            }
            @media screen and (min-width: 768px) {
                .welcome-title {
                    font-size: 24px;
                }
            }

            @media screen and (min-width: 992px) {
                .welcome-title {
                    font-size: 28px;
                    font-weight: 700;
                    line-height: 1.6;
                }
            }

            .welcome-btn {
                display: inline-block;
                width: 60%;
                font-size: 14px;
                font-weight: 500;
                padding: 14px 25px;
                background-color: #4A47A3;
                color: #ffffff;
                border: none;
                transition: all 0.4s ease;
                border-radius: 30px;
                position: relative;
                z-index: 1;
                overflow: hidden;
                margin-top: 29px;
                text-align: center;
                visibility: hidden;
                animation-delay: 0.4s;
            }
            
            @media screen and (min-width: 576px) {
                .welcome-btn {
                    font-size: 15px;
                    padding: 14px 30px;
                    margin-top: 38px;
                }
            }



            .welcome-btn:hover,
            .welcome-btn:focus {
                color: #081828;
                background-color: #fff;
            }

       
            .serv {
                background-color: #F4F7FA;
                padding: 120px 0;
            }

            .serv-title-container {
                display: flex;
                padding: 0 0 50px 0;
                gap: 29px;
            }

            .serv-title {
                font-size: 24px;
                margin-right: auto;
                margin-left: auto;
                line-height: 1.33;
                text-transform: capitalize;
                font-weight: 700;
                animation-delay: 0.2s;
            }

            @media screen and (min-width: 576px) {
                .serv-title {
                    font-size: 34px;
                    line-height: 1.24;
                }
            }

            .serv-txt {
                font-size: 15px;
                line-height: 28px;
                margin-right: auto;
                margin-left: auto;
                max-width: 700px;
                text-align: center;
                animation-delay: 0.4s;
                animation-name: fadeInUp;
            }

            @media screen and (min-width: 992px) {
                .serv-txt {
                    font-size: 16px;
                }
            }

            .serv-list {
                display: flex;
                flex-wrap: wrap;
                gap: 30px;
                animation-delay: 0.4s;

            }

            .serv-it {
                flex-basis: calc(100% / 2 - 15px);
                border-radius: 15px;
                background-color: white;
                box-shadow: 0px 0px 20px rgba(81, 94, 125, 0.082);
                padding: 40px 50px;
                text-align: center;
                transition: all 0.4s ease;
                border-top: 3px solid transparent;
                border-bottom: 3px solid transparent;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 35px;
            }

            .serv-it:first-child {
                animation-delay: 0.2s;
            }
            .serv-it:nth-child(2) {
                animation-delay: 0.4s;
            }
            .serv-it:nth-child(3) {
                animation-delay: 0.6s;
            }
            .serv-it:nth-child(4) {
                animation-delay: 0.8s;
            }

            .serv-it:hover {
                transform: scale(1.05);
                border-top-color: #4A47A3;
                border-bottom-color: #4A47A3;
            }

            .serv-ic__wr {
                height: 70px;
                width: 70px;
                line-height: 65px;
                background-color: #4A47A3;
                color: #fff;
                border-radius: 15px;
                font-size: 27px;
                text-align: center;
                display: inline-block;
            }

            .service-item__text {
                font-size: 15px;
            }

           

            .main-fp {
                padding: 80px 0;
            }

            .main {
                background-color: #f8f9f9;
            }

            .main-fp-content {
                display: flex;
                gap: 40px;
                flex-direction: column;
            }

            .main-fp-img-wraper {
                padding: 20px;
                background-image: linear-gradient(to right, rgba(247, 247, 247, 0.4), rgba(247, 247, 247, 0.4)), url('product-images/coffee-5da2f-5.jpg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                max-width: 600px;
                height: auto;
                border-radius: 6px;
                margin-right: auto;
                margin-left: auto;
                animation-delay: 0.2s;
            }

            .main-fp-img {
                width: 100%;
                border-radius: 6px;
            }

            .main-fp-text-wraper {
                display: flex;
                gap: 30px;
                flex-direction: column;
                font-size: 15px;
                padding-left: 15px;
                padding-right: 15px;

            }
            .main-fp-text p {
                margin-top: 0;
                margin-bottom: 1rem;
            }

            @media screen and (min-width: 992px) {
                .main-fp-text-wraper {
                font-size: 15px;
                }
            }

            .main-fp-text-wraper h2 {
                text-align: start;
            }

            .main-fp-text ul {
                padding-left: 30px;
                list-style: circle;
                padding-inline-start: 35px;
            }

            .main-fp-text h5 {
                text-align: center;
                margin-top: 20px;
                margin-bottom: 19px;
                font-weight: 600;
            }

            .main-fp-price {
                font-size: 30px;
                font-weight: 600;
                text-align: left;
                color: #FF6F91;
            }

          
            .gallery {
                padding: 110px 0;
            }

            .gallery-list {
                display: flex;
                flex-wrap: wrap;
                gap: 30px;
                justify-content: center;
            }

            .gallery-item {
                position: relative;
                height: 242px;
                border-radius: 6px;
                overflow: hidden;
            }

            @media screen and (max-width: 575px) {
                .gallery-item {
                    width: 100%;
                    max-width: 450px;
                }
            }

            @media screen and (min-width: 576px) {
                .gallery-item {
                flex-basis: calc(100% / 2 - 30px);
                height: 242px;
            }
            }

            @media screen and (min-width: 992px) {
                .gallery-item {
                flex-basis: calc(100% / 3 - 30px);
                height: 242px;
            }
            }


            .gallery-item div {
                height: 242px;
            }

            .gallery-img {
                width: 100%;
                height: 100%;
                transition: all 0.4s ease;
                object-fit: cover;
            }

            .gallery-item:hover .gallery-img {
                transform: scale(1.15);
            }

      
            .intro-video-area {
                background-color: #081828;
                position: relative;
                z-index: 0;
                padding-bottom: 0;
                padding-top: 130px;
            }

            .intro-video-area::before {
                position: absolute;
                content: "";
                left: 0;
                bottom: 0;
                height: 150px;
                width: 100%;
                background-color: #fff;
                z-index: -1;
            }

            .intro-video-area .inner-content-head {
                padding: 5px;
                border: 1px solid #eeeeee40;
                border-radius: 5px;
                background: #ffffff24;
            }

            @media screen and (min-width: 576px) {
                .intro-video-area .inner-content-head {
                    padding: 30px;
                    border: 1px solid #eeeeee40;
                    border-radius: 30px;
                    background: #ffffff24;
                }
            }

            .intro-video-area .inner-content {
                background-color: #fff;
                padding: 115px 0;
                height: 100%;
                border-radius: 15px;
                box-shadow: 0px 0px 50px rgba(0, 0, 0, 0.09);
                position: relative;
                overflow: hidden;
            }

            @media screen and (min-width: 575px) {
                .intro-video-area .inner-content {
                    padding: 140px 0;
                }
            }


            .intro-video-area .inner-content .shape1 {
                height: 80px;
                width: 80px;
                position: absolute;
                right: -40px;
                bottom: 58px;
            }

            @media screen and (min-width: 576px) {
                .intro-video-area .inner-content .shape1 {
                    height: 120px;
                    width: 120px;
                    right: -60px;
                }
            }


            .intro-video-area .inner-content .shape2 {
                height: 80px;
                width: 80px;
                position: absolute;
                left: -10px;
                top: 30px;
            }

            @media screen and (min-width: 576px) {
                .intro-video-area .inner-content .shape2 {
                    height: 100px;
                    width: 100px;
                }
            }


            .video-title-wraper {
                text-align: center;
                margin: 0 auto 80px auto;
                position: relative;
                z-index: 5;
                animation-delay: 0.2s;
            }

            .video-title-wraper div{
                margin-left: auto;
                margin-right: auto;
                max-width: 525px;
                padding: 0 15px;
            }

            .intro-video-area .intro-video-play {
                position: relative;
                z-index: 9;
                padding-bottom: 80px;
                animation-delay: 0.4s;
            }

            .play-thumb {
                visibility: visible;
                animation-delay: 0.2s;
                animation-name: zoomIn;
            }

            .play-btn {
                position: absolute;
                left: 50%;
                top: 0;
                height: 60px;
                width: 60px;
                text-align: center;
                line-height: 50px;
                background: #4A47A3;
                border-radius: 50%;
                border: none;
                padding-left: 10px;
                padding-top: 10px;
                font-size: 22px;
                color: #fff;
                transform: translateX(-50%);
            }

            @media screen and (min-width: 576px) {
                .play-btn {
                height: 80px;
                width: 80px;
                line-height: 74px;
                line-height: 60px;
                }
            }

            .play-thumb button::before {
                position: absolute;
                content: '';
                left: 0;
                top: 0;
                height: 100%;
                width: 100%;
                border: 1px solid #4A47A3;
                border-radius: 50%;
                animation: pulse-border-2 1.5s linear infinite;
            }

            .play-thumb button::after {
                position: absolute;
                content: '';
                left: 0;
                top: 0;
                height: 100%;
                width: 100%;
                border: 1px solid #fff;
                border-radius: 50%;
                animation: pulse-border 1s linear infinite;
            }

            .play-btn i {
                display: inline-block;
                color: inherit;
                font-size: 34px;
                speak: none;
                text-transform: none;
                line-height: 1;
            }

            .backdrop {
                position: fixed;
                top: 0;
                left: 0;
                z-index: 11;
                width: 100vw;
                height: 100vh;
                background-color: rgba(0, 0, 0, 0.95);
                transition: opacity 250ms cubic-bezier(0.4, 0, 0.2, 1), visibility 250ms cubic-bezier(0.4, 0, 0.2, 1);
            }

            .backdrop.is-hidden {
                opacity: 0;
                pointer-events: none;
            }

            .modal-btn {
                position: absolute;
                top: 8px;
                right: 8px;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 0;
                background-color: transparent;
                border: 1px solid rgba(0, 0, 0, 0.1);
                transition: fill 250ms cubic-bezier(0.4, 0, 0.2, 1);
            }

            .modal-btn:hover svg,
            .modal-btn:focus svg {
                transform: scale(1.1);
                cursor: pointer;
            }

            .modal-btn svg {
                fill:#ffffff;
            }

            .video-wraper {
                width: 90vw;
                height: auto;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }

            @media screen and (min-width: 992px) {
                .video-wraper {
                max-width: 70%;
                }
            }

            .video-wraper video {
                width: 100%;
            }

           
            .team {
                padding: 110px 0;
            }

            .team-title {
                animation-delay: 0.4s;
            }

            .team-title h2 {
                font-size: 24px;
                font-weight: 700;
                line-height: 1.25;
            }

            @media screen and (min-width: 576px) {
                .team-title h2 {
                    line-height: 1.33;
                }
            }

            @media screen and (min-width: 992px) {
                .team-title h2 {
                    font-size: 34px;
                    line-height: 1.24;
                }
            }

            .team-list {
                display: flex;
                margin-top: 18px;
                flex-wrap: wrap;
            }

            @media screen and (min-width: 576px) {
                .team-list {
                    margin-top: 20px;
                    gap: 20px;
                }
            }

            @media screen and (min-width: 992px) {
                .team-list {
                    margin-top: 80px;
                    flex-wrap: nowrap;
                }
            }

            .team-item {
                background-color: transparent;
                width: 100%;
                margin: 10px;
                animation-delay: 0.2s;
                display: flex;
                justify-content: space-between;
            }

            .team-item:first-child {
                animation-delay: 0.1s;
            }
            .team-item:nth-child(2) {
                animation-delay: 0.3s;
            }
            .team-item:nth-child(3) {
                animation-delay: 0.5s;
            }
            .team-item:nth-child(4) {
                animation-delay: 0.7s;
            }


            @media screen and (max-width: 575px) {
                .team-item {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                }
            }
            

            @media screen and (min-width: 576px) {
                .team-item {
                    flex-basis: calc(100% / 2 - 10px);
                    margin: 0;
                }
            }

            @media screen and (min-width: 992px) {
                .team-item {
                    flex-basis: calc(100% / 4 - 10px);
                }
            }


            .member-photo-frame, 
            .members-info,
            .team-title {
                text-align: center;
            }

            .member-photo {
                height: 200px;
                width: 200px;
                border-radius: 50%;
                display: inline-block;
                background-color: #fff;
                padding: 10px;
                border: 1px solid #eee;
            }

            .members-info {
                padding: 30px;
                gap: 10px;
                display: flex;
            }

            .member-name {
                font-size: 16px;
                font-weight: 600;
            }

            .mamber-position {
                color: #727272;
                font-size: 14px;
                display: block;
                margin-top: 10px;
                font-weight: 500;
            }

             

            .comments-fp {
                background-color: #F4F7FA;
                position: relative;
                padding-bottom: 110px;
                padding-top: 110px;
            }

            .comments-fp-header {
                text-align: center;
            }

            .comments-fp-header__title {
                font-size: 24px;
                margin-bottom: 20px;
                line-height: 1.25;
                text-transform: capitalize;
                position: relative;
                font-weight: 700;
                animation-delay: 0.2s;
            }

            @media screen and (min-width: 576px) {
                .comments-fp-header__title {
                    line-height: 1.33;
                }
            }

            @media screen and (min-width: 992px) {
                .comments-fp-header__title {
                    font-size: 34px;
                    line-height: 1.24;
                }
            }

            .comments-fp-header__text {
                font-size: 15px;
                line-height: 1.87;
                animation-delay: 0.4s;
            }

            @media screen and (min-width: 992px) {
                .comments-fp-header__text {
                    font-size: 16px;
                    line-height: 1,75;
                }
            }

            .comments-fp-wraper {
                overflow: hidden;
                padding: 40px 0;
            }

            .comments-fp-list {
                display: flex;
                width: 100%;
                gap: 20px;
            }

            .comments-fp-list .comments-fp-item {
                background-color: #fff;
                padding: 50px 40px;
                transition: all 0.4s ease;
                border-radius: 6px;
                overflow: hidden;
                position: relative;
                margin: 15px 10px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            .comments-fp-item:hover,
            .comments-fp-item:focus {
                box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.103);
            }

            .comments-fp-item:before {
                position: absolute;
                content: "";
                right: -30px;
                top: -30px;
                height: 60px;
                width: 60px;
                background-color: #4A47A3;
                border-radius: 50%;
            }

            .comments-fp-text {
                font-size: 16px;
                line-height: 28px;
                padding-bottom: 40px;
            }

            .comments-fp-author {
                position: relative;
                padding-left: 70px;
                margin-top: auto;
            }

            .comments-fp-avatar {
                height: 50px;
                width: 50px;
                border-radius: 50%;
                position: absolute;
                left: 0;
                top: 50%;
                transform: translateY(-50%);
            }

            .comments-fp-name {
                font-size: 15px;
                font-weight: 600;
            }

            .comments-fp-position {
                color: #727272;
                display: block;
                font-size: 13px;
                font-weight: 500;
                margin-top: 6px;
            }

            .comments-fp-item-dec .bi-quote {
                color: #7E57FF;
                position: absolute;
                opacity: 0.1;
                right: 40px;
                bottom: 50px;
            }

            .comments-fp-item-dec.dec-rtl .bi-quote {
                right: unset;
                left: 120px;
            }

            .comments-fp-item-dec {
                display: inline-block;
            }

            .slick-dots  {
                bottom: -70px;
            }

            .slick-dots li button {
                height: 6px;
                width: 14px;
                background-color: #081828;
                border-radius: 5px;
                display: inline-block;
                border: none;
                margin: 0px auto;
                transition: all 0.4s ease;
                padding: 0;
            }
            
            .slick-dots li button::before {
                display: none;
            }

            .slick-dots li.slick-active button {
                width: 25px;
                background-color: #4A47A3;
            }

            .slick-rtl {
                left: 300%;
            }

            @media screen and (min-width: 576px) {
                .slick-rtl {
                    left: 100%;
                }
            }

            @media screen and (min-width: 992px) {
                .slick-rtl {
                    left: 133%;
                }
            }

            @media screen and (min-width: 1200px) {
                .slick-rtl {
                    left: 33%;
                }
            }



       
            .feedback-fp {
                padding: 80px 0;
                background-image: linear-gradient(to right, #4A47A366, #4A47A366), linear-gradient(to right, #524f4f99, #ffffff99), url("uploads/background-1600x9001.jpg");
            }

            @media screen and (min-width: 576px) {
            .feedback-fp {
                padding: 110px 0;
                }
            }

            
            .form-fp-wrap {
                width: 100%;
            }

            @media screen and (min-width: 576px) {
                .form-fp-wrap {
                width: 60%;
            }
            }


            .form-fp__text {
                color: #ffffff;
                font-size: 24px;
                font-weight: 700;
                margin-bottom: 40px;
                line-height: 1.25;
                text-align: center;
                animation-delay: 0.2s;
            }

            @media screen and (min-width: 992px) {
                .form-fp__text {
                    font-size: 34px;
                    line-height: 1.24;
                    margin-bottom: 50px;
                }
            }

            .form {
                display: flex;
                flex-direction: column;
                gap: 15px;
                padding: 0 15px;
            }

            @media screen and (min-width: 576px) {
                .form {
                    padding: 0;
                }
            }

            .input-control-group-item,
            .textarea-control-group-item {
                padding: 0 18px;
                transition: all 0.4s ease;
                border: 1px solid #eee;
                background-color: #F4F7FA;
                color: #505050;
                font-size: 15px;
                height: 52px;
                border-radius: 30px !important;
                overflow: hidden;
                width: 100%;
                padding-left: 55px;
            }

            .textarea-control-group-item {
                display: block;
                height: 101px;
                padding-top: 15px;
            }

            .input-control-group-item:focus,
            .textarea-control-group-item:focus {
                border-color: #4A47A3;
                box-shadow: 0px 5px 8px rgba(0, 0, 0, 0.233);
                outline: none;
            }

            .form label {
                color: #ffffff;
                font-size: 15px;
            }

            @media screen and (min-width: 576px) {
                .form label {
                    color: #ffffff;
                    font-size: 16px;
                }
            }


            .form div {
                display: flex;
                justify-content: center;
                gap: 15px;
            }

            .form-fp-btn {
                display: inline-block;
                width: 90%;
                font-size: 14px;
                font-weight: 500;
                padding: 14px 25px;
                background-color: #4A47A3;
                color: #ffffff;
                border: none;
                transition: all 0.4s ease;
                border-radius: 30px;
                position: relative;
                z-index: 1;
                overflow: hidden;
                text-align: center;
                border: solid 0.5px #5b5a5a;
            }
           
            @media screen and (min-width: 576px) {
                .form-fp-btn {
                    font-size: 15px;
                    padding: 14px 30px;
                }
            }



            .form-fp-btn:hover,
            .form-fp-btn:focus {
                color: #081828;
                background-color: #fff;
            }

            .form .form-check-label,
            .form-check-label a {
                font-size: 14px;
            }
            
            .form-check-label a {
                color: #ffffff;
                font-weight: 500;
            }

            @media screen and (min-width: 375px) {
                .form-check-label a {
                    font-weight: 700;
                }
            }

            .form-check-input {
                margin-top: 0;
            }

            /* qa */
            .qa {
                padding: 60px 0 30px 0;
                background-color: #ffffff;
            }

            @media screen and (min-width: 576px) {
                .qa {
                    padding: 70px 0 40px 0;
                }
            }

            @media screen and (min-width: 992px) {
                .qa {
                    padding: 110px 0 80px 0;
                }
            }

            .qa__text {
                font-size: 24px;
                font-weight: 700;
                margin-bottom: 18px;
                color: #000000;
                margin-bottom: 55px;
                line-height: 1.25;
                text-align: center;
                visibility: hidden;
                animation-delay: 0.2s;
            }

            @media screen and (min-width: 992px) {
                .qa__text {
                    font-size: 34px;
                    line-height: 1.24;
                    margin-bottom: 20px;
                }
            }

            .qa-wrap {
                display: flex;
                flex-direction: column;
                margin-left: auto;
                margin-right: auto;
            }

            @media screen and (min-width: 576px) {
                .qa-wrap {
                    width: 550px;
                align-items: center;
            }
            }


            @media screen and (min-width: 768px) {
                .qa-wrap {
                    width: 100%;
                    flex-direction: row;
                    align-items: flex-start;
               }
            }

            .qa-wrap-2 {
                padding: 0 12px;
                gap: 15px;
                width: 100%;
            }

            @media screen and (min-width: 768px) {
                .qa-wrap-2 {
                width: 50%;
                }
            }

            .accordion-item {
                margin-bottom: 15px;
            }
            
            .accordion-button.collapsed {
                padding: 21px 10px 21px 10px;
                font-size: 14px;
                box-shadow: none;
                text-decoration: none;
                font-weight: 600;
                display: flex;
                align-items: center;
                transition: .5s;
                color: #222429;
                border: 0;
                background-color: #f4f7fa;
            }

            .accordion-button:not(.collapsed) {
                padding: 21px 10px 21px 10px;
                background-color: #4A47A3;
                color: #f4f7fa;
                font-size: 14px;
            }

            .accordion-body:not(.collapsed) {
                font-size: 16px;
                color: #54595F;
                background-color: #f4f7fa;
            }

            .accordion-button:focus-visible {
                outline: none;
                background-color: #f4f7fa;
                color: #000000;
                border: 0;
            }
         
            .accordion-button::after {
                background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'  fill='currentColor'%3e%3cpath d='M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z'/%3e%3c/svg%3e");
                background-size: cover;
            }

            .accordion-header.rtl .accordion-button::after {
                margin-left: 0;
                margin-right: auto;
            }

            .accordion-button:not(.collapsed)::after {
                background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff' %3e%3cpath d='M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8z'/%3e%3c/svg%3e");
                background-size: cover;
            }

           
            .footer-fp {
                background-color: #081828;
                position: relative;
                padding-bottom: 0;
                padding-top: 60px;
                color: #fff;
            }

            @media screen and (min-width: 576px) {
                .footer-fp {
                    padding-top: 70px;
                }
            }

            @media screen and (min-width: 992px) {
                .footer-fp {
                    padding-top: 110px;
                }
            }


            .ftop {
                display: flex;
                flex-direction: column;
                gap: 40px;
            }

            @media screen and (min-width: 768px) {
                .ftop {
                    flex-direction: row;
                    flex-wrap: wrap;
                    justify-content: center;
                }
            }

            @media screen and (min-width: 992px) {
                .ftop {
                    flex-wrap: nowrap;
                }
            }

            .footer-item {
                width: 100%;
                padding: 0 15px;
            }

            @media screen and (min-width: 576px) {
                .footer-item {
                    flex-basis: calc(100% / 2 - 30px);
                    justify-content: flex-start;
                }
            }

            @media screen and (min-width: 768px) and (max-width: 991px) {
                .footer-item:nth-child(3) {
                    flex-basis: 450px;
                }
            }

            @media screen and (min-width: 992px) {
                .footer-item {
                    max-width: 33%;
                    padding: 0;
                }
            }

            .footer-item .logo-link {
                justify-content: center;
                font-size: 30px;
            }

            @media screen and (min-width: 576px) {
                .footer-item .logo-link {
                    justify-content: flex-start;
                }
            }

            @media screen and (min-width: 576px) {
                .footer-item .logo-link {
                    font-size: 34px;
                }
            }

            .footer-fp__text {
                margin-top: 20px;
                font-size: 15px;
                text-align: center;
            }

            @media screen and (min-width: 576px) {
                .footer-fp__text {
                    text-align: start;
                }
            }

            .footer-fp-title {
                font-size: 17px;
                font-weight: 600;
                display: block;
                margin-bottom: 35px;
                color: #fff;
                text-align: center;
            }

            .footer-fp-contacts__item {
                margin-bottom: 20px;
                display: flex;
                flex-direction: column;
                gap: 6px;
                align-items: center;
            }

            @media screen and (min-width: 576px) {
                .footer-fp-contacts__item {
                    flex-direction: row;
                    gap: 20px;
                }
            }

            .footer-fp-contacts__item div {
                text-align: center;
            }

            @media screen and (min-width: 576px) {
                .footer-fp-contacts__item div {
                    text-align: start;
                }
            }

            .footer-fp-contacts__item h4 {
                color: #fff;
                font-size: 15px;
                font-weight: 500;
            }

            .footer-fp-contacts__item p,
            .footer-fp-contacts__item a {
                font-size: 15px;
                color: inherit;
            }

            .footer-fp-contacts__item i {
                font-size: 21px;
            }

            .signup-fp__text {
                color: #fff;
                font-size: 16px;
                line-height: 1.5;
                text-align: center;
            }

            @media screen and (min-width: 576px) {
                .signup-fp__text {
                text-align: start;
                }
            }

            @media screen and (min-width: 992px) {
                .signup-fp__text {
                margin-top: 52px;
                }
            }

            .signup-fp__form {
                margin-top: 30px;
                position: relative;
            }

            .signup-fp__mail {
                height: 52px;
                width: 100%;
                border-radius: 8px;
                border: none;
                box-shadow: none;
                text-shadow: none;
                padding-left: 18px;
                padding-right: 70px;
                transition: all 0.4s ease;
                background-color: #ffffff1f;
                color: #fff;
            }

            .form-fp-wraper {
                position: absolute;
                right: 0px;
                top: 0;
            }

            .singup-fp__submit {
                height: 52px;
                width: 52px;
                border-radius: 0 6px 6px 0;
                background-color: #ffffff29;
                color: #fff;
                text-align: center;
                line-height: 52px;
                border: none;
                box-shadow: none;
                text-shadow: none;
                font-size: 18px;
                transition: all 0.4s ease;
            }

            .singup-fp__submit:hover,
            .singup-fp__submit:focus {
                background-color: #4A47A3;
            }

            .fbottom {
                border-top: 1px solid rgba(238, 238, 238, 0.288);
                padding-top: 30px;
                padding-bottom: 30px;
                margin-top: 60px;
            }

            .fbottom div {
                text-align: center;
                font-size: 15px;
            }

            .fbottom-pol {
                display: flex;
                flex-direction: column;
                justify-content: center;
                font-size: 15px;
                margin-bottom: 15px;
                gap: 7px;
            }

            @media screen and (min-width: 576px) {
                .fbottom-pol {
                    flex-direction: row;
                    gap: 30px;
                }
            }

            .fbottom-pol a {
                color: #ffffff;
                cursor: pointer;
            }

            .back-to-top {
                display: flex;
                justify-content: center;
                align-items: center;
                position: fixed;
                border: transparent;
                border-radius: 50%;
                background-color: #4A47A3;
                cursor: pointer;
                z-index: 9999;
                font-size: 40px;
                right: 30px;
                bottom: 30px;
                border-radius: 5px;
                height: 40px;
                width: 40px;
                line-height: 25px;
                text-align: center;
                color: #ffffff;
                visibility: hidden;
            }

            .back-to-top:hover i,
            .back-to-top:focus i {
                color: #ffffff;
            }

            .back-to-top.active {
                visibility: visible;
            }

            @keyframes fadeInUp {
                0% {
                    opacity: 0;
                    transform: translateY(20px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes zoomIn {
            0% {
                opacity: 0;
                transform: scale3d(.3, .3, .3);
            }
            50% {
                opacity: 1;
            }
            }

            @keyframes pulse-border-2 {
                0% {
                    transform: scale(1);
                    opacity: 1;
                }
                100% {
                    transform: scale(1.5);
                    opacity: 0;
                }
            }

            @keyframes pulse-border {
                0% {
                    transform: scale(1);
                    opacity: 1;
                }

                100% {
                    transform: scale(1.3);
                    opacity: 0;
                }
            }

            .visually-hidden {
                position: absolute;
                white-space: nowrap;
                width: 1px;
                height: 1px;
                overflow: hidden;
                border: 0;
                padding: 0;
                clip: rect(0 0 0 0);
                clip-path: inset(50%);
                margin: -1px;
            }

            @media (max-width: 1200px){

.pro-text {
 width: 80% !important;
 margin: auto;
}
 
.our-bnft-decpic img {
     width: 680px;
}


}


@media (max-width: 992px) {

 .pro-bg {
     background-size: cover !important;
 }

 .our-bnft-list {
     flex-wrap: wrap !important;
 }

 .our-bnft-item {
     width: 47% !important;
 }

 .our-bnft-title {
     padding: 25px 30px;
     width: fit-content;
     background-color: rgb(0 0 0 / 70%);
     border-radius: 15px;
 }

 .our-bnft-decpic {
     top: -60px;
 }

 .our-bnft-decpic img {
     height: 430px;
 }

 .serv-item {
     width: 45% !important;
     margin: 0 !important;
 }

 .serv-list {
     position: relative;
 }

 .packages {
     justify-content: space-around !important;
     flex-wrap: wrap;
     gap: 25px;
 }

 .tarif-pack {
     width: 45%;
 }

 .footer-head-nav a {
     font-size: 16px;
 }

 .stat-rand-item h4 {
     font-size: 14px;
 }

 .stat-rand-item {
     padding: 15px 10px;
 }

 .stat-rand-list {
     gap: 15px;
     margin-bottom: 120px;
 }

 .ques-form {
     align-items: center;
 }

 .footer-liner-block {
     flex-direction: column !important;
 }

.home-article-price {
 display: flex;
 width: fit-content;
}


.form-md-content {
 width: 80%;
}



}


@media (max-width: 767px) {

.hdr-logo-name {
 font-size: 16px;
}

.hdr-block {
 flex-direction: column !important;
}

.hdr-nav-link {
 font-size: 14px;
}

.hdr-main-title {
 font-size: 22px;
 margin-bottom: 20px;
}

.our-bnft-decpic img {
 height: 360px;
 width: 490px;
}

.our-bnft-decpic img {
 font-size: 20px;
}

.our-bnft-item {
 padding: 10px;
}

.home-article-img {
 float: none;
 width: 100%;
 margin-right: 0 ;
 margin-left: 0 ;
}

.packages {
 flex-direction: column;
}

.tarif-pack {
 width: 100%;
}

.ques-form {
 flex-direction: column;
}

.footer-conts-list {
 flex-direction: column;
}

.ques-block {
 width: 100%;
}

.stat-rand-block {
 width: 100%;
}

.footer-conts-item {
 width: 100%;
}

.form-half {
 width: 100%;
}

.footer-head-nav a {
 font-size: 14px;
}




}


@media(max-width: 576px){

 .hdr-nav-list {
     display: flex;
     flex-wrap: wrap;
     justify-content: center;
 }

 .our-bnft-decpic {
 top: -30px;
} 

.our-bnft-decpic img {
 height: 270px;
 width: 290px;
} 

.our-bnft-list {
 flex-direction: column;
}

.our-bnft-item {
 width: 100% !important;
}

.serv-img {
 display: none;
}

.serv-title-block {
 width: 100%;
}

.serv-list {
 flex-direction: column;
}

.serv-item {
 width: 100% !important;
}

.footer-head-nav {
 flex-direction: column;
 align-items: center;
}

}
.content-block {
        word-break: break-all;
        padding: 120px 0;
    }
    .content-block li {
      list-style: disc;
      margin: 0 19px;
      padding:  10px 0;
    }
    .content-block p {
      padding:  10px 0;
    }
      
        </style>
       
        
    </head>

    <body>

        
     
        <header class="header-fp address-columnhy">
            <div class="container">
                
                <div class="nav-inner flex-row-reverse">
                    <a class="logo-link link" href="./">
                        <img class="logo-link__img" src="brand.svg" width="45px" alt="">Chaiolithvalv
                    </a>
                    <div class="menu-btn-fp">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                   
                    <div class="mob-menu-fp" id="mobile-menu" data-menu>
                        <nav class="mob-nav-bar-fp">
                            <ul class="mob-nav-bar-fp__list list">
                                <li class="mob-nav-bar-fp__item">
                                    <a class="mob-nav-bar-fp__link link" href="./">Home</a>
                                </li>
                                <li class="mob-nav-bar-fp__item">
                                    <a class="mob-nav-bar-fp__link link" href="./#services">Our Services</a>
                                </li>
                                
                                <li class="mob-nav-bar-fp__item">
                                    <a class="mob-nav-bar-fp__link link" href="./#team">Our People</a>
                                </li>
                                
                                
                                <li class="mob-nav-bar-fp__item">
                                    <a class="mob-nav-bar-fp__link link" href="./#comments">Comments</a>
                                </li>
                                
                                
                                <li class="mob-nav-bar-fp__item">
                                    <a class="mob-nav-bar-fp__link link" href="./#contacts">Contacts</a>
                                </li>
                                
                            </ul>
                        </nav>
            
                    </div>

                   
                    <nav class="nav-bar">
                        <ul class="nav-bar__list list">
                            <li class="nav-bar__item">
                                <a class="nav-bar__link link" href="./">Home</a>
                            </li>
                            <li class="nav-bar__item">
                                <a class="nav-bar__link link" href="./#services">Our Services</a>
                            </li>
                            
                            <li class="nav-bar__item">
                                <a class="nav-bar__link link" href="./#team">Our People</a>
                            </li>
                            
                            
                            <li class="nav-bar__item">
                                <a class="nav-bar__link link" href="./#comments">Comments</a>
                            </li>
                            
                            
                            <li class="nav-bar__item">
                                <a class="nav-bar__link link" href="./#contacts">Contacts</a>
                            </li>
                            
                        </ul>
                    </nav>
                </div>
            </div>
        </header>

       <section class="hero-area user--gridld">
            <div class="container">
                <div class="hero-inner">
                    <h2 class="welcome-title">Welcome to Chaiolithvalv, your ultimate destination for exceptional coffee and tea experiences. We bring you freshly brewed beverages crafted with passion and quality ingredients, perfect for every moment of your day. Whether you seek a robust coffee or a soothing tea, our expert team is here to serve you with warmth and excellence. Join us and savor the taste of true craftsmanship in every cup.</h2>
                    
                </div>
            </div>
       </section>
       


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-footer__dropdownlm{
		margin: 0px;
		padding: 0px;
		font-family: 'Nanum Gothic', sans-serif;
		width: 100%;
		font-size: 17px;
		padding: 320px 0px;
	}
	.bodyClass1-footer__dropdownlm{
		background: #f4f9f9;
		color: #ffffff;
	}
	.bodyClass2-footer__dropdownlm{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-footer__dropdownlm{
		background: #fff;
		color: #111;
	}
	.wrapage-block-footer__dropdownlm{
		background-size: 100%;
		width: 100%;
	}
	.box_main-footer__dropdownlm{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-footer__dropdownlm h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-footer__dropdownlm p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-footer__dropdownlm{
		text-align: start;
	}
	.mainBlock-footer__dropdownlm ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-footer__dropdownlm ul>li span{
		font-weight: bold;
	}
	.mainBlock-footer__dropdownlm{
		max-width: 914px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 20px;
	}
	.mainBlock-footer__dropdownlm .cBlock-footer__dropdownlm{
		text-align: start;
	}

	.bodyClass3-footer__dropdownlm .mainBlock-footer__dropdownlm{
		background: none;
		border-top: 2px dashed #f6f6f6;
		border-bottom: 2px dashed #f6f6f6;
	}
	.bodyClass2-footer__dropdownlm .mainBlock-footer__dropdownlm{
		background: #1D2D50;
		color: #fff !important;
		box-shadow: 0px 0px 20px #1D2D50;
	}
	.bodyClass2-footer__dropdownlm .mainBlock-footer__dropdownlm p{
		color: #fff !important;
	}
	.bodyClass1-footer__dropdownlm .mainBlock-footer__dropdownlm{
		background: #E86D4D;
		color: #ffffff;
		border-left: 0px solid #F6C90E;
	}
	.bodyClass1-footer__dropdownlm .mainBlock-footer__dropdownlm p{
		color: #ffffff !important;
	}
	.order-footer__dropdownlm{
		font-size: 21px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-footer__dropdownlm p{
			padding: 0px 15px;
		  }
		  .box_main-footer__dropdownlm h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-footer__dropdownlm{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-footer__dropdownlm{
			height: 100%;
		}
	}
</style>
<div class="bodyClass2-footer__dropdownlm" id="mainWrapp-footer__dropdownlm">


	<div class="wrapage-block-footer__dropdownlm">
		<div class="box_main-footer__dropdownlm">
			<div class="mainBlock-footer__dropdownlm">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-footer__dropdownlm">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>



        <footer class="footer-fp discount__listqi">
            <div class="container">
                <div class="ftop">
                    <div class="footer-item">
                        <a class="logo-link" href="./">
                            <img class="logo-img" src="brand.svg" width="45px" alt="">
                            Chaiolithvalv
                        </a>
                        <p class="footer-fp__text">At Chaiolithvalv, we are dedicated to providing an outstanding cafe experience focused on premium coffee and tea. Our mission is to connect people through the rich flavors and aromas of carefully selected beans and leaves sourced from sustainable farms around the world. We believe in quality, sustainability, and customer satisfaction, which is why every cup is prepared with attention to detail and served in a welcoming environment. Our team of passionate baristas continually hones their skills to deliver beverages that delight and inspire. Whether you visit us for a quick coffee break or a relaxed tea session, Chaiolithvalv promises a memorable taste journey that nurtures your senses and uplifts your spirit.</p>
                    </div>
                    
                    <div class="footer-item" id="contacts">
                        <h3 class="footer-fp-title">Contacts</h3>
                                <ul class="footer-fp-contacts__list">
                                                            
                                    <li class="footer-fp-contacts__item">
                                        <i class="bi bi-telephone-fill"></i>
                                        <div>
                                            <h4>Telephone number</h4>
                                            <a class="footer-contacts__text" href="tel:+1 624 391 487">+1 624 391 487
                                            </a>
                                        </div>
                                    </li>
                                    
                                    <li class="footer-fp-contacts__item">
                                        <i class="bi bi-envelope-open-fill"></i>
                                        <div>
                                            <h4>Mailing address</h4>
                                            <a class="footer-contacts__text" href="mailto:order-chaiolithvalv@yahoo.com">order-chaiolithvalv@yahoo.com
                                            </a>
                                        </div>
                                    </li>

                                    <li class="footer-fp-contacts__item">
                                        <i class="bi bi-geo-alt-fill"></i>
                                        <div>
                                            <h4>Address Location</h4>
                                            <p class="footer-contacts__text"> 15800 Fescue Court 55124 Apple Valley United States
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                    </div>
                    
                    <div class="footer-item">
                    
                        <div class="signup-fp-wraper__form">
                             <form method="post" class="signup-fp__form" autocomplete="on" action="{thx-page-newsletter}">
                                <input class="signup-fp__mail" type="email" name="email" id="email" placeholder="Email Address">
                                <div class="form-fp-wraper">
                                    <button class="singup-fp__submit" type="submit">
                                        <i class="bi bi-envelope"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="fbottom">
                    <div class="fbottom-pol">
                        <a href="Privacy.html">Privacy policy</a>
                        <a href="terms.html">  Terms & Conditions</a>
                        <a href="legal-disclaimer.html">Disclaimer</a>
                    </div>
                    <div>&copy; Chaiolithvalv  2026</div>
                </div>
            </div>
        </footer>


 
        <div class="backdrop is-hidden" data-modal>
            <button class="modal-btn" data-modal-close>
                <svg class="icon-cross bi bi-x" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                </svg>
            </button>
            <div class="video-wraper">
                <video src="uploads/video-uO0.mp4" autoplay controls></video>
            </div>
        </div>

        <a href="#" class="back-to-top">
            <i class="bi bi-arrow-up-short"></i>
        </a>


         <script>
            let menuBtn = document.querySelector('.menu-btn-fp');
            let menu = document.querySelector('.mob-menu-fp');

            menuBtn.addEventListener('click', function(){
                menuBtn.classList.toggle('active');
                menu.classList.toggle('active');
            })
         </script>

         <script>
            (() => {
                const refs = {
                    openModalBtn: document.querySelector("[data-modal-open]"),
                    closeModalBtn: document.querySelector("[data-modal-close]"),
                    modal: document.querySelector("[data-modal]"),
                };

                refs.openModalBtn.addEventListener("click", toggleModal);
                refs.closeModalBtn.addEventListener("click", toggleModal);

                function toggleModal() {
                    refs.modal.classList.toggle("is-hidden");
                }
            })();
         </script>

        <script>
            const header = document.querySelector('.header-fp');
            const rollUpBtn = document.querySelector('.back-to-top');

                document.addEventListener("scroll", () => {
                    const scrollY = window.scrollY;

                    if (scrollY > 0) {
                        header.classList.add("active");
                    } else {
                        header.classList.remove("active");
                    }

                    if (scrollY > 100) {
                        rollUpBtn.classList.add("active");
                    } else {
                        rollUpBtn.classList.remove("active");
                    }
 
                })
        </script>






    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const commentItems = document.querySelectorAll('.comments-fp-item');
            let maxHeight = 0;

            commentItems.forEach(item => {
                maxHeight = Math.max(maxHeight, item.clientHeight);
            });

            commentItems.forEach(item => {
                item.style.height = `${maxHeight}px`;
            });

            const contacts = document.querySelector('#contacts');
            const signUpText = document.querySelector('.footer-item .signup-fp__text');
            const fTop = document.querySelector('.ftop');
            const innerWidth = window.innerWidth;

            if (!contacts && innerWidth > 575) {
                signUpText.style.marginTop = '52px';
            }

            if (!contacts && innerWidth > 991) {
                fTop.style.justifyContent = 'space-evenly';
            }

            const body = document.body;
            const direction = window.getComputedStyle(body).getPropertyValue('direction');
            const btnRtl = document.querySelectorAll('.accordion-item .accordion-header');
            const decRtl = document.querySelectorAll('.comments-fp-item-dec');
            const slickTrack = document.querySelector('.slick-track');
            const quoteIcons = document.querySelectorAll('.bi-quote');

            if (direction === 'rtl') {
                btnRtl.forEach(item => {
                    item.classList.add("rtl");
                });

                quoteIcons.forEach(icon => {
                    icon.style.left = '120px';
                    icon.style.right = 'unset';
                });

                slickTrack.classList.add("slick-rtl");
            }

            (function () {
            
                $('.hero-inner .welcome-title').addClass('wow animate__fadeInUp');
                $('.hero-inner .welcome-btn').addClass('wow animate__fadeInUp');
                $('.serv-title').addClass('wow animate__fadeInUp');
                $('.serv-txt').addClass('wow animate__fadeInUp');
                $('.serv-it').addClass('wow animate__fadeInUp');
                $('.main-fp-img-wraper').addClass('wow animate__fadeInUp');
                $('.video-title-wraper').addClass('wow animate__fadeInUp');
                $('.team-title').addClass('wow animate__fadeInUp');
                $('.team-item').addClass('wow animate__fadeInUp');
                $('.comments-fp-header__title').addClass('wow animate__fadeInUp');
                $('.comments-fp-header__text').addClass('wow animate__fadeInUp');
                $('.form-fp__text').addClass('wow animate__fadeInUp');
                $('.qa__text').addClass('wow animate__fadeInUp');

                $('.intro-video-area .intro-video-play').addClass('wow animate__zoomIn');
            
                wow = new WOW({
                    animateClass: 'animate__animated',
                });
                wow.init();
            })();

            document.querySelectorAll('.intro-video-area .intro-video-play').forEach(element => {
                element.classList.replace('animate__fadeInUp', 'animate__zoomIn');
            });
        });

    </script>
            
           

</body>
</html>
