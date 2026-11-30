<?php
namespace App\Natys\Controllers;

use App\Natys\Models\EmbarazoClinica;
use App\Natys\Models\InformeClinicoPdf;

final class EmbarazoClinicaController
{
    public function __construct()
    {
        if (empty($_SESSION['s_usuario'])) {header('Location: index.php?url=autenticator');return;}
        if (strcasecmp($_SESSION['s_usuario']['rol_usuario']??'','Superusuario')!==0) {http_response_code(403);return;}
        $_SESSION['csrf_obstetricia'] ??= bin2hex(random_bytes(32));
        $csrfObstetricia=$_SESSION['csrf_obstetricia'];
        $action=(string)($_GET['action']??'');
        $id=filter_var($_GET['embarazo']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 0;
        $registro=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]) ?: 0;
        $tipo=(string)($_GET['tipo']??'embarazo');
        $post=($_SERVER['REQUEST_METHOD']??'GET')==='POST';
        $errorObstetricia=null;
        try {
            $modeloObstetricia=new EmbarazoClinica();
            if ($post) {
                if (!is_string($_POST['csrf_obstetricia']??null) || !hash_equals($csrfObstetricia,$_POST['csrf_obstetricia'])) {http_response_code(403);return;}
                if ($action==='guardar') {
                    $guardado=$modeloObstetricia->guardar($tipo,$_POST,$registro,$id);
                    if ($tipo==='embarazo') $id=$guardado;
                } elseif ($action==='constancia') {
                    $modeloObstetricia->constancia($id,(int)($_POST['id_consulta']??0),(string)($_POST['contenido']??''));
                } elseif ($action==='emitir') {
                    if (!in_array($tipo,['eco','constancia'],true)) throw new \InvalidArgumentException('Documento inválido.');
                    $modeloObstetricia->emitir($id,$tipo,$registro);
                } else throw new \InvalidArgumentException('Acción inválida.');
                header('Location: index.php?url=embarazos_clinica&embarazo='.$id);
                return;
            }
            if (in_array($action,['pdf','informe'],true)) {
                $e=$modeloObstetricia->embarazo($id);
                require_once dirname(__DIR__,2).'/lib/fpdf.php';
                require_once dirname(__DIR__).'/utils/PlantillaInformeClinico.php';
                require_once dirname(__DIR__).'/utils/PlantillaObstetricia.php';
                $pdf=new \App\Natys\utils\PlantillaObstetricia('P','mm','Letter');
                if ($action==='pdf') $pdf->constancia($e,$modeloObstetricia->documento($id,$registro));
                else {
                    $eco=$modeloObstetricia->obtener('eco',$registro,$id);
                    $pdf->informe((new InformeClinicoPdf())->datos((int)$eco['id_informe']));
                }
                header('Cache-Control: private, no-store');
                $pdf->Output('I','Obstetricia-'.$id.'-'.$registro.'.pdf');return;
            }
            if (!in_array($action,['','nuevo','editar','constancia'],true)) {http_response_code(404);return;}
            $datosObstetricia=$id ? $modeloObstetricia->historia($id) : null;
            $listaEmbarazos=$modeloObstetricia->listado();
            $filaObstetricia=[];
            if ($action==='editar') $filaObstetricia=$modeloObstetricia->obtener($tipo,$tipo==='embarazo'?$id:$registro,$id);
        } catch (\InvalidArgumentException $e) {
            $errorObstetricia=$e->getMessage();
            if ($post) {http_response_code(422);$filaObstetricia=$_POST;}
        } catch (\Throwable $e) {error_log('Obstetricia: '.$e->getMessage());http_response_code(503);$errorObstetricia='No se pudo cargar obstetricia. Revisa la conexión y el SQL del módulo.';}
        if (in_array($action,['pdf','informe'],true)) {echo htmlspecialchars($errorObstetricia,ENT_QUOTES,'UTF-8');return;}
        if ($errorObstetricia && isset($modeloObstetricia)) {
            try {$datosObstetricia=$id?$modeloObstetricia->historia($id):null;$listaEmbarazos=$modeloObstetricia->listado();} catch(\Throwable $e) {}
        }
        require 'app/views/clinicaModulo.php';
    }
}
