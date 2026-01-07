const data = {
  labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Gray'],
  datasets: [{
      label: '# of Votes',
      data: [12, 19, 3, 5, 2, 3],
      backgroundColor: [
          'rgba(255, 0, 0, 0.7)',
          'rgba(0, 0, 255, 0.7)',
          'rgba(255, 255, 0, 0.7)',
          'rgba(0, 128, 0, 0.7)',
          'rgba(128, 0, 128, 0.7)',
          'rgba(128, 128, 128, 0.7)'
      ],
      borderColor: [
          'rgba(255, 0, 0, 1)',
          'rgba(0, 0, 255, 1)',
          'rgba(255, 255, 0, 1)',
          'rgba(0, 128, 0, 1)',
          'rgba(128, 0, 128, 1)',
          'rgba(128, 128, 128, 1)'
      ],
      borderWidth: 1
  }]
};

const ctx1 = document.getElementById('chart1').getContext('2d');
const chart1 = new Chart(ctx1, {
  type: 'pie',
  data: data,
});

const ctx2 = document.getElementById('chart2').getContext('2d');
const chart2 = new Chart(ctx2, {
  type: 'pie',
  data: data,
});

const ctx3 = document.getElementById('chart3').getContext('2d');
const chart3 = new Chart(ctx3, {
  type: 'pie',
  data: data,
});