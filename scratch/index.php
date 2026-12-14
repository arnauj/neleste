<!DOCTYPE html>
<html lang="es">
<head>
    <title>Curso de iniciación a Scratch 3.0</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8"/>
    <!-- Bootstrap -->
    <link href="/scratch/css/bootstrap.min.css" rel="stylesheet" media="screen">

    <style type="text/css">

    /* Sticky footer styles
    -------------------------------------------------- */

    html,
    body {
        height: 100%;
        width: 100%;
        background: #ececec;
        font-family: 'Varela Round', Arial, sans-serif;
        font-size: 18px;
        text-align: justify;
    }
    h1, h2, h3, h4, h5, h6 {
        color: #333;
        font-family: 'Titillium Web', sans-serif;
        font-weight: 700;
        line-height: 1.2;

    }
    h1{font-size: 30px; }
    .header{

      border-bottom: 1px solid #ccc;
      width: 100%;
      height: 120px;
      padding: 50px 40px 0 40px;
    }

    .content{
        margin-top: 10px;
        padding: 20px 40px 0 40px;
    }

    .container{ 
        background: #fff;
        margin-top:5px;
        width: 80%;
        padding: 0;



    }

    .footer{
      background: #ececec;
      padding: 20px 40px 20px 40px;
      margin: 0 40px;
    }



    </style>
</head>
<body>



    <!-- Begin page content -->
    <div class="container">
        <?php
                $seccion = str_replace('/', '', $_GET['seccion']);

                switch ($seccion) 
                {
                    case '':
                        require 'default.php';
                    break;
                    default:
                        require "{$seccion}.php";
                    break;
                }

                require "footer.php";
        ?>



        <br />
        <br />
    </div>




    <script src="https://code.jquery.com/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>