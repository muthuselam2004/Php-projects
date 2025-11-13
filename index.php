<!DOCTYPE html>
<html>
    <head>
        <title>My information</title>
        <style>
            body{
                background: linear-gradient(130deg,#a8edea,#fed6ea);
                font-family: Arial,sans-serif;
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                margin: 0;
            }
            .card{
                width: 250px;
                padding: 25px;
                background: #fff;
                transition: 0.3s;
                text-align: center;
                border-radius:15px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);                
            }
            .card:hover{
                transform: scale(1.05);
            }
            h1{color: #000000ff;}
            p{font-size: 18px;color: #ff0000ff;;}
        </style>
    </head>
    <body>
        <?php 
        $name = "Santhosh kannan";
        $age="21";
        $work="Mobile App Developer";



        function getyear($age){
            $currentyear=date("Y");
            return $currentyear-$age;
        }        
        ?>

        <div class="card">
            <h1><?php echo "Hello $name !"?></h1>
            <p>Age:<?php echo $age ?></p>
            <p>Work:<?php echo $work?></p>
            <p>Birth Year:<?php echo getyear($age)?></p>
            <hr>
            <p>Today Date:<?php echo date("l,F j,Y")?></p>
        </div>       
    </body>
</html>