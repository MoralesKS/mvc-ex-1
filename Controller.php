<?php
//Controller: realiza as operções matematicas

class Controller {
    private $model;

    public function _construct(Model $model) {
        $this -> model = $model;
    }
}