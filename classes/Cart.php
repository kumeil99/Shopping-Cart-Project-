<?php
class Cart {
    private $items = [];

    public function __construct() {
        if (isset($_SESSION['cart'])) {
            $this->items = $_SESSION['cart'];
        }
    }

    public function addItem($id, $name, $price) {
        if (isset($this->items[$id])) {
            $this->items[$id]['quantity']++;
        } else {
            $this->items[$id] = [
                'name' => $name,
                'price' => $price,
                'quantity' => 1
            ];
        }
        $_SESSION['cart'] = $this->items;
    }

    public function removeItem($id) {
        unset($this->items[$id]);
        $_SESSION['cart'] = $this->items;
    }

    public function getItems() {
        return $this->items;
    }

    public function getTotal() {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function clearCart() {
        $this->items = [];
        $_SESSION['cart'] = [];
    }
}
?>
