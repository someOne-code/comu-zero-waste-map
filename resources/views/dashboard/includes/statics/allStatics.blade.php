<script>

    //Hepsi
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('performanceChart').getContext('2d');
        const performanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Kağıt', 'Plastik', 'Cam', 'Metal', 'Organik', 'Dönüşemeyen','Toplam'],
                datasets: [{
                    label: 'Atık Miktarı (Ton)',
                    data: [
                        {{$istatistikler['toplamkagit']->toplam}},
                        {{$istatistikler['toplamplastik']->toplam}},
                        {{$istatistikler['toplamcam']->toplam}},
                        {{$istatistikler['toplammetal']->toplam}},
                        {{$istatistikler['toplamorganik']->toplam}},
                        {{$istatistikler['toplamdonusemeyen']->toplam}},
                        {{$istatistikler['toplam']->toplam}},
                    ],
                    backgroundColor: [
                        'rgba(30, 144, 255, 0.2)',
                        'rgba(255, 255, 0, 0.2)',
                        'rgba(0, 128, 0, 0.2)',
                        'rgba(105, 105, 105, 0.2)',
                        'rgba(165, 42, 42, 1)',
                        'rgba(0, 0, 0, 0.2)'
                    ],
                    borderColor: [
                        'rgba(30, 144, 255, 1)',
                        'rgba(255, 255, 0, 1)',
                        'rgba(0, 128, 0, 1)',
                        'rgba(105, 105, 105, 1)',
                        'rgba(165, 42, 42, 1)',
                        'rgba(0, 0, 0, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Geri Dönüşüme Kazandırılan Atık Toplamı'
                    }
                }
            }
        });
    });

    //Kağıt
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('priorityChartPaper').getContext('2d');
        const priorityChartPaper = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Toplam'],
                datasets: [{
                    label: 'Kağıt Atık (Ton)',
                    data: [{{$istatistikler['toplamkagit']->toplam}}],
                    backgroundColor: [
                        'rgba(30, 144, 255, 0.2)'

                    ],
                    borderColor: [
                        'rgba(30, 144, 255, 1)'

                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('priorityChartPlastic').getContext('2d');
        const priorityChartPlastic = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [ 'Toplam'],
                datasets: [{
                    label: 'Plastik Atık (Ton)',
                    data: [{{$istatistikler['toplamplastik']->toplam}}],
                    backgroundColor: [
                        'rgba(255, 255, 0, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 255, 0, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('priorityChartGlass').getContext('2d');
        const priorityChartGlass = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [ 'Toplam'],
                datasets: [{
                    label: 'Cam Atık (Ton)',
                    data: [{{$istatistikler['toplamcam']->toplam}}],
                    backgroundColor: [
                        'rgba(0, 128, 0, 0.2)'
                    ],
                    borderColor: [
                        'rgba(0, 128, 0, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('priorityChartMetal').getContext('2d');
        const priorityChartMetal = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [ 'Toplam'],
                datasets: [{
                    label: 'Metal Atık (Ton)',
                    data: [{{$istatistikler['toplammetal']->toplam}}],
                    backgroundColor: [
                        'rgba(105, 105, 105, 0.2)'
                    ],
                    borderColor: [
                        'rgba(105, 105, 105, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('priorityChartOrganic').getContext('2d');
        const priorityChartOrganic = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [ 'Toplam'],
                datasets: [{
                    label: 'Organik Atık (Ton)',
                    data: [{{$istatistikler['toplamorganik']->toplam}}],
                    backgroundColor: [
                        'rgba(165, 42, 42, 0.2)'
                    ],
                    borderColor: [
                        'rgba(165, 42, 42, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('priorityChartUTrans').getContext('2d');
        const priorityChartUTrans = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Toplam'],
                datasets: [{
                    label: 'Dönüşemeyen Atık (Ton)',
                    data: [{{$istatistikler['toplamdonusemeyen']->toplam}}],
                    backgroundColor: [
                        'rgba(0, 0, 0, 0.2)'
                    ],
                    borderColor: [
                        'rgba(0, 0, 0, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('distributionChart').getContext('2d');
        const distributionChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [ 'Toplam'],
                datasets: [
                    {
                        label: 'Toplam Atık Kutusu Sayısı',
                        data: [{{$istatistikler['sayilar']['wb']}}],
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Toplam Lokasyon Sayısı',
                        data: [{{$istatistikler['sayilar']['loc']}}],
                        type: 'bar',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        fill: false,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Atık Kutusu Sayısı'
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        },
                        title: {
                            display: true,
                            text: 'Lokasyon Sayısı'
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Toplam Lokasyon & Atık Kutusu Sayısı'
                    }
                }
            }
        });
    });



</script>

