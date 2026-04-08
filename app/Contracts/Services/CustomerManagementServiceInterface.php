<?php

namespace App\Contracts\Services;

interface CustomerManagementServiceInterface
{
 public function list(int $per_page = 6);
 public function show($id);
 public function create(array $data);
 public function update($id,array $data);
 public function delete($id);
}