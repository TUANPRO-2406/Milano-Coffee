<?php
    include 'database.php';
?>

<?php

class Category
{
    private $conn;
    public function __construct()
    {
        $this->conn = new Database();
    }
    public function addCategory($category_name)
    {
        $sql = "INSERT INTO cartegory (cartegory_name) VALUES ('$category_name')";
        $result = $this->conn->insert($sql);
        header('location:cartegory_list.php');
        return $result;
    }
    public function showCartegory()
    {
        $sql = "SELECT * FROM cartegory ORDER BY cartegory_id DESC";
        $result = $this->conn->select($sql);
        return $result;
    }
    public function updateCartegory($category_name, $cartegory_id)
    {
        $sql = "UPDATE cartegory SET name = '$category_name' WHERE cartegory_id = '$cartegory_id'";
        $result = $this->conn->update($sql);
        header('location:cartegory_list.php');
        return $result;
    }
    public function deleteCategory($cartegory_id)
    {
        $sql = "DELETE FROM cartegory WHERE cartegory_id = '$cartegory_id'";
        $result = $this->conn->delete($sql);
        header('location:cartegory_list.php');
        return $result;
    }
        public function getCartegory($cartegory_id){
        $query = "SELECT * FROM cartegory WHERE cartegory_id = '$cartegory_id'";
        $result = $this->conn->select($query);
        if($result){
            return $result;
        }else{
            return false;
        }
    }
}

?>