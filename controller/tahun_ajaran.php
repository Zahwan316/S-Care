<?php 
    require __DIR__ . "/../koneksi/index.php";

    const TABLE_NAME = "tahun_ajaran";

    function index(){
        
    }

    function add(){
        header("location:?type=add");
    }

    function store($conn, $data){
        $tahun = $data['tahun'];
        $status_aktif = $data['status_aktif'];
        $semester = $data['semester'];

        if($status_aktif == 1){
            disableTahunAjaranAktif($conn);
        }
        
        $sql = "INSERT INTO tahun_ajaran (tahun, status_aktif, semester) VALUES ('$tahun', '$status_aktif', '$semester')";
        $result = mysqli_query($conn, $sql);

        header("location:/view/tahun_ajaran.php?success=ditambahkan");
    }

    function show($conn, $id){
        $sql = "SELECT * FROM ". TABLE_NAME . " WHERE id_tahun = $id";
        $query = mysqli_query($conn, $sql);
        $data = mysqli_fetch_assoc($query);
        return $data;
    }

    function edit(){
        header('location:?type=edit');
    }

    function update($conn, $data, $id){
        ['tahun' => $tahun, 'semester' => $semester, 'status_aktif' => $status_aktif] = $data;
        $sql = "UPDATE ". TABLE_NAME . " SET tahun = $tahun , semester = $semester, status_aktif = $status_aktif WHERE id_tahun = $id";

        if($status_aktif == 1){
            disableTahunAjaranAktif($conn);
        }
        
        mysqli_begin_transaction($conn);
        
        try{
            mysqli_query($conn, $sql);
            mysqli_commit($conn);
            header("location:/view/tahun_ajaran.php?success=diedit");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/tahun_ajaran.php?error=edit");
        }
    }

    function destroy($conn, $id){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "DELETE FROM ". TABLE_NAME . " WHERE id_tahun = $id" );
            mysqli_commit($conn);

            header("location:/view/tahun_ajaran.php?success=dihapus");
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            header("location:/view/tahun_ajaran.php?error=delete");
        }
    }

    function disableTahunAjaranAktif($conn){
        mysqli_begin_transaction($conn);
        try{
            mysqli_query($conn, "UPDATE ". TABLE_NAME . " SET status_aktif = 0 WHERE status_aktif = 1");
            mysqli_commit($conn);
            return true;
        }
        catch(Exception $e){
            mysqli_rollback($conn);
            return false;
        }
    }

?>