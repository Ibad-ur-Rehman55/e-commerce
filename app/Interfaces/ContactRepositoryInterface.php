<?php
namespace App\Interfaces;


interface  ContactRepositoryInterface{

    public function all();
    public function create(array $data);



}
