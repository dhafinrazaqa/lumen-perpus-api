<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\BorrowRepositoryInterface;
use Carbon\Carbon;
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

    public function update($id)
    {
        $borrow = $this->borrowRepository->find($id);

        if (!$borrow) {
            return response()->json(['message' => 'Loan record not found'], 404);
        }

        if ($borrow->user_id !== auth()->id()) {
            return response()->json(['message' => 'This action is unauthorized'], 403);
        }

        if ($borrow->returned_at) {
            return response()->json(['message' => 'This book has already been returned'], 409);
        }

        $this->borrowRepository->update(['returned_at' => Carbon::now()], $id);
        $updatedBorrow = $this->borrowRepository->find($id);
        return response()->json($updatedBorrow);
    }
}
