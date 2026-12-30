@extends('layouts.app')

@section('content')
<style>
    .placeholder-bar {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .bar {
        height: 20px;
        background-color: #A1A3A5;
        border-radius: 5px;
        animation: pulse 1.5s infinite ease-in-out;
    }

    @keyframes pulse {
        0% { opacity: 0.4; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }

    /* Keterangan dengan warna */
    .keterangan {
        font-size: 14px;
        padding: 5px;
        margin: 5px 0;
    }

    .darkgreen {
        background-color: #006400;
        color: white;
        border-radius: 5px;
    }

    .darkorange {
        background-color: #FF8C00;
        color: white;
        border-radius: 5px;
    }

    .darkred {
        background-color: #8B0000;
        color: white;
        border-radius: 5px;
    }

</style>
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="d-flex flex-wrap">
                        <div>
                            <h5 class="card-title">Peringkat SKPD Berdasarkan Realisasi Keuangan Dan Realisiasi Fisik</h5>
                            <p class="card-title-desc">Data Peringkat SKPD Berdasarkan Realisasi Keuangan Dan Realisiasi Fisik</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <span class="fw-bold">Tingkat Peringkat:</span><br>
                    <div class="btn-group mb-3" role="group" aria-label="Basic radio toggle button group">
                        <input type="radio" class="btn-check group-tingkat" name="group_tingkat" id="tingkat_skpd" autocomplete="off" value="skpd" checked>
                        <label class="btn btn-outline-primary" for="tingkat_skpd">Tingkat SKPD</label>
                      
                        <input type="radio" class="btn-check group-tingkat" name="group_tingkat" id="tingkat_asisten" autocomplete="off" value="asisten">
                        <label class="btn btn-outline-primary" for="tingkat_asisten">Tingkat Asisten</label>
                    </div>

                    <div id="petunjukDrilldown" class="alert alert-info py-2" style="display: none; font-size: 0.9em;">
                        <i class="fa fa-info-circle"></i> <strong>Petunjuk:</strong> Klik pada nama Asisten di daftar sebelah kiri atau pada batang grafik untuk melihat rincian Peringkat Perangkat Daerah (OPD) di bawah asisten tersebut.
                    </div>

                    <br>
                    <span class="fw-bold">Grup / Urutkan Berdasar:</span><br>
                    <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                        <input type="radio" class="btn-check group-by" name="group_order" id="real_keu" autocomplete="off" value="realkeu" checked>
                        <label class="btn btn-outline-success" for="real_keu">Realisasi Keuangan</label>
                      
                        <input type="radio" class="btn-check group-by" name="group_order" id="real_fisik" autocomplete="off" value="realfis">
                        <label class="btn btn-outline-success" for="real_fisik">Realisasi Fisik</label>
                    </div>
                </div>
                <div class="col-md-4" data-simplebar style="height: 850px;">
                    <div id="btnBackAsisten" style="display: none; margin-bottom: 10px;">
                        <button class="btn btn-sm btn-secondary" onclick="backToAsisten()">
                            <i class="fa fa-arrow-left"></i> Kembali ke Asisten
                        </button>
                    </div>
                    <ol class="list-group list-group-numbered">
                        
                    </ol>
                </div>
        
                <div class="col-md-8">
                    <div id="charPeringkat" style="height:850px;" data-echart-responsive="true"></div>
                    <div id="placeholderCharPeringkat"></div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-3">
                    <div class="keterangan darkgreen">
                        Nilai Realisasi (>= 80)
                    </div>
                    <div class="keterangan darkorange">
                        Nilai Realisasi (>= 50)
                    </div>
                    <div class="keterangan darkred">
                        Nilai Realisasi (< 50)
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div> 
@endsection

@section('scripts')
<script>

    $(function(){
        group_order = $('input[name=group_order]:checked').val();
        group_tingkat = $('input[name=group_tingkat]:checked').val();
        loadData(group_order, group_tingkat, currentAsisten)

        $('input.group-by, input.group-tingkat').on('change', function (e) {     
            group_order = $('input[name=group_order]:checked').val();       
            group_tingkat = $('input[name=group_tingkat]:checked').val();
            if (group_tingkat === 'skpd') {
                currentAsisten = null;
            }
            loadData(group_order, group_tingkat, currentAsisten)
        });
    })

    const setListPlaceholder = (loop) => {
        const listGroup = document.querySelector('.list-group');
        listGroup.innerHTML = ''; // Kosongkan listGroup sebelum menambahkan placeholder

        // Tentukan jumlah placeholder yang ingin ditampilkan
        const placeholderCount = loop;

        // Loop untuk menambahkan placeholder
        for (let i = 0; i < placeholderCount; i++) {
            listGroup.innerHTML += `
                <p class="placeholder-glow" style="height: 20px; background-color: #A1A3A5;">
                    <span class="placeholder col-8" style="height: 100%;"></span>
                </p>
            `;
        }
    };

    const setChartPlaceholder = () => {
        $('#charPeringkat').hide()
        const chartContainer = document.getElementById('placeholderCharPeringkat');
        chartContainer.innerHTML = `
            <div class="placeholder-bar">
                <div class="bar" style="width: 80%;"></div>
                <div class="bar" style="width: 60%;"></div>
                <div class="bar" style="width: 50%;"></div>
                <div class="bar" style="width: 70%;"></div>
                <div class="bar" style="width: 40%;"></div>
            </div>
        `;
    };

    let currentAsisten = null;

    loadData = function(type, tingkat, asisten = null){
        setListPlaceholder(5);
        setChartPlaceholder()

        $.ajax({
            url: "{{ route('eis.peringkat.data') }}",
            data: {
                type: type,
                tingkat: tingkat,
                asisten: asisten
            },
            success: function(result) {
                const listGroup = document.querySelector('.list-group');
                listGroup.innerHTML = '';

                const chartContainer = document.getElementById('placeholderCharPeringkat');
                chartContainer.innerHTML = '';
                $('#charPeringkat').show()

                if (asisten) {
                    $('#btnBackAsisten').show();
                } else {
                    $('#btnBackAsisten').hide();
                }

                if (tingkat === 'asisten' && !asisten) {
                    $('#petunjukDrilldown').show();
                } else {
                    $('#petunjukDrilldown').hide();
                }

                result.data.list.forEach((item) => {
                    let onClick = '';
                    let cursor = 'default';
                    let titleAttr = '';
                    if (tingkat === 'asisten' && !asisten) {
                        onClick = `onclick="drilldownAsisten('${item.uraiskpd}')"`;
                        cursor = 'pointer';
                        titleAttr = 'title="Klik untuk melihat detail OPD"';
                    }

                    const listItem = `
                        <li class="list-group-item d-flex justify-content-between align-items-start" style="cursor: ${cursor}" ${onClick} ${titleAttr}>
                            <div class="ms-2 me-auto w-100">
                                <div class="fw-bold">${item.uraiskpd}</div>
                            </div>
                            <span class="ms-3 fw-bold flex-shrink-0" style="color: ${item.color}">${numberFormat(item.persentase,2)}%</span>
                        </li>
                    `;
                    listGroup.insertAdjacentHTML('beforeend', listItem);
                });

                updateChart(result.data.chart, tingkat, asisten);
            },
            error: function() {
                document.querySelector('.list-group').innerHTML = `<p>Failed to load data</p>`;
                document.getElementById('charPeringkat').innerHTML = `<p>Failed to load chart</p>`;
            },
        });
    }

    function drilldownAsisten(asistenName) {
        currentAsisten = asistenName;
        group_order = $('input[name=group_order]:checked').val();
        loadData(group_order, 'asisten', asistenName);
    }

    function backToAsisten() {
        currentAsisten = null;
        group_order = $('input[name=group_order]:checked').val();
        loadData(group_order, 'asisten', null);
    }

    let updateChart = (chartData, tingkat, asisten) => {
        const chart = echarts.init(document.getElementById('charPeringkat'));
        const option = {
            title: {
                text: 'Peringkat SKPD Berdasarkan ' + chartData.name,
                left: 'center',
            },
            color: chartData.color,
            xAxis: {
                type: 'value',  // Menggunakan value sebagai tipe sumbu X
                axisLabel: {
                    formatter: '{value}',  // Format label sumbu X untuk menampilkan nilai
                    color: '#333', // Warna teks
                    fontSize: 12, // Ukuran font
                },
            },
            yAxis: {
                type: 'category',
                data: chartData.label,
            },
            tooltip: {
                trigger: 'axis',
                axisPointer: {
                    type: 'shadow',
                },
                formatter: function (params) {
                    var result = '';
                    params.forEach(function (item) {
                        result += item.name + '<br>' + item.marker + item.seriesName + ': ' + item.value.toFixed(2) + ' %<br>';
                    });
                    return result;
                }
            },
            series: [
                {
                    name: chartData.name,
                    data: chartData.value.map((val, idx) => ({
                        value: val,
                        itemStyle: {
                            color: chartData.color[idx], 
                        },
                    })),
                    type: 'bar',
                },
            ],
            grid: {
                left: '15%',
                right: '5%',
                bottom: '5%',
                top: '10%',
                containLabel: false,
            },
            dataZoom: [
                {
                    type: 'slider',
                    show: true,
                    yAxisIndex: [0],
                    start: 0,
                    end: 100,
                },
                {
                    type: 'inside',
                    yAxisIndex: [0],
                },
            ],
        };
        chart.setOption(option, true);

        chart.off('click');
        if (tingkat === 'asisten' && !asisten) {
            chart.on('click', function (params) {
                drilldownAsisten(params.name);
            });
        }

        const resizeChart = () => chart.resize();

        $(document).ready(resizeChart);
        $(window).on("resize", resizeChart);
        $(".sidebartoggler").on("click", resizeChart);
    };
</script>
@endsection