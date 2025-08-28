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

    public function findActiveLoanByBook(int $bookId)
    {
        return $this->model
            ->where('book_id', $bookId)
            ->whereNull('returned_at')
            ->first();
    }
}
