<?php
    include 'database.php';
?>

<?php

class Product
{
    private $conn;
    public function __construct()
    {
        $this->conn = new Database();
    }
    public function addProduct($type_id, $product_name, $description, $product_image)
    {
        $sql = "INSERT INTO product (product_type_id, product_name, description, product_image) VALUES ('$type_id', '$product_name', '$description', '$product_image')";
        $result = $this->conn->insert($sql); 
        header('location:product_list.php');
        return $result;
    }
    public function showProduct()
    {
        $sql = "SELECT product.*, product_type_name
        FROM product INNER JOIN product_type ON product_type.product_type_id = product.product_type_id
        ORDER BY product_id DESC";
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
        public function showCartegory()
    {
        $sql = "SELECT * FROM cartegory ORDER BY cartegory_id DESC";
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