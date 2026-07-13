<?php

class Food
{
    public $name;
    public $category;
    public $ingredients;

    public function __construct($name, $category, $ingredients)
    {
        $this->name = $name;
        $this->category = $category;
        $this->ingredients = $ingredients;
    }

    public function displayFood()
{
    echo "<div class='card'>";

    echo "<div class='header'>";
    echo "<h2>🍛 {$this->name}</h2>";
    echo "<span>{$this->category}</span>";
    echo "</div>";

    echo "<table>";

    foreach($this->ingredients as $item=>$amount){
        echo "<tr>";
        echo "<td>🥄 {$item}</td>";
        echo "<td>{$amount}</td>";
        echo "</tr>";
    }

    echo "</table>";

    echo "<div class='footer'>👨‍🍳 สูตรอาหาร</div>";

    echo "</div>";
}
}