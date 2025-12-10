<?php
    include 'database.php';
?>

<?php

class Type
{
    private $conn;
    public function __construct()
    {
        $this->conn = new Database();
    }
    public function addType($cartegory_id, $type_name)
    {
        $sql = "INSERT INTO product_type (cartegory_id,product_type_name) VALUES ('$cartegory_id', '$type_name')";
        $result = $this->conn->insert($sql); 
        header('location:product_type_list.php');
        return $result;
    }
    public function showCartegory()
    {
        $sql = "SELECT * FROM cartegory ORDER BY cartegory_id DESC";
        $result = $this->conn->select($sql);
        return $result;
    }
    public function showType()
    {
        $sql = "SELECT product_type.*, cartegory_name
        FROM product_type INNER JOIN cartegory ON product_type.cartegory_id = cartegory.cartegory_id 
        ORDER BY product_type_id DESC";
        $result = $this->conn->select($sql);
        return $result;
    }
    public function updateType($cartegory_id, $type_name, $type_id)
    {
        $sql = "UPDATE product_type SET product_type_name = '$type_name', cartegory_id = $cartegory_id WHERE product_type_id = '$type_id'";
        $result = $this->conn->update($sql);
        header('location:product_type_list.php');
        return $result;
    }
    public function deleteType($id)
    {
        $sql = "DELETE FROM product_type WHERE product_type_id = '$id'";
        $result = $this->conn->delete($sql);
        header('location:product_type_list.php');
        return $result;
    }
        public function getType($product_type_id){
        $query = "SELECT * FROM product_type WHERE product_type_id = '$product_type_id'";
        $result = $this->conn->select($query);
        if($result){
            return $result;
        }else{
            return false;
        }
    }
}

?>