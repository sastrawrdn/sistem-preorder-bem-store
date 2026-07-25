<?php

namespace App\Interfaces;

interface CrudInterface
{
    public function create(array $data);

    public function update(array $data);

    public function delete(int $id);
}