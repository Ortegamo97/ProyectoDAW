<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
require_once("model/facturas.php");
require_once("model/clientes.php");
class FacturasControlador
{
    static function index()
    {
        $facturas = new FacturasModelo();
        $facturas->Seleccionar();

        require_once("view/facturas.php");
    }

    static function Nuevo()
    {

        $clientes = new ClientesModelo();
        $clientes->Seleccionar();

        $opcion = 'NUEVO'; // Opción de insertar un cliente.
        require_once("view/facturasmantenimiento.php");
    }

    static function Insertar()
    {
        $facturas = new FacturasModelo();
        $facturas->cliente_id = $_POST['cliente_id'];
        $facturas->fecha = $_POST['fecha'];
        $facturas->numero = $_POST['numero'];

        if ($facturas->Insertar() == 1)
            header("location:" . URLSITE . '?c=facturas');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $facturas->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    static function Editar()
    {
        $clientes = new ClientesModelo();
        $clientes->Seleccionar();

        $facturas = new FacturasModelo();
        $facturas->id = $_GET['id'];
        $opcion = 'EDITAR'; // Opción de modificar un cliente.
        if ($facturas->seleccionar())
            require_once("view/facturasmantenimiento.php");
        else {
            $_SESSION["CRUDMVC_ERROR"] = $facturas->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    static function Modificar()
    {
        $facturas = new FacturasModelo();
        
        $facturas->id = $_GET['id'];
        $facturas->cliente_id = $_POST['cliente_id'];
        $facturas->fecha = $_POST['fecha'];
        $facturas->numero = $_POST['numero'];

        if (($facturas->Modificar() == 1) || ($facturas->GetError() == ''))
            header("location:" . URLSITE . '?c=facturas');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $facturas->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    static function Borrar()
    {
        $facturas = new FacturasModelo();

        $facturas->id = $_GET['id'];
        if ($facturas->Borrar() == 1)
            header("location:" . URLSITE . '?c=facturas');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $facturas->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    static function Exportar()
    {
        $facturas = new FacturasModelo();
        // Para cada fila de la tabla
        $facturas->Seleccionar();

        try {
            $fichero = fopen("facturas.csv", "w");


            foreach ($facturas->filas as $fila) {

                // creamos la linea a exportar
                $cadena = "$fila->id#$fila->cliente_id#$fila->numero#$fila->fecha\n";

                // la guardamos la linea en el fichero
                fputs($fichero, $cadena);
            }
        } finally {

            // cerramos el fichero
            fclose($fichero);
        }

        // finalmente exportamos el fichero
        $rutaFichero = 'facturas.csv';
        $fichero = basename($rutaFichero);

        header("Content-Type: application/actet-stream");
        header("Content-Length: " . filesize($rutaFichero));
        header("Content-Disposition: attachment; filename=$fichero");

        readfile($rutaFichero);

    }


}
