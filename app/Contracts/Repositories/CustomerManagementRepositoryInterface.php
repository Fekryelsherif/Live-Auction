<?php

namespace App\Contracts\Repositories;

interface CustomerManagementRepositoryInterface
{
    public function create(array $data);
    public function list(int $per_page = 6);
    public function show($id);
    public function update($id, array $data);
    public function destroy($id);
}