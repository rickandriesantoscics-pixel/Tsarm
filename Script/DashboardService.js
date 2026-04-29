var categoryCanvas = document.getElementById("chartCategoryPopularity");
new Chart(categoryCanvas, {
    type: "doughnut",
    data: {
        labels: window.categoryPopularityData.labels,
        datasets: [{
            data: window.categoryPopularityData.data,
            backgroundColor: ["#6f5e4f", "#b39b84", "#4d4635", "#d0c5af"],
            borderColor: "#ffffff",
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

var salesCanvas = document.getElementById("chartSalesTrend");
new Chart(salesCanvas, {
    type: "line",
    data: {
        labels: window.salesTrendData.labels,
        datasets: [{
            label: "Sales Revenue",
            data: window.salesTrendData.data,
            borderColor: "#4d6076",
            backgroundColor: "rgba(77, 96, 118, 0.2)",
            tension: 0.3,
            fill: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

var statusCanvas = document.getElementById("chartOrderFulfillment");
new Chart(statusCanvas, {
    type: "bar",
    data: {
        labels: window.orderFulfillmentData.labels,
        datasets: [{
            label: "Orders",
            data: window.orderFulfillmentData.data,
            backgroundColor: "rgba(111, 94, 79, 0.7)",
            borderColor: "#6f5e4f",
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: "y",
        scales: {
            x: {
                beginAtZero: true
            }
        }
    }
});

var inventoryCanvas = document.getElementById("chartInventoryValue");
new Chart(inventoryCanvas, {
    type: "bar",
    data: {
        labels: window.inventoryValueData.labels,
        datasets: [{
            label: "Inventory Value",
            data: window.inventoryValueData.data,
            backgroundColor: "rgba(179, 155, 132, 0.8)",
            borderColor: "#b39b84",
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

