<?php

namespace App\Contracts\Base;

interface BaseServiceInterface
{
    public function getAll();

    public function getById($id);

    public function store(array $data);

    public function update($id, array $data);

    public function destroy($id);
}