import Chart from 'chart.js/auto';

/*
|--------------------------------------------------------------------------
| Between Pages Chart Theme
|--------------------------------------------------------------------------
*/

const colors = {
    cream: '#F8F5EF',
    beige: '#E8DFD1',
    mocha: '#8B7355',
    sage: '#829B87',
    rose: '#B77D8B',
    espresso: '#3E352D',
    muted: '#746A60',
    border: '#E5DDD2',
    gold: '#D4A85F',
    lavender: '#A69BB5',
    white: '#FFFFFF',
};

const palette = [
    colors.mocha,
    colors.sage,
    colors.rose,
    colors.gold,
    colors.lavender,
    colors.beige,
    colors.muted,
];

/*
|--------------------------------------------------------------------------
| Chart.js Global Configuration
|--------------------------------------------------------------------------
*/

Chart.defaults.font.family = 'Inter, sans-serif';
Chart.defaults.font.size = 12;
Chart.defaults.color = colors.muted;
Chart.defaults.borderColor = colors.border;

Chart.defaults.plugins.tooltip.backgroundColor = colors.espresso;
Chart.defaults.plugins.tooltip.titleColor = colors.white;
Chart.defaults.plugins.tooltip.bodyColor = colors.white;
Chart.defaults.plugins.tooltip.padding = 12;
Chart.defaults.plugins.tooltip.cornerRadius = 8;
Chart.defaults.plugins.tooltip.displayColors = true;

Chart.defaults.plugins.legend.labels.usePointStyle = true;
Chart.defaults.plugins.legend.labels.padding = 18;

/*
|--------------------------------------------------------------------------
| Currency Formatter
|--------------------------------------------------------------------------
*/

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(value);
};

/*
|--------------------------------------------------------------------------
| Common Chart Options
|--------------------------------------------------------------------------
*/

const baseOptions = () => ({
    responsive: true,
    maintainAspectRatio: false,

    animation: {
        duration: 700,
    },

    plugins: {
        legend: {
            display: false,
        },
    },
});

const integerScale = () => ({
    beginAtZero: true,

    ticks: {
        precision: 0,
    },

    grid: {
        color: colors.border,
    },

    border: {
        display: false,
    },
});

const categoryScale = () => ({
    grid: {
        display: false,
    },

    border: {
        display: false,
    },
});

/*
|--------------------------------------------------------------------------
| Chart Creation Helper
|--------------------------------------------------------------------------
*/

function createChart(id, configuration) {
    const canvas = document.getElementById(id);

    if (!canvas) {
        return;
    }

    const existingChart = Chart.getChart(canvas);

    if (existingChart) {
        existingChart.destroy();
    }

    return new Chart(canvas, configuration);
}

/*
|--------------------------------------------------------------------------
| Monthly Reading Activity
|--------------------------------------------------------------------------
*/

function createMonthlyReadingChart(dataset) {
    createChart('monthlyReadingChart', {
        type: 'bar',

        data: {
            labels: dataset.labels,

            datasets: [{
                label: 'Books Completed',
                data: dataset.data,
                backgroundColor: colors.sage,
                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 36,
            }],
        },

        options: {
            ...baseOptions(),

            scales: {
                x: categoryScale(),
                y: integerScale(),
            },

            plugins: {
                legend: {
                    display: false,
                },

                tooltip: {
                    callbacks: {
                        label(context) {
                            const value = context.parsed.y;

                            return `${value} ${value === 1 ? 'book' : 'books'} completed`;
                        },
                    },
                },
            },
        },
    });
}

/*
|--------------------------------------------------------------------------
| Reusable Doughnut Chart
|--------------------------------------------------------------------------
*/

function createDoughnutChart(id, dataset, chartColors, unit) {
    createChart(id, {
        type: 'doughnut',

        data: {
            labels: dataset.labels,

            datasets: [{
                data: dataset.data,
                backgroundColor: chartColors,
                borderColor: colors.white,
                borderWidth: 3,
                hoverOffset: 6,
            }],
        },

        options: {
            ...baseOptions(),

            cutout: '68%',

            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        boxWidth: 9,
                        padding: 14,
                    },
                },

                tooltip: {
                    callbacks: {
                        label(context) {
                            const value = Number(context.raw);

                            const total = context.dataset.data.reduce(
                                (sum, item) => sum + Number(item),
                                0
                            );

                            const percentage = total > 0
                                ? ((value / total) * 100).toFixed(1)
                                : '0.0';

                            return `${context.label}: ${value} ${unit} (${percentage}%)`;
                        },
                    },
                },
            },
        },
    });
}

/*
|--------------------------------------------------------------------------
| Reading Status Distribution
|--------------------------------------------------------------------------
*/

function createReadingStatusChart(dataset) {
    createDoughnutChart(
        'readingStatusChart',
        dataset,
        [
            colors.beige,
            colors.mocha,
            colors.sage,
            colors.gold,
            colors.rose,
        ],
        'titles'
    );
}

/*
|--------------------------------------------------------------------------
| Genre Distribution
|--------------------------------------------------------------------------
*/

function createGenreChart(dataset) {
    createChart('genreChart', {
        type: 'bar',

        data: {
            labels: dataset.labels,

            datasets: [{
                label: 'Book Titles',
                data: dataset.data,
                backgroundColor: colors.mocha,
                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 30,
            }],
        },

        options: {
            ...baseOptions(),

            indexAxis: 'y',

            scales: {
                x: integerScale(),
                y: categoryScale(),
            },

            plugins: {
                legend: {
                    display: false,
                },

                tooltip: {
                    callbacks: {
                        label(context) {
                            const value = context.parsed.x;

                            return `${value} ${value === 1 ? 'title' : 'titles'}`;
                        },
                    },
                },
            },
        },
    });
}

/*
|--------------------------------------------------------------------------
| Book Format Distribution
|--------------------------------------------------------------------------
*/

function createFormatChart(dataset) {
    createDoughnutChart(
        'formatChart',
        dataset,
        palette,
        'copies'
    );
}

/*
|--------------------------------------------------------------------------
| Rating Distribution
|--------------------------------------------------------------------------
*/

function createRatingChart(dataset) {
    createChart('ratingChart', {
        type: 'bar',

        data: {
            labels: dataset.labels,

            datasets: [{
                label: 'Rated Books',
                data: dataset.data,

                backgroundColor: [
                    colors.rose,
                    colors.beige,
                    colors.gold,
                    colors.mocha,
                    colors.sage,
                ],

                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 42,
            }],
        },

        options: {
            ...baseOptions(),

            scales: {
                x: categoryScale(),
                y: integerScale(),
            },

            plugins: {
                legend: {
                    display: false,
                },

                tooltip: {
                    callbacks: {
                        label(context) {
                            const value = context.parsed.y;

                            return `${value} rated ${value === 1 ? 'book' : 'books'}`;
                        },
                    },
                },
            },
        },
    });
}

/*
|--------------------------------------------------------------------------
| Monthly Book Spending
|--------------------------------------------------------------------------
*/

function createMonthlySpendingChart(dataset) {
    createChart('monthlySpendingChart', {
        type: 'line',

        data: {
            labels: dataset.labels,

            datasets: [{
                label: 'Book Spending',
                data: dataset.data,

                borderColor: colors.rose,
                backgroundColor: 'rgba(183, 125, 139, 0.15)',

                borderWidth: 2.5,
                fill: true,
                tension: 0.3,

                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: colors.rose,
                pointBorderColor: colors.white,
                pointBorderWidth: 2,
            }],
        },

        options: {
            ...baseOptions(),

            interaction: {
                mode: 'index',
                intersect: false,
            },

            scales: {
                x: categoryScale(),

                y: {
                    beginAtZero: true,

                    ticks: {
                        callback(value) {
                            return formatCurrency(value);
                        },
                    },

                    grid: {
                        color: colors.border,
                    },

                    border: {
                        display: false,
                    },
                },
            },

            plugins: {
                legend: {
                    display: false,
                },

                tooltip: {
                    callbacks: {
                        label(context) {
                            return `Spending: ${formatCurrency(context.parsed.y)}`;
                        },
                    },
                },
            },
        },
    });
}

/*
|--------------------------------------------------------------------------
| Acquisition Type Distribution
|--------------------------------------------------------------------------
*/

function createAcquisitionChart(dataset) {
    createDoughnutChart(
        'acquisitionChart',
        dataset,
        [
            colors.mocha,
            colors.rose,
            colors.sage,
            colors.gold,
            colors.lavender,
            colors.beige,
        ],
        'copies'
    );
}

/*
|--------------------------------------------------------------------------
| Initialize Statistics Charts
|--------------------------------------------------------------------------
*/

function initializeStatisticsCharts() {
    const dataElement = document.getElementById(
        'statistics-chart-data'
    );

    // Do nothing on pages without statistics charts.
    if (!dataElement) {
        return;
    }

    let chartData;

    try {
        chartData = JSON.parse(dataElement.textContent);
    } catch (error) {
        console.error(
            'Unable to load reading statistics:',
            error
        );

        return;
    }

    const chartDefinitions = [
        ['monthlyReading', createMonthlyReadingChart],
        ['readingStatus', createReadingStatusChart],
        ['genres', createGenreChart],
        ['formats', createFormatChart],
        ['ratings', createRatingChart],
        ['monthlySpending', createMonthlySpendingChart],
        ['acquisition', createAcquisitionChart],
    ];

    chartDefinitions.forEach(([key, initializeChart]) => {
        const dataset = chartData[key];

        if (
            dataset &&
            Array.isArray(dataset.labels) &&
            Array.isArray(dataset.data)
        ) {
            initializeChart(dataset);
        }
    });
}

/*
|--------------------------------------------------------------------------
| Initialize When the Page Is Ready
|--------------------------------------------------------------------------
*/

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initializeStatisticsCharts
    );
} else {
    initializeStatisticsCharts();
}