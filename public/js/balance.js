document.addEventListener("DOMContentLoaded", () => {
  const colors = ["#e76f51", "#f4a261", "#e9c46a", "#2a9d8f", "#52796f", "#2f3e46", "#e07a5f"];

  const renderChart = (id, labels, values) => {
    const canvas = document.getElementById(id);
    if (!canvas || !labels.length) {
      return;
    }

    new Chart(canvas, {
      type: "doughnut",
      data: {
        labels,
        datasets: [{
          data: values,
          backgroundColor: labels.map((_, index) => colors[index % colors.length]),
          borderWidth: 2,
          borderColor: "#ffffff"
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { position: "bottom" }
        },
        cutout: "62%"
      }
    });
  };

  renderChart("incomeChart", incomeChartLabels, incomeChartData);
  renderChart("expenseChart", expenseChartLabels, expenseChartData);
});
