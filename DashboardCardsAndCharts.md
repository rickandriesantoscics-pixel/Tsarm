# Dashboard Cards and Charts: Beginner Guide

This guide explains how the BusinessProject dashboard cards and charts work, from the database to the screen.

## 1) The 4-step data path (Model -> BL -> View -> JS)
Every card and chart follows the same flow:

1. Model (`model/registrationModel.php`)
   - Runs SQL queries to fetch raw data.
2. Business Logic (`BL/UserManagement.php`)
   - Calls the model methods and returns the results to the view.
3. View (`Views/Dashboard.php`)
   - Receives results, shapes them into arrays, and prepares JSON.
4. JavaScript (`Script/DashboardService.js`)
   - Reads the JSON variables and renders charts using Chart.js.

## 2) Dashboard cards (summary boxes)

### A) KPI cards (top row)
These cards are hardcoded in the HTML, but their values come from the database.

Cards shown:
- Total Revenue
- Active Customers
- Items for Restock
- Total No. of Orders

Where the values come from:
- `UserManagement.php` methods:
  - `getTotalRevenue()`
  - `getActiveCustomers()`
  - `getItemsForRestock()`
  - `getTotalOrders()`

SQL queries used (from `registrationModel.php`):

Total Revenue:
```sql
SELECT COALESCE(SUM(o.totalAmount), 0) AS total_revenue
FROM tbl_orders o
INNER JOIN tbl_statuses s ON o.statusId = s.statusId
WHERE s.statusName <> 'Pending'
```

Active Customers:
```sql
SELECT COUNT(userId) AS active_customers
FROM tbl_users
WHERE isActive = 1 AND roleId = 2
```

Items for Restock:
```sql
SELECT COUNT(productId) AS items_for_restock
FROM tbl_products
WHERE stock < 5
```

Total No. of Orders:
```sql
SELECT COUNT(orderId) AS total_orders
FROM tbl_orders
```

Important: These values update automatically when the database changes, but the number of KPI cards does not change unless you edit the HTML.

### B) Order Status cards (dynamic)
These cards are generated in a `foreach` loop, so adding a new status row creates a new card automatically.

Model query (`registrationModel.php`):
```sql
SELECT
    s.statusName,
    COUNT(o.orderId) AS total_orders
FROM tbl_statuses s
LEFT JOIN tbl_orders o ON o.statusId = s.statusId
GROUP BY s.statusId, s.statusName
ORDER BY s.statusId
```

Flow in `Dashboard.php`:
- `$statusCards = $userManagement->getStatusCards();`
- Loop:
```php
<?php foreach($statusCards as $statusCard) : ?>
    <p><?= htmlspecialchars($statusCard['statusName']) ?> Orders</p>
    <h3><?= $statusCard['total_orders'] ?></h3>
<?php endforeach; ?>
```

Result: Adding a new status in `tbl_statuses` adds a new card automatically.

## 3) Charts (Chart.js)
Charts use PHP arrays converted into JSON, then rendered in JS.

### A) Popularity by Category (doughnut)
Model query:
```sql
SELECT
    c.categoryName,
    COUNT(p.productId) AS total_products,
    COALESCE(SUM(p.stock), 0) AS total_stock,
    SUM(CASE WHEN p.isFeatured = 1 THEN 1 ELSE 0 END) AS featured_products
FROM tbl_categories c
LEFT JOIN tbl_products p ON p.categoryId = c.categoryId
GROUP BY c.categoryId, c.categoryName
ORDER BY c.categoryName
```

View variables in `Dashboard.php`:
- `$categoryLabels = array_column($categoryCards, 'categoryName');`
- `$categoryData = array_column($categoryCards, 'total_stock');`

JS variable:
```js
window.categoryPopularityData = { labels: ..., data: ... }
```

Rendered in `DashboardService.js` as a doughnut chart on `chartCategoryPopularity`.

### B) Sales Performance Trend (line)
Model query:
```sql
SELECT DATE(orderDate) AS sales_date, SUM(totalAmount) AS sales_revenue
FROM tbl_orders
GROUP BY DATE(orderDate)
ORDER BY DATE(orderDate)
```

View variables:
- `$salesLabels = array_column($salesOverTime, 'sales_date');`
- `$salesData = array_column($salesOverTime, 'sales_revenue');`

JS variable:
```js
window.salesTrendData = { labels: ..., data: ... }
```

Rendered as a line chart on `chartSalesTrend`.

### C) Fulfillment Status (horizontal bar)
Uses the same status data as the cards.

View variables:
- `$statusLabels = array_column($statusCards, 'statusName');`
- `$statusData = array_column($statusCards, 'total_orders');`

JS variable:
```js
window.orderFulfillmentData = { labels: ..., data: ... }
```

Rendered as a horizontal bar chart on `chartOrderFulfillment` (note `indexAxis: "y"`).

### D) Inventory Value (bar)
Model query:
```sql
SELECT
    c.categoryName,
    COALESCE(SUM(p.price * p.stock), 0) AS inventory_value
FROM tbl_categories c
LEFT JOIN tbl_products p ON p.categoryId = c.categoryId
GROUP BY c.categoryId, c.categoryName
ORDER BY c.categoryName
```

View variables:
- `$inventoryLabels = array_column($inventoryValue, 'categoryName');`
- `$inventoryData = array_column($inventoryValue, 'inventory_value');`

JS variable:
```js
window.inventoryValueData = { labels: ..., data: ... }
```

Rendered as a bar chart on `chartInventoryValue`.

## 4) Best Sellers list (not a chart)
This is a dynamic list in the dashboard view.

Model query:
```sql
SELECT
    p.name,
    COALESCE(SUM(oi.quantity), 0) AS total_sold
FROM tbl_products p
LEFT JOIN tbl_order_items oi ON oi.productId = p.productId
GROUP BY p.productId, p.name
ORDER BY total_sold DESC, p.name
LIMIT 5
```

The view loops through `$topSellingProducts` and prints the product name and total sold.

## 5) Quick summary for recitation
- Model runs SQL.
- BL calls the model.
- View formats arrays and uses `json_encode`.
- JS (Chart.js) renders charts.
- Order Status cards are fully dynamic (looped by DB).
- KPI cards are value-dynamic but not count-dynamic (still hardcoded in HTML).
