document.addEventListener('DOMContentLoaded', function () {
    var ctxPerformance = document.getElementById('performanceChart').getContext('2d');
    var performanceChart = new Chart(ctxPerformance, {
      type: 'bubble',
      data: {
        datasets: [
          {
            label: 'Kırmızı Atık',
            data: [
              { x: 100, y: 200, r: 50 }
            ],
            backgroundColor: 'rgba(255, 0, 0, 0.5)'
          },
          {
            label: 'Sarı Atık',
            data: [
              { x: 300, y: 400, r: 25 }
            ],
            backgroundColor: 'rgba(255, 255, 0, 0.5)'
          },
          {
            label: 'Mavi Atık',
            data: [
              { x: 400, y: 300, r: 35 }
            ],
            backgroundColor: 'rgba(0, 0, 255, 0.5)'
          },
          {
            label: 'Yeşil Atık',
            data: [
              { x: 200, y: 500, r: 45 }
            ],
            backgroundColor: 'rgba(0, 255, 0, 0.5)'
          }
        ]
      },
      options: {
        scales: {
          x: {
            beginAtZero: true
          },
          y: {
            beginAtZero: true
          }
        }
      }
    });
  
    var ctxPriority = document.getElementById('priorityChart').getContext('2d');
    var priorityChart = new Chart(ctxPriority, {
      type: 'horizontalBar',
      data: {
        labels: ['Kırmızı Atık', 'Sarı Atık', 'Mavi Atık', 'Yeşil Atık'],
        datasets: [{
          label: 'Kullanım Önceliği',
          data: [45, 75, 90, 65],
          backgroundColor: ['red', 'yellow', 'blue', 'green']
        }]
      },
      options: {
        scales: {
          x: {
            beginAtZero: true
          }
        }
      }
    });
  
    var ctxUsageIncrease = document.getElementById('usageIncreaseChart').getContext('2d');
    var usageIncreaseChart = new Chart(ctxUsageIncrease, {
      type: 'line',
      data: {
        labels: ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'],
        datasets: [{
          label: 'Kullanım Artışı',
          data: [1200, 1500, 1300, 1700, 1600, 1900, 2200, 2000, 2400, 2600, 2800, 3000],
          borderColor: 'green',
          fill: false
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
  
    var ctxDistribution = document.getElementById('distributionChart').getContext('2d');
    var distributionChart = new Chart(ctxDistribution, {
      type: 'doughnut',
      data: {
        labels: ['Cam Atık Kutusu', 'Plastik Atık Kutusu', 'Metal Atık Kutusu', 'Kağıt Atık Kutusu'],
        datasets: [{
          label: 'Atık Kutusu Dağılımı',
          data: [876, 320, 988, 988],
          backgroundColor: ['red', 'yellow', 'blue', 'green']
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'top',
          }
        }
      }
    });
  });
 