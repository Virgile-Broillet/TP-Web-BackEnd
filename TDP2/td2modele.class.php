<?php
class FormData {
    private $post_data;

    public function __construct($post_param) {
        $this->post_data = $post_param;
    }

    public function getData() {
        return $this->post_data;
    }
}
?>