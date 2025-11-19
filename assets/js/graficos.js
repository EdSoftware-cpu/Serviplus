function crearGrafico(idCanvas, tipo) {
  fetch(`Controllers/controladorGraficos.php?tipo=${tipo}`)
    .then(response => response.json())
    .then(data => {
      const ctx = document.getElementById(idCanvas).getContext('2d');
      const valores = data.counts.map(Number); 
      const maxValue = Math.max(...valores);

      new Chart(ctx, {
        type: "bar",
        data: {
          labels: data.labels,
          datasets: [{
            label: "Número de Empleados",
            data: valores,
            backgroundColor: "rgba(34, 139, 34, 0.6)",
            borderColor: "rgba(34, 139, 34, 1)",
            borderWidth: 1,
          }],
        },
        options: {
          responsive: true,
          scales: {
            y: {
              beginAtZero: true,
              suggestedMax: maxValue + 1,
              ticks: { stepSize: 1 },
            },
          },
        },
      });
    })
    .catch(error => console.error("Error al obtener los datos:", error));
}

document.addEventListener('DOMContentLoaded', function() {
  crearGrafico('graficosDepartamento', 'areas');
  crearGrafico('graficoCargo', 'cargos');
});
