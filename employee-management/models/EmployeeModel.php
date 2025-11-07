<?php 
/**
 * FIlE: models/EmployeeModel.php
 * Fungsi: Berisi semua operasi database untuk tabel employees
*/

class EmployeeModel {
    private $conn;
    private $table_name = "employees";

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    //  METHOD 1 : Read semua employees
    public function getAllEmployees() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 2 : Create employee baru
    public function createEmployee($data) {
        $query = "INSERT INTO " . $this->table_name . " (first_name, last_name, email, department, position, salary, hire_date) VALUES (:first_name, :last_name, :email, :department, :position, :salary, :hire_date)";

        $stmt = $this->conn->prepare($query);

        // Bind parameters untuk keamanan (mencegah SQL injection)
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":department", $data['department']);
        $stmt->bindParam(":position", $data['position']);
        $stmt->bindParam(":salary", $data['salary']);
        $stmt->bindParam(":hire_date", $data['hire_date']);

        return $stmt->execute();
    }

    // METHOD 3 : Update data employee
    public function updateEmployee($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET first_name = :first_name, last_name = :last_name, email = :email, department = :department, position = :position, salary = :salary, hire_date = :hire_date WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Bind parameters
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":department", $data['department']);
        $stmt->bindParam(":position", $data['position']);
        $stmt->bindParam(":salary", $data['salary']);
        $stmt->bindParam(":hire_date", $data['hire_date']);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    // METHOD 4: Delete employee
    public function deleteEmployee($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // METHOD 5: Get single employee by ID
    public function getEmployeeById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 6: Get data dari VIEW employee_summary
    public function getEmployeeSummary() {
        $query = "SELECT * FROM employee_summary";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 7: Get data dari VIEW department_stats
    public function getDepartmentStats() {
        $query = "SELECT * FROM department_stats";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 8: Get data dari MATERIALIZED VIEW dashboard_summary
    public function getDashboardSummary() {
        $query = "SELECT * FROM dashboard_summary";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 9: Refresh materialized view
    public function refreshDashboard() {
        $query = "REFRESH MATERIALIZED VIEW dashboard_summary";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute();
    }

    // METHOD 10: Get salary stats by department (Tugas 1.1)
    public function getSalaryStats() {
        $query = "SELECT 
                    department, 
                    AVG(salary) AS avg_salary, 
                    MAX(salary) AS max_salary, 
                    MIN(salary) AS min_salary 
                  FROM " . $this->table_name . " 
                  GROUP BY department 
                  ORDER BY department ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 11: Get tenure stats (Tugas 1.2)
    public function getTenureStats() {
        $query = "SELECT 
                    tenure_group, 
                    total_employees 
                FROM (
                    SELECT
                        CASE
                            WHEN AGE(CURRENT_DATE, hire_date) < '1 year' THEN 'Junior (< 1 tahun)'
                            WHEN AGE(CURRENT_DATE, hire_date) BETWEEN '1 year' AND '3 years' THEN 'Middle (1-3 tahun)'
                            ELSE 'Senior (> 3 tahun)'
                        END AS tenure_group,
                        COUNT(id) AS total_employees
                    FROM " . $this->table_name . "
                    GROUP BY tenure_group
                ) AS sub
                ORDER BY 
                    CASE
                        WHEN sub.tenure_group = 'Junior (< 1 tahun)' THEN 1
                        WHEN sub.tenure_group = 'Middle (1-3 tahun)' THEN 2
                        ELSE 3
                    END ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // METHOD 12: Get employee overview (Tugas 1.3)
    public function getGlobalEmployeeOverview() {
        $query = "SELECT
                    COUNT(id) AS total_employees,
                    SUM(salary) AS total_monthly_salary,
                    AVG(EXTRACT(EPOCH FROM AGE(CURRENT_DATE, hire_date))) AS avg_tenure_seconds
                FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // METHOD 13: Call function get_employees_by_salary_range (Tugas 2.1)
    public function getEmployeesBySalary($min_salary, $max_salary) {
        // Pastikan input adalah numerik untuk keamanan
        $min_salary_num = (float) $min_salary;
        $max_salary_num = (float) $max_salary;

        $query = "SELECT * FROM get_employees_by_salary_range(:min_salary, :max_salary)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":min_salary", $min_salary_num);
        $stmt->bindParam(":max_salary", $max_salary_num);
        $stmt->execute();
        
        return $stmt;
    }

    // METHOD 14: Call function get_department_summary (Tugas 2.2)
    public function getDepartmentSummaryFunction() {
        $query = "SELECT * FROM get_department_summary()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
}
?>