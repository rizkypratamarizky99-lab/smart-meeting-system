document.addEventListener('DOMContentLoaded', function() {
    const filterTanggalInput = document.getElementById('filterTanggal');
    
    
    if (filterTanggalInput) {
        filterTanggalInput.addEventListener('change', function() {
            const tanggalTerpilih = this.value;
            const barisData = document.querySelectorAll('.booking-row');
            const rowPencarianKosong = document.getElementById('rowPencarianKosong');
            const rowKosongAwal = document.getElementById('rowKosong');
            
            let adaDataCocok = false;
            let nomorBaru = 1;

            
            if (tanggalTerpilih === "") {
                barisData.forEach(row => {
                    row.style.display = "";
                    row.cells[0].innerText = nomorBaru++;
                });
                if (rowPencarianKosong) rowPencarianKosong.style.display = "none";
                return;
            }

            
            barisData.forEach(row => {
                const tanggalRapatRow = row.getAttribute('data-tanggal');
                
                if (tanggalRapatRow === tanggalTerpilih) {
                    row.style.display = ""; 
                    row.cells[0].innerText = nomorBaru++; 
                    adaDataCocok = true;
                } else {
                    row.style.display = "none"; 
                }
            });

            
            if (!adaDataCocok) {
                if (rowPencarianKosong) rowPencarianKosong.style.display = "";
                if (rowKosongAwal) rowKosongAwal.style.display = "none";
            } else {
                if (rowPencarianKosong) rowPencarianKosong.style.display = "none";
            }
        });
    }
});