
// Theme Toggle
const themeToggle = document.getElementById('themeToggle');
const themeIcon = themeToggle.querySelector('i');

function setTheme(isDark) {
    document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
    themeIcon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
    localStorage.setItem('dashboard-theme', isDark ? 'dark' : 'light');
}

const savedTheme = localStorage.getItem('dashboard-theme');
if (savedTheme) {
    setTheme(savedTheme === 'dark');
} else {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    setTheme(prefersDark);
}

// Função para alternar o tema
themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-bs-theme');
    setTheme(currentTheme !== 'dark');
});


// Elementos
const sidebarToggle = document.getElementById('sidebarToggle'); // Botão para telas maiores
const mobileToggle = document.getElementById('mobileToggle'); // Botão para telas menores
const sidebar = document.getElementById('sidebar'); // Menu lateral
const content = document.getElementById('content'); // Conteúdo principal

// Função para alternar o menu em telas maiores
sidebarToggle.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    content.classList.toggle('expanded');
    localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
});

// Função para alternar o menu em telas menores
mobileToggle.addEventListener('click', () => {
    sidebar.classList.toggle('show');
});

// Verifica o estado do menu ao carregar a página
document.addEventListener('DOMContentLoaded', () => {
    const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
    if (isCollapsed) {
        sidebar.classList.add('collapsed');
        content.classList.add('expanded');
    }
});

// Mobile sidebar toggle
const mediaQuery = window.matchMedia('(max-width: 991.98px)');
function handleMediaChange(e) {
    if (e.matches) {
        // Em telas menores
        sidebar.classList.remove('collapsed');
        content.classList.remove('expanded');
        sidebar.classList.add('mobile');
    } else {
        // Em telas maiores
        sidebar.classList.remove('mobile');
        const sidebarCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
        if (sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            content.classList.add('expanded');
        }
    }
}

// Verifica o estado inicial da mídia
handleMediaChange(mediaQuery);

// Adiciona um listener para mudanças no tamanho da tela
mediaQuery.addEventListener('change', handleMediaChange);

// Charts Initialization
document.addEventListener('DOMContentLoaded', function () {
    // Helper functions for chart colors and borders
    function getChartColors(count) {
        const colors = [
            'rgba(13, 110, 253, 0.8)',
            'rgba(102, 16, 242, 0.8)',
            'rgba(111, 66, 193, 0.8)',
            'rgba(214, 51, 132, 0.8)',
            'rgba(220, 53, 69, 0.8)',
            'rgba(253, 126, 20, 0.8)',
            'rgba(255, 193, 7, 0.8)',
            'rgba(25, 135, 84, 0.8)'
        ];
        return colors.slice(0, count);
    }

    function getChartBorders(count) {
        const borders = [
            'rgba(13, 110, 253, 1)',
            'rgba(102, 16, 242, 1)',
            'rgba(111, 66, 193, 1)',
            'rgba(214, 51, 132, 1)',
            'rgba(220, 53, 69, 1)',
            'rgba(253, 126, 20, 1)',
            'rgba(255, 193, 7, 1)',
            'rgba(25, 135, 84, 1)'
        ];
        return borders.slice(0, count);
    }

    // Sales Trend Chart
    const salesTrendCtx = document.getElementById('salesTrendChart');
    if (salesTrendCtx) {
        const salesTrendChart = new Chart(salesTrendCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Vendas 2025',
                    data: [18500, 21200, 19800, 22400, 24600, 23100],
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 2,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

    // Brands Chart
    const brandsCtx = document.getElementById('brandsChart');
    if (brandsCtx) {
        const brandsChart = new Chart(brandsCtx.getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Volkswagen', 'Fiat', 'Chevrolet', 'Hyundai', 'Toyota'],
                datasets: [{
                    data: [30, 25, 20, 15, 10],
                    backgroundColor: getChartColors(5),
                    borderColor: getChartBorders(5),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12
                        }
                    }
                }
            }
        });
    }

    // Vehicles Chart
    const vehiclesCtx = document.getElementById('vehiclesChart');
    if (vehiclesCtx) {
        const vehiclesChart = new Chart(vehiclesCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Gol', 'Onix', 'HB20', 'Uno', 'Ka'],
                datasets: [{
                    label: 'Unidades Vendidas',
                    data: [12, 10, 8, 7, 6],
                    backgroundColor: getChartColors(5),
                    borderColor: getChartBorders(5),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { beginAtZero: true, grid: { drawBorder: false } },
                    y: { grid: { display: false } }
                }
            }
        });

        // Add interactivity to period buttons
        const periodButtons = document.querySelectorAll('.btn-group button[data-period]');
        periodButtons.forEach(button => {
            button.addEventListener('click', function () {
                periodButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                const period = this.getAttribute('data-period');
                let newData;
                switch (period) {
                    case 'daily': newData = [12, 10, 8, 7, 6]; break;
                    case 'weekly': newData = [35, 28, 25, 22, 18]; break;
                    case 'monthly': newData = [120, 95, 85, 75, 60]; break;
                    default: newData = [12, 10, 8, 7, 6];
                }
                vehiclesChart.data.datasets[0].data = newData;
                vehiclesChart.update();
            });
        });
    }

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
        const categoryChart = new Chart(categoryCtx.getContext('2d'), {
            type: 'radar',
            data: {
                labels: ['Sedan', 'SUV', 'Hatch', 'Pickup', 'Utilitário'],
                datasets: [{
                    label: 'Vendas por Categoria',
                    data: [65, 85, 70, 60, 40],
                    backgroundColor: 'rgba(13, 110, 253, 0.2)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(13, 110, 253, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        angleLines: { color: 'rgba(200, 200, 200, 0.3)' },
                        grid: { color: 'rgba(200, 200, 200, 0.3)' },
                        pointLabels: { font: { size: 12 } },
                        ticks: { backdropColor: 'transparent' }
                    }
                }
            }
        });

        // Add interactivity to category dropdown
        const categoryDropdown = document.getElementById('categoryDropdown');
        const categoryDropdownItems = document.querySelectorAll('[aria-labelledby="categoryDropdown"] .dropdown-item');
        categoryDropdownItems.forEach(item => {
            item.addEventListener('click', function (e) {
                e.preventDefault();
                categoryDropdown.textContent = this.textContent;
                let newData;
                switch (this.textContent) {
                    case 'Sedan': newData = [90, 55, 40, 30, 20]; break;
                    case 'SUV': newData = [50, 95, 60, 80, 30]; break;
                    case 'Hatch': newData = [75, 65, 90, 40, 35]; break;
                    case 'Pickup': newData = [40, 75, 55, 90, 60]; break;
                    default: newData = [65, 85, 70, 60, 40];
                }
                categoryChart.data.datasets[0].data = newData;
                categoryChart.update();
            });
        });
    }
     // Employee Performance Chart (for modal)
const employeePerformanceCtx = document.getElementById('employeePerformanceChart')?.getContext('2d');
if (employeePerformanceCtx) {
const employeePerformanceChart = new Chart(employeePerformanceCtx, {
type: 'line',
data: {
    labels: ['01/03', '05/03', '10/03', '15/03', '20/03', '25/03', '30/03'],
    datasets: [{
        label: 'Vendas Diárias',
        data: [1, 2, 1, 3, 2, 4, 2],
        backgroundColor: 'rgba(13, 110, 253, 0.1)',
        borderColor: 'rgba(13, 110, 253, 1)',
        borderWidth: 2,
        tension: 0.3,
        pointBackgroundColor: 'rgba(13, 110, 253, 1)'
    }]
},
options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                drawBorder: false
            },
            ticks: {
                stepSize: 1
            }
        },
        x: {
            grid: {
                display: false
            }
        }
    }
}
});
}
// Client Spending Chart (for modal)
const clientSpendingCtx = document.getElementById('clientSpendingChart')?.getContext('2d');
if (clientSpendingCtx) {
const clientSpendingChart = new Chart(clientSpendingCtx, {
type: 'bar',
data: {
    labels: ['2024-T1', '2024-T2', '2024-T3', '2024-T4', '2025-T1'],
    datasets: [{
        label: 'Gastos por Trimestre (R$)',
        data: [35000, 0, 38000, 92000, 85000],
        backgroundColor: 'rgba(25, 135, 84, 0.2)',
        borderColor: 'rgba(25, 135, 84, 1)',
        borderWidth: 1
    }]
},
options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                drawBorder: false
            }
        },
        x: {
            grid: {
                display: false
            }
        }
    }
}
});
}
    // Customer Growth Chart
    const customerGrowthCtx = document.getElementById('customerGrowthChart');
    if (customerGrowthCtx) {
        const customerGrowthChart = new Chart(customerGrowthCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                datasets: [{
                    label: 'Novos Clientes',
                    data: [420, 385, 450, 475, 520, 510, 540, 580, 560, 610, 645, 670],
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: 'rgba(25, 135, 84, 1)',
                    pointRadius: 5,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { drawBorder: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
// Adicionando interatividade aos botões de período do gráfico de veículos
const periodButtons = document.querySelectorAll('.btn-group button[data-period]');
periodButtons.forEach(button => {
button.addEventListener('click', function() {
// Remove active class from all buttons
periodButtons.forEach(btn => btn.classList.remove('active'));

// Add active class to clicked button
this.classList.add('active');

// Get the period
const period = this.getAttribute('data-period');

// Update chart data based on period
let newData;
switch(period) {
    case 'daily':
        newData = [12, 10, 8, 7, 6];
        break;
    case 'weekly':
        newData = [35, 28, 25, 22, 18];
        break;
    case 'monthly':
        newData = [120, 95, 85, 75, 60];
        break;
    default:
        newData = [12, 10, 8, 7, 6];
}

// Update chart
vehiclesChart.data.datasets[0].data = newData;
vehiclesChart.update();
});
});

// Adicionando interatividade ao dropdown de categorias
const categoryDropdown = document.getElementById('categoryDropdown');
const categoryDropdownItems = document.querySelectorAll('[aria-labelledby="categoryDropdown"] .dropdown-item');

categoryDropdownItems.forEach(item => {
item.addEventListener('click', function(e) {
e.preventDefault();

// Update dropdown button text
categoryDropdown.textContent = this.textContent;

// Update chart data based on category
let newData;
switch(this.textContent) {
    case 'Sedan':
        newData = [90, 55, 40, 30, 20];
        break;
    case 'SUV':
        newData = [50, 95, 60, 80, 30];
        break;
    case 'Hatch':
        newData = [75, 65, 90, 40, 35];
        break;
    case 'Pickup':
        newData = [40, 75, 55, 90, 60];
        break;
    default:
        newData = [65, 85, 70, 60, 40];
}

// Update chart
categoryChart.data.datasets[0].data = newData;
categoryChart.update();
});
});

// Adicionar interatividade ao botão de exportação
document.querySelector('button.btn-primary:has(.fa-download)').addEventListener('click', function() {
alert('Exportando relatório em PDF...');
// Aqui iria a lógica real de exportação
});

// Adicionar tooltips para melhorar a experiência do usuário
const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
return new bootstrap.Tooltip(tooltipTriggerEl);
});

// Adicionar animação de carregamento para os gráficos
function animateValue(obj, start, end, duration) {
let startTimestamp = null;
const step = (timestamp) => {
if (!startTimestamp) startTimestamp = timestamp;
const progress = Math.min((timestamp - startTimestamp) / duration, 1);
obj.innerHTML = Math.floor(progress * (end - start) + start);
if (progress < 1) {
    window.requestAnimationFrame(step);
}
};
window.requestAnimationFrame(step);
}

// Animar os números dos cards
document.querySelectorAll('.card h3').forEach(el => {
const value = parseInt(el.textContent);
if (!isNaN(value)) {
el.textContent = '0';
animateValue(el, 0, value, 1500);
}
});

