<?php

namespace App\Actions\Sector;

use App\DTOs\Sector\SectorFilterDTO;
use App\Repositories\Eloquent\Sector\SectorRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListSectorAction
{
    public function __construct(
        private SectorRepositoryInterface $repository
    ) {}

    public function execute(SectorFilterDTO $dto): LengthAwarePaginator
    {
        return $this->repository->list($dto);
    }
}
