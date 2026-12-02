<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\BookResource;
use App\Http\Resources\MemberResource;

class MemberController extends Controller
{
    /**
     * Menampilkan semua member beserta buku yang sedang dipinjam.
     */
    public function index()
    {
        $members = Member::with('books')->paginate(10);
        return MemberResource::collection($members);
    }

    /**
     * Menampilkan satu member beserta buku yang sedang dipinjam.
     */
    public function show(Member $member)
    {
        return new MemberResource($member->load('books'));
    }

    /**
     * TODO 4: Member meminjam buku.
     */
    public function borrowBook(Request $request, Member $member)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        return DB::transaction(function () use ($request, $member) {
            $book = Book::where('id', $request->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$book->is_available) {
                return response()->json([
                    'message' => 'Buku sedang dipinjam',
                ], 409);
            }

            $book->update([
                'member_id' => $member->id,
                'is_available' => false,
            ]);

            return response()->json([
                'message' => 'Buku berhasil dipinjam',
                'data' => new BookResource($book->load('member')),
            ], 200);
        });
    }

    /**
     * TODO 5: Member mengembalikan buku.
     */
    public function returnBook(Member $member, Book $book)
    {
        return DB::transaction(function () use ($member, $book) {
            $book = Book::where('id', $book->id)->lockForUpdate()->firstOrFail();

            if ((int) $book->member_id !== (int) $member->id) {
                return response()->json([
                    'message' => 'Buku ini tidak sedang dipinjam oleh member tersebut',
                ], 409);
            }

            $book->update([
                'member_id' => null,
                'is_available' => true,
            ]);

            return response()->json([
                'message' => 'Buku berhasil dikembalikan',
                'data' => new BookResource($book->load('member')),
            ], 200);
        });
    }
}
