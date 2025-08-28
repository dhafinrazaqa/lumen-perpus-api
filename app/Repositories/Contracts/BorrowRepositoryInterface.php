<?php

namespace App\Repositories\Contracts;

interface BorrowRepositoryInterface extends RepositoryInterface
{
    public function findActiveLoanByBook(int $bookId);
}
