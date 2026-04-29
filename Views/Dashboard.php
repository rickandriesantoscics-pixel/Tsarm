<?php
require_once '../BL/UserManagement.php';

$userManagement = new UserManagement();
$categoryCards = $userManagement->getCategoryCards();
$statusCards = $userManagement->getStatusCards();
$salesOverTime = $userManagement->getSalesOverTime();
$totalRevenue = $userManagement->getTotalRevenue();
$activeCustomers = $userManagement->getActiveCustomers();
$itemsForRestock = $userManagement->getItemsForRestock();
$totalOrders = $userManagement->getTotalOrders();
$inventoryValue = $userManagement->getInventoryValue();
$topSellingProducts = $userManagement->getTopSellingProducts();

$pendingOrders = 0;
$paidOrders = 0;
$shippedOrders = 0;
$deliveredOrders = 0;

foreach($statusCards as $statusCard) {
    if($statusCard['statusName'] == 'Pending') {
        $pendingOrders = $statusCard['total_orders'];
    } elseif($statusCard['statusName'] == 'Paid') {
        $paidOrders = $statusCard['total_orders'];
    } elseif($statusCard['statusName'] == 'Shipped') {
        $shippedOrders = $statusCard['total_orders'];
    } elseif($statusCard['statusName'] == 'Delivered') {
        $deliveredOrders = $statusCard['total_orders'];
    }
}

$categoryLabels = array_column($categoryCards, 'categoryName');
$categoryData = array_column($categoryCards, 'total_stock');

$statusLabels = array_column($statusCards, 'statusName');
$statusData = array_column($statusCards, 'total_orders');

$salesLabels = array_column($salesOverTime, 'sales_date');
$salesData = array_column($salesOverTime, 'sales_revenue');

$inventoryLabels = array_column($inventoryValue, 'categoryName');
$inventoryData = array_column($inventoryValue, 'inventory_value');
?>

<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>The Atelier Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:ital,wght@0,400;0,700;1,400&amp;family=Manrope:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-fixed": "#ebe2c8",
                        "primary-container": "#d4ad65",
                        "secondary": "#645e49",
                        "error": "#ba1a1a",
                        "surface-container-highest": "#e3e2e0",
                        "background": "#faf9f6",
                        "on-secondary-fixed": "#1f1c0b",
                        "surface-container": "#efeeeb",
                        "on-primary-container": "#5b4000",
                        "primary-fixed-dim": "#e9c176",
                        "on-surface-variant": "#4d4635",
                        "on-background": "#1a1c1a",
                        "surface-container-low": "#f4f3f1",
                        "on-secondary": "#ffffff",
                        "outline": "#7f7663",
                        "inverse-surface": "#2f312f",
                        "inverse-on-surface": "#f2f1ee",
                        "secondary-container": "#e8dfc5",
                        "tertiary-fixed": "#ffdadc",
                        "on-primary-fixed-variant": "#5d4201",
                        "tertiary-fixed-dim": "#eeb9bd",
                        "on-tertiary-container": "#603b3e",
                        "surface": "#faf9f6",
                        "on-secondary-fixed-variant": "#4c4733",
                        "surface-container-high": "#e9e8e5",
                        "primary-fixed": "#ffdea5",
                        "surface-container-lowest": "#ffffff",
                        "surface-bright": "#faf9f6",
                        "on-secondary-container": "#68634d",
                        "on-primary": "#ffffff",
                        "primary": "#775a19",
                        "on-surface": "#1a1c1a",
                        "tertiary": "#7c5357",
                        "outline-variant": "#d0c5af",
                        "surface-dim": "#dbdad7",
                        "on-error": "#ffffff",
                        "on-tertiary-fixed-variant": "#623c40",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#d9a6aa",
                        "on-tertiary-fixed": "#301216",
                        "surface-variant": "#e3e2e0",
                        "secondary-fixed-dim": "#cec6ad",
                        "error-container": "#ffdad6",
                        "on-primary-fixed": "#261900",
                        "on-error-container": "#93000a",
                        "inverse-primary": "#e9c176",
                        "surface-tint": "#775a19"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .chart-bar { transition: height 0.6s ease; }
        .toy-bounce:active { transform: scale(0.95); transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1); }
        body { font-family: 'Manrope', sans-serif; }
        h1, h2, h3, .serif { font-family: 'Noto Serif', serif; }
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-background text-on-background min-h-screen">
    <aside class="h-screen w-64 fixed left-0 top-0 bg-[#efeeeb] dark:bg-[#1e1e1e] flex flex-col py-8 space-y-2 z-50">
        <div class="px-8 mb-10">
            <div class="flex items-center space-x-3 mb-2">
                <img src="../img/TsarmLogo.jpg" alt="Tsarm Logo" class="w-10 h-10 rounded-full object-cover">
                <div>
                    <h2 class="font-serif text-xl italic text-[#775a19]">Tsarm Admin</h2>
                    <p class="font-sans uppercase tracking-widest text-[11px] font-semibold text-[#4d4635] opacity-60">The Tsarm Dashboard</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a class="bg-gradient-to-br from-[#775a19] to-[#d4ad65] text-white rounded-full mx-4 px-4 py-3 shadow-lg shadow-[#775a19]/10 flex items-center space-x-3 cubic-bezier(0.34, 1.56, 0.64, 1) hover:scale-[1.02]" href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-sans uppercase tracking-widest text-[11px] font-semibold">Dashboard</span>
            </a>
        </nav>
    </aside>

    <header class="flex justify-between items-center px-8 py-4 w-[calc(100%-16rem)] sticky top-0 z-40 ml-64 bg-[#faf9f6]/80 dark:bg-[#1a1c1a]/80 backdrop-blur-xl">
        <div class="flex items-center">
            <h1 class="text-2xl font-serif italic text-[#775a19] dark:text-[#d4ad65]">The Tsarm Dashboard</h1>
        </div>
    </header>

    <main class="ml-64 p-8 bg-surface-container-low/30 min-h-screen">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-outline-variant/10">
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-1">Total Revenue</p>
                <h3 class="text-3xl font-serif text-primary">₱<?= number_format($totalRevenue['total_revenue'], 2) ?></h3>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-outline-variant/10">
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-1">Active Customers</p>
                <h3 class="text-3xl font-serif text-on-surface"><?= $activeCustomers['active_customers'] ?></h3>
            </div>
            <div class="bg-tertiary-fixed p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-tertiary-container/20">
                <p class="text-[10px] uppercase tracking-widest text-on-tertiary-fixed font-bold mb-1">Items for Restock</p>
                <h3 class="text-3xl font-serif text-tertiary"><?= $itemsForRestock['items_for_restock'] ?> items</h3>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-outline-variant/10">
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-1">Total No. of Orders</p>
                <h3 class="text-3xl font-serif text-on-surface"><?= $totalOrders['total_orders'] ?></h3>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-outline-variant/10">
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-1">Pending Orders</p>
                <h3 class="text-3xl font-serif text-on-surface"><?= $pendingOrders ?></h3>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-outline-variant/10">
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-1">Paid Orders</p>
                <h3 class="text-3xl font-serif text-on-surface"><?= $paidOrders ?></h3>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-outline-variant/10">
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-1">Shipped Orders</p>
                <h3 class="text-3xl font-serif text-on-surface"><?= $shippedOrders ?></h3>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-[0px_20px_40px_rgba(77,70,53,0.04)] border border-outline-variant/10">
                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold mb-1">Delivered Orders</p>
                <h3 class="text-3xl font-serif text-on-surface"><?= $deliveredOrders ?></h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="bg-surface-container-lowest p-8 rounded-3xl border border-outline-variant/10">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-serif text-lg text-on-surface">Popularity by Category</h4>
                </div>
                <div style="height: 260px;">
                    <canvas id="chartCategoryPopularity"></canvas>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-8 rounded-3xl border border-outline-variant/10 relative overflow-hidden">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-serif text-lg text-on-surface">Sales Performance Trend</h4>
                </div>
                <div style="height: 260px;">
                    <canvas id="chartSalesTrend"></canvas>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-8 rounded-3xl border border-outline-variant/10">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-serif text-lg text-on-surface">Fulfillment Status</h4>
                </div>
                <div style="height: 260px;">
                    <canvas id="chartOrderFulfillment"></canvas>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-8 rounded-3xl border border-outline-variant/10">
                <div class="flex justify-between items-center mb-8">
                    <h4 class="font-serif text-lg text-on-surface">Inventory Value</h4>
                </div>
                <div style="height: 260px;">
                    <canvas id="chartInventoryValue"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8">
            <div class="bg-surface-container-lowest p-8 rounded-3xl border border-outline-variant/10">
                <h4 class="font-serif text-lg text-on-surface mb-6">Best Sellers</h4>
                <div class="space-y-6">
                    <?php foreach($topSellingProducts as $index => $product) :  ?>
                    <div class="flex items-center justify-between border-b pb-2">
                        <div class="flex items-center space-x-4">
                            <div>
                                <p class="text-sm font-bold text-on-surface"><?= htmlspecialchars($product['name']) ?></p>
                            </div>
                        </div>
                        <p class="font-serif text-primary">Sold: <?= $product['total_sold'] ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        window.categoryPopularityData = {
            labels : <?= json_encode($categoryLabels) ?>,
            data : <?= json_encode($categoryData) ?>
        }

        window.salesTrendData = {
            labels : <?= json_encode($salesLabels) ?>,
            data : <?= json_encode($salesData) ?>
        }

        window.orderFulfillmentData = {
            labels : <?= json_encode($statusLabels) ?>,
            data : <?= json_encode($statusData) ?>
        }

        window.inventoryValueData = {
            labels : <?= json_encode($inventoryLabels) ?>,
            data : <?= json_encode($inventoryData) ?>
        }
    </script>
    <script src="../Script/DashboardService.js"></script>
</body>
</html>