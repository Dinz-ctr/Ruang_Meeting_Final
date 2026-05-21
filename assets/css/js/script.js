function filterData(tgl) {
    fetch('filter_booking.php?tanggal=' + tgl)
    .then(response => response.text())
    .then(data => { document.getElementById('tabel-booking').innerHTML = data; });
}