<?php
if (extension_loaded('snmp')) {
    echo "✅ Ekstensi SNMP sudah aktif!";
    echo "<br>";
    echo "Fungsi snmp2_get tersedia: " . (function_exists('snmp2_get') ? "Ya ✅" : "Tidak ❌");
} else {
    echo "❌ Ekstensi SNMP belum aktif.";
}
?>