<!DOCTYPE html>
<html lang="en">
<head>
    <title>kelulusan</title>
</head>

<body bgcolor="#F7DAE0">
    <?php
        $nama= $_POST ['nama'];
        $nisn= $_POST ['nisn'];
        $Indonesia= $_POST ['bahasa_indonesia'];
        $Inggris= $_POST ['bahasa_inggris'];
        $Matematika= $_POST ['matematika'];
        $Daskom= $_POST ['dasar_komputer'];
        $ipas= $_POST ['ipas'];
        $total= $Indonesia+$Inggris+$Matematika+$Daskom+$ipas;
        $ratarata = $total/5;
        
        $lulus=true;

        if ($Indonesia<73){
            $lulus=false;
        }

        if ($Inggris<73){
            $lulus=false;
        }

        if ($Matematika<70){
            $lulus=false;
        }

        if ($Daskom<75){
            $lulus=false;
        }

        if ($ipas<75){
            $lulus=false;
        }

        if ($ratarata>=75 && $lulus){
            $status = "LULUS";
            $karena = "Lulus Karena<br>Memenuhi Syarat Kelulusan";
        }
        else {
            $status = "TIDAK LULUS";
            if ($ratarata<75){
                $sebab[]= "Rata-rata di bawah minimal";
            }
            if (!$lulus){
                $sebab[]="Ada nilai yang di bawah kkm";
            }
            $karena = "Tidak Lulus Karena<br>•"
            .implode("<br>•",$sebab);
        }

    ?>
<font color="#D90166">

<center>

            <form action="halamanpertama.html" method="post">
                <table border="1" style="border:1px solid #000000;box-shadow: 0 8px 8px #b87594; border-radius:15px;"cellspacing="10px">
                    <tr>
                        <th colspan="2"  style="
                        padding:15px;
                    
                    ">HASIL KELULUSAN</th>
</tr>
                    <tr>
                        <th align="left" style="padding-left:5px;">Nama</th>
                        <td><?php echo $nama?></td>
                    </tr>

                    <tr>
                        <th align="left" style="padding-left:5px;">NISN</th>
                        <td><?php echo $nisn?></td>
                    </tr>

                    <tr>
                        <th align="left" style="padding-left:5px;">Bahasa Indonesia</th>
                        <td><?php echo $Indonesia?></td>
                    </tr>

                    <tr>
                        <th align="left" style="padding-left:5px;">Bahasa Inggris</th>
                        <td><?php echo $Inggris?></td>
                    </tr>

                    <tr>
                        <th align="left" style="padding-left:5px;">Matematika</th>
                        <td><?php echo $Matematika?></td>
                    </tr>

                    <tr>
                        <th align="left" style="padding-left:5px;">Dasar Komputer</th>
                        <td><?php echo $Daskom?></td>
                    </tr>

                    <tr>
                        <th align="left" style="padding-left:5px;">IPAS</th>
                        <td><?php echo $ipas?></td>
                    </tr>

                    <tr>
                        <th colspan="2" align="center">Status: <?php echo $status?></td>
                    </tr>

                    <tr>
                        <th colspan="2" align="center">Rata Rata: <?php echo $ratarata?></th>
                    </tr>

                    <tr>
                        <th colspan="2" align="center">KETERANGAN <br><div style="text-align:left;">
        <?php echo $karena ?>
    </div></th>
                    </tr>

                </table>
            </form>
</center>


</body>
</html>