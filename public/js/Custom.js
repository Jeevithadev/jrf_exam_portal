document.getElementById("toggleSidebar").addEventListener("click", function () {
    document.getElementById("sidebar").classList.toggle("collapsed");
    document.querySelector(".main-content").classList.toggle("ms-0");
});

// Chart.js Dashboard Chart
const ctx = document.getElementById('dashboardChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        datasets: [{
            label: 'Revenue ($)',
            data: [12000, 15000, 18000, 20000, 22000],
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    }
});
