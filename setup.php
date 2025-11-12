 <?php
$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$conn->query("CREATE DATABASE IF NOT EXISTS training");
$conn->select_db("training");

$conn->query("DROP TABLE IF EXISTS training_hse");
$conn->query("DROP TABLE IF EXISTS training_types");

$conn->query("CREATE TABLE training_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  t_name VARCHAR(100) NOT NULL UNIQUE
)");

$conn->query("INSERT INTO training_types (t_name) VALUES 
  ('HUET'), ('PME'), ('SAS/RAS')");

 $conn->query("CREATE TABLE training_hse (
  id INT AUTO_INCREMENT PRIMARY KEY,
  Field VARCHAR(20) NOT NULL,
  t_name VARCHAR(100) NOT NULL,
  total INT(3) NOT NULL,
  compiled INT(3) NOT NULL,
  due INT(3) NOT NULL,
  Insert_Date DATE NOT NULL,
  Username VARCHAR(100) NOT NULL,
  Insert_Time TIME NOT NULL,
  FOREIGN KEY (t_name) REFERENCES training_types(t_name)
    ON DELETE CASCADE ON UPDATE CASCADE
)");

echo "✅ Setup complete.";
?>
