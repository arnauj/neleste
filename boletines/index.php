<?php


use Spipu\Html2Pdf\Html2Pdf;

function delete_files($target) 
{
    if(is_dir($target))
    {
        $files = glob( $target . '*', GLOB_MARK ); //GLOB_MARK adds a slash to directories returned

        foreach( $files as $file )
        {
            delete_files( $file );      
        }

        rmdir( $target );
    } 
    elseif(is_file($target)) 
    {
        unlink( $target );  
    }
}

function genera_pdf($num_alumno,$textos,$alumno,$datos)
{
    global $directorio,$boletines;

    $num_alumno = sprintf("%02d", $num_alumno);

    require __DIR__.'/vendor/autoload.php';


    $bloque_comentarios = '';
    foreach($datos as $materia => $comentario)
    {
        $bloque_comentarios  .= "<tr><td>".convierte_materia($materia)."</td><td>{$comentario}</td></tr>";
    }


    $html  = genera_el_html_del_pdf($textos,$alumno,$bloque_comentarios);
    $html .= genera_el_html_del_pdf($textos,$alumno,$bloque_comentarios,2);

    $html2pdf = new Html2Pdf('P', 'A4', 'es');

    $html2pdf->writeHTML($html);

    $nombre_zip = str_replace('.zip','',$_FILES["boletines"]["name"]);
    $carpeta_base = $_SERVER['DOCUMENT_ROOT'] .'/boletines/uploads/'.$directorio.'/';
    $carpeta_boletines = $_SERVER['DOCUMENT_ROOT'] .'/boletines/uploads/'.$directorio.'/'.$nombre_zip.'/';

    $carpeta_alumno = $carpeta_base.$alumno;

    mkdir($carpeta_alumno, 0777);

    rename($carpeta_boletines.$boletines[$num_alumno],$carpeta_alumno.'/'.$boletines[$num_alumno]);

    $html2pdf->output($carpeta_alumno."/{$alumno}-{$num_alumno}.pdf", 'F');
}


function genera_el_html_del_pdf($textos,$alumno,$bloque_comentarios,$modo = 1)
{
    $meses['01'] = 'Enero';
    $meses['02'] = 'Febrero';
    $meses['03'] = 'Marzo';
    $meses['04'] = 'Abril';
    $meses['05'] = 'Mayo';
    $meses['06'] = 'Junio';
    $meses['07'] = 'Julio';
    $meses['08'] = 'Agosto';
    $meses['09'] = 'Septiembre';
    $meses['10'] = 'Octubre';
    $meses['11'] = 'Noviembre';
    $meses['12'] = 'Diciembre';

    $curso_escolar = date('Y')-1 . '/' .date('Y');

    $timefecha = strtotime($textos['fecha']);

    if($modo == 1)
    {
        $firma = "
            El/La profesor/a tutor/a<br />
            Fdo.: {$textos['profesor']}
        ";
    }
    else
    {
        $firma = "
            <table>
                <col width=\"430\">
                <col width=\"350\">
                <tr>
                    <td>
                        Recibí (Alumno/a)<br />
                        Fecha:
                        <br /><br />
                        Fdo.: {$alumno}
                    </td>
                    <td>
                        Recibí (Padre / madre / tutor legal)<br />
                        Fecha:
                        <br /><br />
                        Fdo.:
                    </td>
                </tr>
            </table>
        ";
    }

    return "
    <page>
    <style>
    body {
        width: 100px;
      }
    .tabled, .tabled  th, .tabled td {
    border: 1px solid black;
    border-collapse: collapse;
    width: inherit;
    }
    .tabled td {
        padding:3px 6px;

    }
    .tabled{
        width:350px !important;
        table-layout: fixed;
    }
    </style>
            <table>
                <tr>
                    <td width=\"600\">
                        <img style=\"margin:0px 0 0 5px\" width=\"200\" src=\"img/logo_consejeria.jpg\" />
                    </td>
                    <td style=\"text-align:right\">
                        <span>IES Haría - 35009206</span><br />
                        <span>{$curso_escolar}</span><br />
                    </td>
                </tr>
            </table>
            <br />
            <div style=\"width:650px;text-align:center;margin:10px 0 0 45px;font-size:16px\">
                <p>{$textos['informacion_academica']} {$textos['curso_academico']}</p>
            </div>
            <br /><br />
            <div style=\"width:650px;margin:10px 0 0 45px;font-size:16px\">
                Alumno/a: <b>{$alumno}</b><br /><br />
                {$textos['acontinuacion']}
            </div>
            <div width=\"350\">
            <table width=\"350\" class=\"tabled\" style=\"width:350px;margin:10px 0 0 45px;font-size:14px\">
            <col width=\"180\">
            <col width=\"450\">
                <tr>
                    <td><b>MATERÍAS</b></td>
                    <td><b>PLAN DE MEJORA</b></td>
                </tr>
                {$bloque_comentarios}
            </table>
            </div>
            <div style=\"width:650px;margin:10px 0 0 45px;font-size:16px\">
                En Haría, el ".date('d',$timefecha)." de ".$meses[date('m',$timefecha)]." de ".date('Y',$timefecha).",<br /><br />
                {$firma}
            </div>
    </page>
    ";
}


function convierte_materia($materia)
{
    $materias['APW'] = 'Aplicaciones web';
    $materias['EMR'] = 'Empresa e iniciativa empresarial';
    $materias['SGF'] = 'Seguridad informática';
    $materias['SRC'] = 'Servicios en red';
    $materias['SSN'] = 'Sistemas operativos en red';
    $materias['AIF'] = 'Aplicaciones ofimáticas';
    $materias['FOL'] = 'Formación y orientación laboral';
    $materias['MJE'] = 'Montaje y mantenimiento de equipo';
    $materias['RDE'] = 'Redes locales';
    $materias['SSV'] = 'Sistemas operativos monopuesto';
    $materias['BIG'] = 'Biología y geología';
    $materias['EFI'] = 'Educación física';
    $materias['EUP'] = 'Educación plástica, visual y audiovisual';
    $materias['GEH'] = 'Geografía e historia';
    $materias['LCL'] = 'Lengua castellana y literatura';
    $materias['LNT'] = 'Lengua extranjera (inglés)';
    $materias['MAT'] = 'Matemáticas';
    $materias['PVY'] = 'Prácticas comunicativas y creativas';
    $materias['RLG'] = 'Religión católica';
    $materias['SGA'] = 'Segunda lengua extranjera (alemán)';
    $materias['SGN'] = 'Segunda lengua extranjera (francés)';
    $materias['TEE'] = 'Tecnología';
    $materias['VAO'] = 'Valores éticos';
    $materias['FYQ'] = 'Física y química';
    $materias['MUS'] = 'Música';
    $materias['PLW'] = 'Primera lengua extranjera (inglés)';
    $materias['CUC'] = 'Cultura clásica';
    $materias['EUT'] = 'Educación para la ciudadanía y los derechos humanos';
    $materias['IVY'] = 'Iniciación a la actividad emprendedora y empresarial';
    $materias['MMZ'] = 'Matemáticas orientadas a las enseñanzas aplicadas';
    $materias['SAA'] = 'Matemáticas orientadas a las enseñanzas académicas';
    $materias['AEZ'] = 'Artes escénicas y danza';
    $materias['CPF'] = 'Ciencias aplicadas a la actividad profesional';
    $materias['CUF'] = 'Cultura científica';
    $materias['ECO'] = 'Economía';
    $materias['FIL'] = 'Filosofía';
    $materias['HOF'] = 'Historia y geografía de canarias';
    $materias['LAT'] = 'Latín';
    $materias['TGD'] = 'Tecnologías de la información y la comunicación';
    $materias['DAI'] = 'Dibujo artístico I';
    $materias['DBT'] = 'Dibujo técnico I';
    $materias['HMC'] = 'Historia del mundo contemporáneo';
    $materias['LAI'] = 'Latín i';
    $materias['LEY'] = 'Lengua castellana y literatura i';
    $materias['LIE'] = 'Literatura universal';
    $materias['MCI'] = 'Literatura universal';
    $materias['MTI'] = 'Matemáticas I';
    $materias['PMX'] = 'Primera lengua extranjera (inglés) i';
    $materias['SGT'] = 'Segunda lengua extranjera (alemán)';
    $materias['TNI'] = 'Tecnología industrial I';
    $materias['TFY'] = 'Tecnologías de la información y la comunicación I';
    $materias['ACM'] = 'Acondicionamiento físico';
    $materias['BIO'] = 'Biología';
    $materias['CER'] = 'Cerámica';
    $materias['DII'] = 'Dibujo artístico II';
    $materias['DBC'] = 'Dibujo técnico II';
    $materias['ECN'] = 'Economía de la empresa';
    $materias['FIC'] = 'Física';
    $materias['FUE'] = 'Fundamentos de administración y gestión';
    $materias['GER'] = 'Geografía';
    $materias['GRI'] = 'Griego II';
    $materias['HIA'] = 'Historia de españa';
    $materias['HFI'] = 'Historia de la filosofía';
    $materias['HAR'] = 'Historia del arte';
    $materias['MYA'] = 'La mitología y las artes';
    $materias['LII'] = 'Latín II';
    $materias['LNG'] = 'Lengua castellana y literatura II';
    $materias['AII'] = 'Matemáticas aplicadas a las ciencias sociales II';
    $materias['MII'] = 'Matemáticas II';
    $materias['PLX'] = 'Primera lengua extranjera (inglés) II';
    $materias['PSI'] = 'Psicología';
    $materias['QUI'] = 'Química';
    $materias['SGJ'] = 'Segunda lengua extranjera (alemán) II';
    $materias['TIA'] = 'Técnicas de laboratorio';
    $materias['TII'] = 'Tecnología industrial II';
    $materias['TFL'] = 'Tecnologías de la información y la comunicación II';
    $materias['MBC'] = 'Ámbito científico y matemático';
    $materias['MBX'] = 'Ámbito de lenguas extranjeras';
    $materias['MBS'] = 'Ámbito lingüístico y social';
    $materias['ESJ'] = 'Estrategias para la autonomía y la cooperación';
    $materias['PZA'] = 'Sesiones de profundización curricular';


    return empty($materias[$materia])? $materia : $materias[$materia];


}


/* primero creamos la función que hace la magia
 * esta funcion recorre carpetas y subcarpetas
 * añadiendo todo archivo que encuentre a su paso
 * recibe el directorio y el zip a utilizar
 */
function agregar_zip($dir, $zip)
{
    //verificamos si $dir es un directorio
    if (is_dir($dir))
    {
      //abrimos el directorio y lo asignamos a $da
      if ($da = opendir($dir))
      {
        //leemos del directorio hasta que termine
        while (($archivo = readdir($da)) !== false)
        {
          /*Si es un directorio imprimimos la ruta
           * y llamamos recursivamente esta función
           * para que verifique dentro del nuevo directorio
           * por mas directorios o archivos
           */
          if (is_dir($dir . $archivo) && $archivo != "." && $archivo != "..")
          {
          //  echo "<strong>Creando directorio: $dir$archivo</strong><br/>";
            agregar_zip($dir . $archivo . "/", $zip);

            /*si encuentra un archivo imprimimos la ruta donde se encuentra
             * y agregamos el archivo al zip junto con su ruta
             */
          }
          elseif (is_file($dir . $archivo) && $archivo != "." && $archivo != "..")
          {
          //  echo "Agregando archivo: $dir$archivo <br/>";
            $zip->addFile($dir . $archivo, $dir . $archivo);
          }
        }
        //cerramos el directorio abierto en el momento
        closedir($da);
      }
    }
  }



$target_dir = "uploads/";
$target_comentarios = $target_dir . basename($_FILES["comentarios"]["name"]);
$target_boletines   = $target_dir . basename($_FILES["boletines"]["name"]);
$uploadOk = 1;
$comentarios_tipo = strtolower(pathinfo($target_comentarios,PATHINFO_EXTENSION));
$boletines_tipo   = strtolower(pathinfo($target_boletines,PATHINFO_EXTENSION));
// Check if image file is a actual image or fake image

$errores = array('error' => false);


$target_comentarios = $target_dir . 'comentarios.csv';
$target_boletines   = $target_dir . 'boletines.zip';

if(!empty($_POST["enviado"]))
{

    if(empty($_POST['profesor']))
    {
        $errores['error'] = true;
        $errores['lista_errores']['profesor'] = "Introduce un profesor/a";

    }

    if(empty($_POST['curso_academico']))
    {
        $errores['error'] = true;
        $errores['lista_errores']['curso_academico'] = "Introduce un curso académico";

    }

    if(empty($_POST['informacion_academica']))
    {
        $errores['error'] = true;
        $errores['lista_errores']['informacion_academica'] = "Introduce un texto introducción de hoja de comentarios (en sección Mostrar Opciones)";

    }

    
    if(empty($_POST['acontinuacion']))
    {
        $errores['error'] = true;
        $errores['lista_errores']['acontinuacion'] = "Introduce un texto previo a comentarios (en sección Mostrar Opciones)";

    }

    $timefecha = strtotime($_POST['fecha']);
    $dia = date('d',strtotime($timefecha));
    $mes = date('m',strtotime($timefecha));
    $ano = date('Y',strtotime($timefecha));

    if(empty($_POST['fecha']) || !checkdate($mes,$dia,$ano) || !preg_match('/^\d{4}(-)(((0)[0-9])|((1)[0-2]))(-)([0-2][0-9]|(3)[0-1])$/',$_POST['fecha']))
    {
        $errores['error'] = true;
        $errores['lista_errores']['fecha'] = "Introduce una fecha válida, formato YYYY-MM-DD o DD/MM/YYYY (".$_POST['fecha'].")";
    }


    
    if($comentarios_tipo != 'csv')
    {
        $errores['error'] = true;
        $errores['lista_errores']['comentarios'] = "El archivo de comentarios no es un .csv";

    }

    if($boletines_tipo != 'zip')
    {
        $errores['error'] = true;
        $errores['lista_errores']['boletines'] = "El archivo de boletines no es un .zip";

    }
    

    if ($_FILES["comentarios"]["size"] > 5000000)
    {
        $errores['error'] = true;
        $errores['lista_errores']['comentarios'] = "Archivo demasiado pesado {$_FILES["comentarios"]["size"]}";
    }


    if ($_FILES["boletines"]["size"] > 5000000)
    {
        $errores['error'] = true;
        $errores['lista_errores']['boletines'] = "Archivo demasiado pesado {$_FILES["boletines"]["size"]}";
    }


    if(!$errores['error'])
    {

        if (!move_uploaded_file($_FILES["comentarios"]["tmp_name"], $target_comentarios))
        {
            $errores['error'] = true;
            $errores['lista_errores']['comentarios'] = 'Hubo un error durante la subida de comentarios';
        }

        if (!move_uploaded_file($_FILES["boletines"]["tmp_name"], $target_boletines))
        {
            $errores['error'] = true;
            $errores['lista_errores']['boletines'] = "Hubo un error durante la subida de boletines";
        }
    }



    if(!$errores['error'])
    {

        $zip = new ZipArchive;

        if ($zip->open($target_boletines) === TRUE)
        {
            $directorio = 'boletines';

            $textos = array();

            $textos['informacion_academica'] = $_POST['informacion_academica'];
            $textos['profesor']              = $_POST['profesor'];
            $textos['acontinuacion']         = $_POST['acontinuacion'];
            $textos['curso_academico']       = $_POST['curso_academico'];
            $textos['fecha']                 = $_POST['fecha'];
            

            $zip->extractTo($_SERVER['DOCUMENT_ROOT'] ."/boletines/uploads/{$directorio}/");
            $zip->close();

            $nombre_zip = str_replace('.zip','',$_FILES["boletines"]["name"]);
            //echo $_SERVER['DOCUMENT_ROOT'] ."/boletines/uploads/{$directorio}/".$nombre_zip.'/';exit;


            $d = dir($_SERVER['DOCUMENT_ROOT'] ."/boletines/uploads/{$directorio}/".$nombre_zip.'/');

            $boletines = array();

            while (false !== ($entry = $d->read()))
            {
                $boletines[substr($entry,strlen($entry)-6,-4)] = $entry;
            }

            //echo var_dump($boletines);exit;

            $d->close();
            echo '<pre>';

            $fp = fopen($_SERVER['DOCUMENT_ROOT'] ."/boletines/uploads/comentarios.csv", "r");

            $i = 0;
            while ($data = fgetcsv ($fp, 1000, ","))
            {
                $num = count ($data);
                print "";
                echo $data[0].' | '.$data[1].'|'.$data[2];
                print "\n";



                if($i > 0)
                {
                    $alumno = $data[0];

                    empty($params);
                    $params = array();
                    $j = 0;
                    foreach($inicial as $order => $codigo_asignatura)
                    {
                        if($order > 0)
                        {
                            $params[$codigo_asignatura] = $data[$j];
                        }
                        $j++;
                    }

                    ob_clean();

                    genera_pdf($i,$textos,$alumno,$params);
                }
                else
                {
                    $inicial = $data;
                }

                $i++;
            }

            fclose($fp);


            $zip = new ZipArchive();

            /*directorio a comprimir
             * la barra inclinada al final es importante
             * la ruta debe ser relativa no absoluta
             */
            $dir = "uploads/boletines/";

            //ruta donde guardar los archivos zip, ya debe existir
            $rutaFinal = "boletines_generados";

            if(!file_exists($rutaFinal))
            {
              mkdir($rutaFinal,0777);
            }

            delete_files($_SERVER['DOCUMENT_ROOT'] ."boletines/boletines_generados/boletines.zip");
            $archivoZip = "boletines.zip";

            if ($zip->open($archivoZip, ZIPARCHIVE::CREATE) === true) 
            {
                agregar_zip($dir, $zip);
                $zip->close();

                //Muevo el archivo a una ruta
                //donde no se mezcle los zip con los demas archivos
                rename($archivoZip, "$rutaFinal/$archivoZip");

                chmod($rutaFinal. "/" . $archivoZip, 0777); 

                //Hasta aqui el archivo zip ya esta creado
                //Verifico si el archivo ha sido creado
                if (file_exists($rutaFinal. "/" . $archivoZip)) 
                {
                    $errores['descripcion'] = "<br/><br/> <a class=\"btn btn-primary\" href=\"{$rutaFinal}/{$archivoZip}\">Descargar {$archivoZip}</a><br/><br/>";
                    //exec("rm -rf ".$_SERVER['DOCUMENT_ROOT'] ."boletines/uploads/boletines/*",$contenido);
                    delete_files($_SERVER['DOCUMENT_ROOT'] ."boletines/uploads/boletines/");
                    mkdir($_SERVER['DOCUMENT_ROOT'] ."boletines/uploads/boletines/", 0777);
                } 
                else 
                {
                    $errores['error'] = true;
                    $errores['lista_errores']['profesor'] = "Error, archivo zip no ha sido creado";
                }
            }


        }
        else
        {
            $errores['error'] = true;
            $errores['lista_errores']['profesor'] = "Error al extraer el zip";
        }

    }

    if($errores['error'])
    {
        foreach($errores['lista_errores'] as $num_error => $descripcion_error)
            $errores['descripcion'] .= '- '.$descripcion_error . '<br />';
        $uploadOk = 0;
    }

}

if(empty($_POST["enviado"]))
{
    $_POST['informacion_academica'] = 'INFORMACIÓN DE CADA MATERIA REFERENTE AL CURSO Y, EN CASO DE RESULTADO NEGATIVO EN ALGUNA MATERIA, SE INCLUYEN LAS ORIENTACIONES DEL PLAN DE REFUERZO Y RECUPERACIÓN ENCAMINADAS A FACILITAR LA SUPERACIÓN DE LAS MISMAS.';
    $_POST['acontinuacion'] = 'A continuación se muestran los comentarios de cada materia y, en su caso, se indican las medidas que se realizarán para recuperar aquellas materias con resultado negativo en la 2a evaluación';
    $fecha = date('Y-m-d');
}
else
{
    //foreach($_POST as $code => $valor)
    //    $_POST[$code] = htmlentities($valor);


    ob_clean();
    header('Content-Type: application/json');
    echo json_encode($errores);
    exit();

    
}


?>




<!doctype html>
<html lang="es">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">



    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/boletines/css/bootstrap.min.css">
    <link rel="stylesheet" href="/boletines/css/style.css">
    <title>Conversión boletines IES Haría</title>
  </head>
  <body>
  <img id="cargando" src="/boletines/img/cargando.svg" />
  <div class="container register">
    
                <div class="row">
                    <div class="col-md-3 register-left">
                        <img src="/boletines/img/logo_ies_haria.png" alt="IES Haría" title="IES Haría" />
                        <p>Generador de estructura de boletines</p>
                    </div>
                    <div class="col-md-9 register-right">
                        
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <h3 class="register-heading">Introduce los boletines en .zip y la hoja de comentarios en formato .csv. Luego solo pulsa el botón de Generar</h3>


                                <div class="row register-form">
                                    <div class="errores"><?php echo $errores['descripcion']; ?></div>
                                    <form id="formulario" method="POST"  enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="profesor">Profesor/a</label>
                                            <input type="text" class="form-control" id="profesor" name="profesor" aria-describedby="profesorHelp" placeholder="Introduzca su nombre completo" value="<?php echo $_POST['profesor']; ?>">
                                            <small id="profesorHelp" class="form-text text-muted">Texto que aparece en la hoja de comentarios -> Fdo.</small>
                                        </div>
                                        <div class="form-group">
                                            <label for="curso_academico">Curso académico</label>
                                            <input type="text" class="form-control" id="curso_academico" name="curso_academico" aria-describedby="curso_academicolHelp" placeholder="Curso académico del grupo" value="<?php echo $_POST['curso_academico']; ?>">
                                            <small id="curso_academicolHelp" class="form-text text-muted">Texto que aparece en encabezado de hoja de comentarios.</small>
                                        </div>
                                        <div class="form-group">
                                            <label for="fecha">Fecha</label>
                                            <input class="form-control" type="date" value="<?php echo $fecha; ?>" id="fecha" name="fecha"  aria-describedby="fechaHelp" value="<?php echo $fecha; ?>" required pattern="[0-9]{4}-[0-9]{2}-[0-9]{2}" min="<?php echo $fecha; ?>" max="2024-01-01" >
                                            <small id="fechaHelp" class="form-text text-muted">Fecha de firma de la hoja de comentarios.</small>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlFile1">CSV de comentarios</label>
                                            <input type="file" name="comentarios" class="form-control-file" id="comentarios">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlFile1">ZIP de boletines</label>
                                            <input type="file" name="boletines" class="form-control-file" id="boletines">
                                        </div>
                                        <div id="opcionales">
                                            <div class="form-group">
                                                <label for="informacion_academica">Texto introducción de hoja de comentarios</label>
                                                <textarea class="form-control" id="informacion_academica" name="informacion_academica" rows="3"><?php echo $_POST['informacion_academica']; ?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="acontinuacion">Texto previo a comentarios</label>
                                                <textarea class="form-control" id="acontinuacion" name="acontinuacion" rows="3"><?php echo $_POST['acontinuacion']; ?></textarea>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-info">Mostrar Opcionales</button>
                                        <input type="hidden" name="enviado" value="1" />
                                        <input type="submit" id="enviar" class="btn btn-primary"  value="Generar"/>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="/boletines/js/jquery-3.3.1.slim.min.js"></script>
    <script src="/boletines/js/popper.min.js"></script>
    <script src="/boletines/js/bootstrap.min.js"></script>
    <script src="/boletines/js/efects.js"></script>
  </body>
</html>