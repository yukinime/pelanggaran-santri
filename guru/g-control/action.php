<?php
date_default_timezone_set('Asia/Jakarta');

class action {

    function gantifotobelumada($con, $c_guru, $foto) {
        mysqli_query($con, "UPDATE guru SET foto='$foto' WHERE c_guru='$c_guru'");
        header('location:../../');
        exit;
    }

    function gantifotosudahada($con, $c_guru, $foto) {
        mysqli_query($con, "UPDATE guru SET foto='$foto' WHERE c_guru='$c_guru'");
        header('location:../../');
        exit;
    }

    function inputpel($con, $c_pelanggaran, $c_siswa, $c_kelas, $c_benpel, $bobot, $c_guru, $at) {
        mysqli_query($con, "INSERT INTO pelanggaran SET 
            c_pelanggaran='$c_pelanggaran',
            c_siswa='$c_siswa',
            c_kelas='$c_kelas',
            c_benpel='$c_benpel',
            bobot='$bobot',
            c_guru='$c_guru',
            at='$at'
        ");
    }

    function tambahchat($con, $c_guru, $c_orangtua) {
        $_SESSION['pesan'] = 'chat';
        mysqli_query($con, "INSERT INTO relasichat SET c_guru='$c_guru', c_orangtua='$c_orangtua'");
        header('location:../../walimurid');
        exit;
    }

    function kirimpesanguru($con, $c_guru, $c_orangtua, $pesan, $at, $wg) {
        mysqli_query($con, "INSERT INTO chat SET c_guru='$c_guru', c_orangtua='$c_orangtua', pesan='$pesan', at='$at', w_g='$wg', sw='n'");
        header('location:../../pesan/'.$c_orangtua.'/_');
        exit;
    }

    function hapuschat($con, $c_guru, $c_orangtua) {
        mysqli_query($con, "DELETE FROM chat WHERE c_guru='$c_guru' AND c_orangtua='$c_orangtua'");
        mysqli_query($con, "DELETE FROM relasichat WHERE c_guru='$c_guru' AND c_orangtua='$c_orangtua'");
        header('location:../../pesan');
        exit;
    }

    function hapuspel($con, $c_pelanggaran) {
        $_SESSION['pesan'] = 'hapus';
        mysqli_query($con, "DELETE FROM pelanggaran WHERE c_pelanggaran='$c_pelanggaran'");
        header('location:../../history');
        exit;
    }

    function kirimWA($nomor, $pesan){
        $token = "U613pMiHyFRSDtZzv5NE"; // Token Fonnte aktif

        $data = [
            'target' => $nomor,
            'message' => $pesan
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_HTTPHEADER => ["Authorization: $token"],
        ]);

        $res = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if($err){
            error_log("CURL Error: $err");
        } else {
            error_log("Response Fonnte: $res");
        }
    }

    function cekPoinDanKirimWA($con, $c_siswa, $c_guru){
    $q = mysqli_query($con,"SELECT SUM(bobot) AS total FROM pelanggaran WHERE c_siswa='$c_siswa'");
    if(!$q) return;

    $d = mysqli_fetch_assoc($q);
    $total = (int)$d['total'];

    // Tentukan level SP
    if ($total >= 60 && $total < 90) {
        $sp = 1;
        $judul = "Teguran (SP 1)";
        $aksi = "memberikan teguran dan pembinaan lebih lanjut.";
    } elseif ($total >= 90 && $total <= 100) {
        $sp = 2;
        $judul = "Pemanggilan Orang Tua (SP 2)";
        $aksi = "memanggil orang tua untuk datang ke pesantren.";
    } elseif ($total > 100) {
        $sp = 3;
        $judul = "Sanksi Berat (SP 3)";
        $aksi = "mengembalikan santri ke rumah / dikeluarkan.";
    } else {
        return; // < 60 tidak kirim WA
    }

    // Ambil data siswa + SP terakhir
    $s = mysqli_fetch_assoc(mysqli_query($con,"
        SELECT nama, no_ortu, c_kelas, sp_terakhir
        FROM siswa WHERE c_siswa='$c_siswa'
    "));
    if(!$s || empty($s['no_ortu'])) return;

    $spTerakhir = (int)$s['sp_terakhir'];

    // ❌ SP tidak naik → jangan kirim WA
    if ($sp <= $spTerakhir) return;

    $kelas = mysqli_fetch_assoc(mysqli_query($con,"
        SELECT kelas FROM kelas WHERE c_kelas='{$s['c_kelas']}'
    "));

    $guru = mysqli_fetch_assoc(mysqli_query($con,"
        SELECT nama FROM guru WHERE c_guru='$c_guru'
    "));

    // Daftar pelanggaran
    $pelanggaranList = mysqli_query($con,"
        SELECT p.benpel AS pelanggaran, p.bobot
        FROM pelanggaran pel
        JOIN benpel p ON pel.c_benpel = p.c_benpel
        WHERE pel.c_siswa='$c_siswa'
    ");

    $pelanggaranText = "";
    while($row = mysqli_fetch_assoc($pelanggaranList)){
        $pelanggaranText .= "- {$row['pelanggaran']} ({$row['bobot']} poin)\n";
    }

    // Normalisasi WA
    $no = preg_replace('/[^0-9]/','',$s['no_ortu']);
    if(substr($no,0,1)=='0') $no='62'.substr($no,1);

    // Pesan WA
    $pesan = <<<MSG
    Assalamu'alaikum Wr. Wb.

    Yth. Orang Tua/Wali dari *{$s['nama']}*
    Kelas: *{$kelas['kelas']}*

    Kami informasikan bahwa santri tersebut telah mencapai *{$total} poin pelanggaran* di *Pesantren Nihayatul Amal*.
    Status: *{$judul}*

    Daftar pelanggaran:
    $pelanggaranText

    Tindak lanjut sekolah:
    {$aksi}

    Dilaporkan oleh:
    *{$guru['nama']}*
    Terima kasih atas perhatian Bapak/Ibu.

    Wassalamu'alaikum Wr. Wb.
    MSG;

        // ✅ Kirim WA & simpan SP terakhir
        $this->kirimWA($no, $pesan);

        mysqli_query($con,"
            UPDATE siswa 
            SET sp_terakhir='$sp'
            WHERE c_siswa='$c_siswa'
        ");
    }
}
?>
