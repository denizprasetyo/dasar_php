<?php
function bulanKelahiran ($namaBulan){
    echo "Bulan lahir anda: ";
    $bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
    echo "<select name='namaBulan'>";
    for($i=0; $i<=11; $i++){
        echo "<option value='$hari[$i]'>$bulan[$i]</option>";
    }
    echo "</select>";

    
    
}
bulanKelahiran ("namaBulan");
?>