<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\BorrowRepositoryInterface;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    private $borrowRepository;

    public function __construct(BorrowRepositoryInterface $borrowRepository)
    {
        $this->borrowRepository = $borrowRepository;
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'book_id' => 'required|integer|exists:books,id,deleted_at,NULL',
        ]);

        if ($this->borrowRepository->findActiveLoanByBook($request->input('book_id'))) {
            return response()->json(['message' => 'This book is already in loan.'], 409);
        }

        $borrow = $this->borrowRepository->create([
            'user_id' => auth()->id(),
            'book_id' => $request->input('book_id'),
        ]);

        return response()->json($borrow, 201);
    }
}
