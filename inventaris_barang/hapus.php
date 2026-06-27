include 'functions.php';

$id = $_GET['id'];

hapusData($id);

echo "<script>

alert('Data berhasil dihapus');

window.location='daftar.php';

</script>";

?>