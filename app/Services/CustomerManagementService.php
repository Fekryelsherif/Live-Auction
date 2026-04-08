<?php
namespace App\Services;

use App\Contracts\Repositories\CustomerManagementRepositoryInterface;
use App\Contracts\Services\CustomerManagementServiceInterface;
use App\Events\AdminCustomerCreatedEvent;
use App\Models\User;

class CustomerManagementService implements CustomerManagementServiceInterface
{
    public $repo;
    public function __construct(CustomerManagementRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

   public function list(int $per_page = 6)
    {
        return $this->repo->list($per_page);
    }

    public function show($id)
    {
        return $this->repo->show($id);
    }

    public function create(array $data)
    {
        $data=$this->repo->create($data);
        $user=User::findorfail($data->id);

        event(new AdminCustomerCreatedEvent($user));
        return $data;


    }

    public function update($id,array $data)
    {
        $data['role']='customer';

        return $this->repo->update($id,$data);

    }

    public function delete($id)
    {
        return $this->repo->destroy($id);
    }
}