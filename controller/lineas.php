<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
require_once("model/lineas.php");
class LineasControlador
{
    static function index()
    {
        $lineas = new LineasModelo();
        $lineas->Seleccionar();
        
        require_once("view/lineas.php");
    }
    
    static function Nuevo()
    {
        $lineas = new LineasModelo();
        $lineas->Seleccionar();
        
        $articulos = new ArticulosModelo(); // para el dropdown es importante crear y seleccionar lo que quieres exponer
        $articulos->Seleccionar();

        $opcion = 'NUEVO'; // Opción de insertar un cliente.
        require_once("view/lineasmantenimiento.php");

        
    }

    static function Insertar()
    {
        $lineas = new LineasModelo();

        $lineas->referencia = $_POST['referencia'];
        $lineas->descripcion = $_POST['descripcion'];
        $lineas->cantidad = $_POST['cantidad'];
        $lineas->precio = $_POST['precio'];
        $lineas->iva = $_POST['iva'];
        $lineas->importe = $_POST['importe'];

        if ($lineas->Insertar() == 1)
            header("location:" . URLSITE . '?c=lineas');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $lineas->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }



}
