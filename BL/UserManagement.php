<?php
require_once '../model/database.php';
require_once '../model/registrationModel.php';
    class UserManagement {
        private $regsModel;
        public function __construct() {
            $database = new Database();  
            $db = $database->connect();  
            $this->regsModel = new Registration($db);
            
            if(!isset($_SESSION['userArray'])){
                $_SESSION['userArray'] = [];
            }
        }
        public function addUserFunc($fName, $lName, $suffix, $email, $password, $phoneNumber, $birthdate, $houseNumStreet, $barangay, $cityMunicipality) {
            try {
                if($this->regsModel->createRegistration($fName, $lName, $suffix, $email, $password, $phoneNumber, $birthdate, $houseNumStreet, $barangay, $cityMunicipality)) {
                    echo "success";
                } else {
                    echo "failed";
                }
            } catch (InvalidArgumentException $ex) {
                echo $ex->getMessage();
                exit;
            }
        }
        public function getUser() {
            $response = $this->regsModel->readRegistration(); 
            return $response->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getCategoryCards() {
            $response = $this->regsModel->readCategoryCards();
            if ($response) {
                return $response->fetchAll(PDO::FETCH_ASSOC);
            }
            return [];
        }

        public function getRoleCards() {
            $response = $this->regsModel->readRoleCards();
            if ($response) {
                return $response->fetchAll(PDO::FETCH_ASSOC);
            }
            return [];
        }

        public function getStatusCards() {
            $response = $this->regsModel->readStatusCards();
            if ($response) {
                return $response->fetchAll(PDO::FETCH_ASSOC);
            }
            return [];
        }

        public function getTotalOrders() {
            $response = $this->regsModel->totalOrders();
            return $response->fetch(PDO::FETCH_ASSOC);
        }

        public function getTotalRevenue() {
            $response = $this->regsModel->totalRevenue();
            return $response->fetch(PDO::FETCH_ASSOC);
        }

        public function getActiveCustomers() {
            $response = $this->regsModel->activeCustomers();
            return $response->fetch(PDO::FETCH_ASSOC);
        }

        public function getItemsForRestock() {
            $response = $this->regsModel->itemsForRestock();
            return $response->fetch(PDO::FETCH_ASSOC);
        }

        public function getSalesOverTime() {
            $response = $this->regsModel->salesOverTime();
            return $response->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getInventoryValue() {
            $response = $this->regsModel->inventoryValue();
            return $response->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getTopSellingProducts() {
            $response = $this->regsModel->topSellingProducts();
            return $response->fetchAll(PDO::FETCH_ASSOC);
        }

        public function loginUserFunc($email, $password) {
            $user = $this -> regsModel -> verifyLogin($email);
            if($user && password_verify($password, $user['password'])) {
                echo "true";
            } else {
                echo "false";
            }
        }
    }
?>