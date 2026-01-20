<?php
if($_POST) {
    $nama = $_POST['namama'];
    $nisn = $_POST['nisn'];
    if (strlen($nisn) !=10) {
       echo "<center><strong> NISN HARUS 10 DIGIT! </strong></center>";
       exit;
        
    }   $indo = $_POST ['bindo'];
        $ing = $_POST ['bing'];
        $mat = $_POST ['mat'];
        $ipas = $_POST ['ipas'];
        $pplg = $_POST ['kom'];

        $rata_rata = ($indo + $ing + $mat + $ipas + $pplg) / 5;

        if (
            $indo >= 73 &&
            $ing >= 73 &&
            $mat >= 70 &&
            $ipas >= 75 &&
            $pplg >= 75 &&
            $rata_rata > 75
        ) {
            $status = "LULUS!!";
            $status_color = "#ebd9fc";
        } else {
            $status = "TIDAK LULUS!";
            $status_color = "#ffd9b3";
        }
       echo "<body bgcolor='fff0f5'>";
       echo "<h2 style='color :rgb(202, 95, 131)' align='center'>HASIL LAPORAN NILAI</h2>";
       echo "<table width='450' align='center' cellpadding='6'>";
       echo "<tr>
              <td width='150'><strong> Nama </strong></td>
              <td>: <strong>$nama</strong></td>
             </tr>";
       echo  "<tr>
              <td><strong>NISN</strong></td>
              <td>: <strong>$nisn</strong></td>
              </tr>";
       echo "</table><br>";
       echo "</center>";

       echo "<table border='1' cellpadding='8' width='450' align='center'>";
       echo "<tr bgcolor='#f6c1d8'>
               <th> Mata Pelajaran </th>
               <th> Nilai </th>
               </tr>";
       echo "<tr bgcolor='#fffff0'>
               <td> Bahasa Indonesia </td>
               <td> $indo </td>
               </tr>";
       echo "<tr bgcolor='#fffff0'>
              <td> Bahasa Inggris </td>
              <td> $ing </td>
              </tr>";
       echo "<tr bgcolor='#fffff0'>
              <td> Matematika </td>
              <td> $mat </td>
              </tr>";
       echo "<tr bgcolor='#fffff0'>
              <td> IPAS </td>
              <td> $ipas </td>
              </tr>";
       echo "<tr bgcolor='#fffff0'>
              <td> Dasar PPLG </td>
              <td> $pplg </td>
              </tr>";
       echo "<tr>
              <td bgcolor='#f2e1e7'> Rata-rata </td>
              <td bgcolor='#fffff0'> $rata_rata </td>
              </tr>";
       echo "<tr bgcolor='$status_color'>
              <td bgcolor='#f2e1e7'> Status </td>
              <td align='center'><strong> $status </strong></td>
              </tr>";
       echo "</table>";
       echo "</body>";
    
}
?>