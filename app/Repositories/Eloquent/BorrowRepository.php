<?php

namespace App\Repositories\Eloquent;

use App\Models\Borrow;
use App\Repositories\Contracts\BorrowRepositoryInterface;

class BorrowRepository extends BaseRepository implements BorrowRepositoryInterface
{
    public function __construct(Borrow $model)
    {
        parent::__construct($model);
    }
}
