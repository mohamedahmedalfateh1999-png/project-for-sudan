/**
 * المنصة الوطنية لتتبع وربط المنتجات الزراعية
 * Chart.js Visualizations & Analytics Manager
 */

class AgriChartsManager {
    constructor() {
        this.charts = {};
    }

    destroyChart(key) {
        if (this.charts[key]) {
            this.charts[key].destroy();
            delete this.charts[key];
        }
    }

    // Ministry Dashboard Charts
    initMinistryCharts(stats) {
        // Chart 1: Production by State
        this.destroyChart('stateProduction');
        const stateCanvas = document.getElementById('chart-state-production');
        if (stateCanvas && stats.regional_production) {
            const labels = Object.keys(stats.regional_production);
            const data = Object.values(stats.regional_production);

            this.charts['stateProduction'] = new Chart(stateCanvas, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'إجمالي المحاصيل (بالطن)',
                        data: data,
                        backgroundColor: 'rgba(16, 185, 129, 0.75)',
                        borderColor: '#059669',
                        borderWidth: 2,
                        borderRadius: 8,
                        hoverBackgroundColor: '#059669'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            rtl: true,
                            callbacks: {
                                label: (ctx) => ` ${ctx.formattedValue} طن متوفر`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Chart 2: Stock by Crop Category
        this.destroyChart('categoryStock');
        const catCanvas = document.getElementById('chart-category-stock');
        if (catCanvas && stats.category_stock) {
            const labels = Object.keys(stats.category_stock);
            const data = Object.values(stats.category_stock);

            this.charts['categoryStock'] = new Chart(catCanvas, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: [
                            '#10b981', // Emerald
                            '#d97706', // Gold/Amber
                            '#0284c7', // Sky blue
                            '#16a34a', // Green
                            '#8b5cf6', // Purple
                            '#f59e0b'  // Yellow
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            rtl: true,
                            labels: {
                                padding: 15,
                                font: { family: 'Tajawal, sans-serif' }
                            }
                        },
                        tooltip: {
                            rtl: true,
                            callbacks: {
                                label: (ctx) => ` ${ctx.label}: ${ctx.formattedValue} طن`
                            }
                        }
                    },
                    cutout: '65%'
                }
            });
        }
    }

    // Price Trends Interactive Chart
    initPriceTrendsChart(historyData, selectedCrop = 'all') {
        this.destroyChart('priceTrends');
        const canvas = document.getElementById('chart-price-trends');
        if (!canvas || !historyData) return;

        let datasets = [];

        if (selectedCrop === 'all' || selectedCrop === 'sesame') {
            datasets.push({
                label: 'السمسم الأبيض (طن)',
                data: historyData.sesame,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: selectedCrop === 'sesame'
            });
        }
        if (selectedCrop === 'all' || selectedCrop === 'gum') {
            datasets.push({
                label: 'الصمغ العربي الهشاب (طن)',
                data: historyData.gum,
                borderColor: '#d97706',
                backgroundColor: 'rgba(217, 119, 6, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: selectedCrop === 'gum'
            });
        }
        if (selectedCrop === 'all' || selectedCrop === 'peanuts') {
            datasets.push({
                label: 'الفول السوداني النقاوي (طن)',
                data: historyData.peanuts,
                borderColor: '#8b5cf6',
                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: selectedCrop === 'peanuts'
            });
        }
        if (selectedCrop === 'all' || selectedCrop === 'wheat') {
            datasets.push({
                label: 'القمح الصلب (طن)',
                data: historyData.wheat,
                borderColor: '#0284c7',
                backgroundColor: 'rgba(2, 132, 199, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: selectedCrop === 'wheat'
            });
        }
        if (selectedCrop === 'all' || selectedCrop === 'sorghum') {
            datasets.push({
                label: 'الذرة الرفيعة (طن)',
                data: historyData.sorghum,
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: selectedCrop === 'sorghum'
            });
        }

        this.charts['priceTrends'] = new Chart(canvas, {
            type: 'line',
            data: {
                labels: historyData.months,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'top',
                        rtl: true,
                        labels: {
                            padding: 15,
                            font: { family: 'Tajawal, sans-serif' }
                        }
                    },
                    tooltip: {
                        rtl: true,
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: ${ctx.formattedValue} ج.س`
                        }
                    }
                },
                scales: {
                    y: {
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: {
                            callback: (val) => `${val} ج.س`
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
}

window.agriCharts = new AgriChartsManager();
