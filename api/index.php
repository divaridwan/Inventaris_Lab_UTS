<?php
header('Content-Type: application/json');
include '../config.php';
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_GET['endpoint'] ?? '';
$token = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

$db = $conn ?? $koneksi ?? null;

function response($data,$code=200){ http_response_code($code); echo json_encode($data); exit; }

if($db == null){
 response(['status'=>500,'message'=>'Koneksi database tidak ada'],500);
}

if($uri=='kategori' && $method=='GET'){ $d=$db->query("SELECT * FROM kategori"); response(['status'=>200,'data'=>$d->fetch_all(MYSQLI_ASSOC)]); }
if($uri=='barang' && $method=='GET'){ $d=$db->query("SELECT * FROM barang"); response(['status'=>200,'data'=>$d->fetch_all(MYSQLI_ASSOC)]); }
if($uri=='kerusakan' && $method=='GET'){ $d=$db->query("SELECT * FROM kerusakan"); response(['status'=>200,'data'=>$d->fetch_all(MYSQLI_ASSOC)]); }
if($uri=='mutasi' && $method=='GET'){ $d=$db->query("SELECT * FROM mutasi"); response(['status'=>200,'data'=>$d->fetch_all(MYSQLI_ASSOC)]); }
if($uri=='lokasi' && $method=='GET'){ $d=$db->query("SELECT * FROM lokasi"); response(['status'=>200,'data'=>$d->fetch_all(MYSQLI_ASSOC)]); }

if($uri=='login' && $method=='POST'){ $i=json_decode(file_get_contents('php://input'),true); response(['status'=>200,'message'=>'API Inventaris Lab Jalan','user'=>$i]); }

response(['status'=>404,'message'=>'Endpoint tidak ditemukan'],404);
?>