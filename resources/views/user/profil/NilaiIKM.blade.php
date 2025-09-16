<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai IKM</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/NilaiIKM.css') }}">
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
</head>
<body>
@include('layouts.navbar')

<section class="nilaiIKM-section">
    <div class="judul-wrapper">
        <span class="garis"></span>
        <h2 class="judul">NILAI IKM</h2>
        <span class="garis"></span>
    </div>

    <div class="content-wrapper">
        <div class="chart-container">
            <div id="ikmChart" 
                 data-tahun="{{ $ikm->pluck('tahun')->implode(',') }}"
                 data-nilai="{{ $ikm->pluck('nilai')->implode(',') }}"
                 style="width:100%; height:400px;">
            </div>

            <div class="button-container">
                <a href="https://siprimabersih.cimahikota.go.id/skor-survey-kepuasan-masyarakat/tables" class="ikm-button" target="_blank">
                    <i class="fas fa-poll"></i> Survei Kepuasan Masyarakat
                </a>
                <a href="https://siprimabersih.cimahikota.go.id/indeks-penilaian-korupsi" class="ikm-button" target="_blank">
                    <i class="fas fa-shield-alt"></i> Survei Persepsi Anti Korupsi
                </a>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chartDiv = document.getElementById('ikmChart');
    
    // Ambil data dari data attributes dan convert ke array
    const tahunString = chartDiv.dataset.tahun || '';
    const nilaiString = chartDiv.dataset.nilai || '';
    
    const ikmTahun = tahunString.split(',').filter(item => item.trim() !== '');
    const ikmNilai = nilaiString.split(',').filter(item => item.trim() !== '').map(Number);
    
    if (ikmTahun.length === 0 || ikmNilai.length === 0) {
        chartDiv.innerHTML = '<p style="text-align: center; padding: 50px;">Data IKM tidak tersedia</p>';
        return;
    }
    
    Highcharts.chart('ikmChart', {
        chart: { 
            type: 'column',
            backgroundColor: '#f8f9fa'
        },
        title: { 
            text: 'Nilai Indeks Kepuasan Masyarakat',
            style: {
                fontSize: '18px',
                fontWeight: 'bold',
                color: '#003366'
            }
        },
        xAxis: { 
            categories: ikmTahun, 
            title: { 
                text: 'Tahun',
                style: { fontWeight: 'bold', color: '#003366' }
            },
            labels: { style: { color: '#003366' } }
        },
        yAxis: { 
            min: 0,
            max: 100,
            title: { 
                text: 'Nilai IKM (%)',
                style: { fontWeight: 'bold', color: '#003366' }
            },
            labels: { style: { color: '#003366' } },
            plotLines: [{
                color: '#ff6b6b',
                width: 2,
                value: 75,
                dashStyle: 'dash',
                label: {
                    text: 'Target (75%)',
                    align: 'right',
                    style: { color: '#ff6b6b' }
                }
            }]
        },
        tooltip: {
            pointFormat: 'Nilai IKM: <b>{point.y}%</b>'
        },
        plotOptions: {
            column: {
                dataLabels: {
                    enabled: true,
                    format: '{y}%',
                    style: { color: '#003366', fontWeight: 'bold' }
                }
            }
        },
        series: [{
            name: 'Nilai IKM',
            data: ikmNilai,
            color: '#003366'
        }],
        credits: { enabled: false }
    });
});
</script>


@include('layouts.footer')
</body>
</html>