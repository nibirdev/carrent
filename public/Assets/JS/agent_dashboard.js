// SIDEBAR TOGGLE

let sidebarOpen = false;
const sidebar = document.getElementById('sidebar');

function openSidebar() {
  if (!sidebarOpen) {
    sidebar.classList.add('sidebar-responsive');
    sidebarOpen = true;
  }
}

function closeSidebar() {
  if (sidebarOpen) {
    sidebar.classList.remove('sidebar-responsive');
    sidebarOpen = false;
  }
}

// ---------- CHARTS ----------

// BAR CHART
document.addEventListener('DOMContentLoaded', function () {

    const barChartOptions = {
        series: [{
            data: window.brandCounts, // dynamic counts from Blade
            name: 'Rent Count'
        }],
        chart: {
            type: 'bar',
            height: 350,
            background: 'transparent',
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                distributed: true,
                borderRadius: 4,
                horizontal: false,
                columnWidth: '40%',
            },
        },
        xaxis: {
            categories: window.brandLabels, // dynamic brands
            labels: {
                style: { colors: '#f5f7ff' }
            },
            axisBorder: { color: '#55596e' },
            axisTicks: { color: '#55596e' }
        },
        yaxis: {
            title: { text: 'Rent Count', style: { color: '#f5f7ff' } },
            labels: { style: { colors: '#f5f7ff' } },
        },
        colors: ['#2962ff', '#d50000', '#2e7d32', '#ff6d00', '#583cb3'],
        tooltip: { theme: 'dark', shared: true, intersect: false },
        dataLabels: { enabled: false },
        fill: { opacity: 1 },
        legend: { labels: { colors: '#f5f7ff' }, show: true, position: 'top' },
        stroke: { show: true, width: 2, colors: ['transparent'] },
        grid: { borderColor: '#55596e' }
    };

    const barChart = new ApexCharts(document.querySelector("#bar-chart"), barChartOptions);
    barChart.render();

});




// AREA CHART
// ===== Monthly Rentals Chart =====
document.addEventListener('DOMContentLoaded', function () {

    const monthlyChartOptions = {
        series: [
            {
                name: 'Rentals',
                data: window.monthRentCounts // dynamic counts
            }
        ],
        chart: {
            type: 'area',
            background: 'transparent',
            height: 350,
            stacked: false,
            toolbar: { show: false }
        },
        colors: ['#00ab57'],
        labels: window.monthLabels, // dynamic months
        dataLabels: { enabled: false },
        fill: {
            gradient: {
                opacityFrom: 0.4,
                opacityTo: 0.1,
                shadeIntensity: 1,
                stops: [0, 100],
                type: 'vertical'
            },
            type: 'gradient'
        },
        grid: {
            borderColor: '#55596e',
            yaxis: { lines: { show: true } },
            xaxis: { lines: { show: true } }
        },
        legend: {
            labels: { colors: '#f5f7ff' },
            show: true,
            position: 'top'
        },
        markers: {
            size: 6,
            strokeColors: '#1b2635',
            strokeWidth: 3
        },
        stroke: { curve: 'smooth' },
        xaxis: {
            categories: window.monthLabels,
            axisBorder: { color: '#55596e', show: true },
            axisTicks: { color: '#55596e', show: true },
            labels: {
                offsetY: 5,
                style: { colors: '#f5f7ff' }
            }
        },
        yaxis: {
            title: {
                text: 'Number of Rentals',
                style: { color: '#f5f7ff' }
            },
            labels: {
                style: { colors: ['#f5f7ff'] }
            }
        },
        tooltip: {
            shared: true,
            intersect: false,
            theme: 'dark'
        }
    };

    const monthlyChart = new ApexCharts(
        document.querySelector('#area-chart'),
        monthlyChartOptions
    );

    monthlyChart.render();

});

