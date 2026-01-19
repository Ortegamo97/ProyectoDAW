<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once("model/recibos.php");
require_once("pdfs/recibos.php");
class RecibosControlador
{
    static function index()
    {
        $recibos = new RecibosModelo();
        $recibos->Seleccionar();

        require_once("view/recibos.php");
    }
    static function Nuevo()
    {


        $facturas = new FacturasModelo();
        $facturas->Seleccionar();

        $opcion = 'NUEVO';
        require_once("view/recibosmantenimiento.php");
    }
    static function Insertar()
    {

        $recibos = new RecibosModelo();
        $recibos->factura_id = $_POST['factura_id'];
        $recibos->fecha = $_POST['fecha'];
        $recibos->importe = $_POST['importe'];
        
        if ($recibos->Insertar() == 1)
            header("location:" . URLSITE . '?c=recibos');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $recibos->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }
    static function Editar()
    {

        $facturas = new FacturasModelo();
        $facturas->Seleccionar();

        $recibos = new RecibosModelo();
        $recibos->id = $_GET['id'];
        $opcion = 'EDITAR'; // Opción de modificar un cliente.
        if ($recibos->seleccionar())
            require_once("view/recibosmantenimiento.php");
        else {
            $_SESSION["CRUDMVC_ERROR"] = $cliente->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }
    static function Modificar()
    {

        $recibos = new RecibosModelo();

        $recibos->id = $_GET['id'];
        $recibos->factura_id = $_POST['factura_id'];
        $recibos->fecha = $_POST['fecha'];
        $recibos->importe = $_POST['importe'];


        if (($recibos->Modificar() == 1) || ($recibos->GetError() == ''))
            header("location:" . URLSITE . '?c=recibos');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $recibos->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }
    static function Borrar()
    {
        $recibos = new RecibosModelo();
        $recibos->id = $_GET['id'];
        if ($recibos->Borrar() == 1)
            header("location:" . URLSITE . '?c=recibos');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $recibos->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }
    // Abrimos el fichero clientes.csv en modo escritura
    static function Exportar()
    {
        $recibos = new RecibosModelo();
        // Para cada fila de la tabla
        $recibos->Seleccionar();

        try {
            $fichero = fopen("recibos.csv", "w");


            foreach ($recibos->filas as $fila) {

                // creamos la linea a exportar
                $cadena = "$fila->id#$fila->factura#$fila->fecha#$fila->importe\n";

                // la guardamos la linea en el fichero
                fputs($fichero, $cadena);
            }
        } finally {

            // cerramos el fichero
            fclose($fichero);
        }

        // finalmente exportamos el fichero
        $rutaFichero = 'recibos.csv';
        $fichero = basename($rutaFichero);

        header("Content-Type: application/actet-stream");
        header("Content-Length: " . filesize($rutaFichero));
        header("Content-Disposition: attachment; filename=$fichero");

        readfile($rutaFichero);
    }



    static function Imprimir()
    {

        // Creamos el modelo de recibos.
        $recibos = new RecibosModelo();
        $facturas = new FacturasModelo();
        $cliente = new ClientesModelo();



        // Seleccionamos todos los recibos.
        $recibos->Seleccionar();
        $facturas->Seleccionar();
        $cliente->Seleccionar();

        // Creamos el PDF de recibos.
        $pdf = new RecibosPDF();

        // Añadimos un página.
        $pdf->AddPage();

        // Indicamos el tamaño de letra.
        $pdf->SetFont('Arial', '', 12);

        // Establecemos el tamaño de cada celda.
        $pdf->SetWidths(array(40, 45, 45, 60));

        // Pasamos la filas obtenidas.

        $pdf->filas = $recibos->filas; // entiendo que deberia sacar equivalencia de tabla en tabla, de recibo foranea facturas y de factuas cliente id



        // Imprimirmos
        $pdf->Imprimir();

        // Mostramos
        $pdf->Output();
    }

    static function Recibos()
    {


        $buscar = $_GET['id'];

        $recibos = new RecibosModelo();
        $recibos->Seleccionar($buscar);

        require_once("view/recibos.php");
    }
}
