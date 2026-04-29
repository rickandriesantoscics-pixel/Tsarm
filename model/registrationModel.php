<?php
class Registration {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createRegistration($fName, $lName, $suffix, $email, $password, $phoneNumber, $birthdate, $houseNumStreet, $barangay, $cityMunicipality) {
    $hashedPassword = password_hash($password, PASSWORD_ARGON2ID);
        try {
            $query = "INSERT INTO tbl_users 
                      (firstName, lastName, suffix, email, password, phoneNumber, birthdate, houseNumStreet, barangay, cityMunicipality, roleId, isActive, createdAt, updatedAt) 
                      VALUES (:fName, :lName, :suffix, :email, :password, :phoneNumber, :birthdate, :houseNumStreet, :barangay, :cityMunicipality, :roleId, :isActive, :createdAt, :updatedAt)";

            $response = $this->conn->prepare($query);

            $roleId = 2; 
            $active = 1;
            $dateNow = date('Y-m-d H:i:s');

            $response->bindParam(':fName', $fName);
            $response->bindParam(':lName', $lName);
            $response->bindParam(':suffix', $suffix);
            $response->bindParam(':email', $email);
            $response->bindParam(':password', $hashedPassword);
            $response->bindParam(':phoneNumber', $phoneNumber);
            $response->bindParam(':birthdate', $birthdate);
            $response->bindParam(':houseNumStreet', $houseNumStreet);
            $response->bindParam(':barangay', $barangay);
            $response->bindParam(':cityMunicipality', $cityMunicipality);
            $response->bindParam(':roleId', $roleId);
            $response->bindParam(':isActive', $active);
            $response->bindParam(':createdAt', $dateNow);
            $response->bindParam(':updatedAt', $dateNow);

            return $response->execute();
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function verifyLogin($email) {
        try {
            $query = "SELECT * FROM tbl_users WHERE email = :email";
            $response = $this->conn->prepare($query);
            $response->bindParam(':email', $email);
            $response->execute();
            return $response->fetch(PDO::FETCH_ASSOC);
        }
        catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }
    public function readRegistration() {
        try {
            $query = "SELECT * FROM tbl_users";
            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function readCategoryCards() {
        try {
            $query = "SELECT
                        c.categoryName,
                        COUNT(p.productId) AS total_products,
                                                COALESCE(SUM(p.stock), 0) AS total_stock,
                        SUM(CASE WHEN p.isFeatured = 1 THEN 1 ELSE 0 END) AS featured_products
                      FROM tbl_categories c
                      LEFT JOIN tbl_products p ON p.categoryId = c.categoryId
                      GROUP BY c.categoryId, c.categoryName
                      ORDER BY c.categoryName";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function readRoleCards() {
        try {
            $query = "SELECT
                        r.roleName,
                        COUNT(u.userId) AS total_users
                      FROM tbl_roles r
                      LEFT JOIN tbl_users u ON u.roleId = r.roleId
                      GROUP BY r.roleId, r.roleName
                      ORDER BY r.roleName";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function readStatusCards() {
        try {
            $query = "SELECT
                        s.statusName,
                        COUNT(o.orderId) AS total_orders
                      FROM tbl_statuses s
                      LEFT JOIN tbl_orders o ON o.statusId = s.statusId
                      GROUP BY s.statusId, s.statusName
                      ORDER BY s.statusId";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function totalOrders() {
        try {
            $query = "SELECT COUNT(orderId) AS total_orders FROM tbl_orders";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function salesOverTime() {
        try {
            $query = "SELECT DATE(orderDate) AS sales_date, SUM(totalAmount) AS sales_revenue
                      FROM tbl_orders
                      GROUP BY DATE(orderDate)
                      ORDER BY DATE(orderDate)";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function totalRevenue() {
        try {
            $query = "SELECT COALESCE(SUM(o.totalAmount), 0) AS total_revenue
                      FROM tbl_orders o
                      INNER JOIN tbl_statuses s ON o.statusId = s.statusId
                      WHERE s.statusName <> 'Pending'";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function activeCustomers() {
        try {
            $query = "SELECT COUNT(userId) AS active_customers FROM tbl_users WHERE isActive = 1 AND roleId = 2";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function itemsForRestock() {
        try {
            $query = "SELECT COUNT(productId) AS items_for_restock FROM tbl_products WHERE stock < 5";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function inventoryValue() {
        try {
            $query = "SELECT
                        c.categoryName,
                        COALESCE(SUM(p.price * p.stock), 0) AS inventory_value
                      FROM tbl_categories c
                      LEFT JOIN tbl_products p ON p.categoryId = c.categoryId
                      GROUP BY c.categoryId, c.categoryName
                      ORDER BY c.categoryName";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }

    public function topSellingProducts() {
        try {
            $query = "SELECT
                        p.name,
                        COALESCE(SUM(oi.quantity), 0) AS total_sold
                      FROM tbl_products p
                      LEFT JOIN tbl_order_items oi ON oi.productId = p.productId
                      GROUP BY p.productId, p.name
                      ORDER BY total_sold DESC, p.name
                      LIMIT 5";

            $response = $this->conn->prepare($query);
            $response->execute();
            return $response;
        } catch (PDOException $ex) {
            error_log("Database error: " . $ex->getMessage());
            return false;
        }
    }
}
?>