<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BookService
{
    /**
     * Get a book by its ID.
     */
    public function getBook($id)
    {
        $book = Book::find($id);
        if (!$book) {   
            return [
                'message' =>'Book not found',
                'data' => null,
                'status' => 404
            ];
        }

        return [
            'message' =>'Book found',
            'data' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'description' => $book->description,
                'year' => $book->year,
            ],
            'status' => 200
        ];
    }

    /**
     * Create a new book.
     */
    public function createBook(array $data)
    {
        // Validate required fields
        if (empty($data['title'])) {
            return [
                'success' => false,
                'message' =>'Title is required',
                'data' => null,
                'status' => 422
            ];
        }
        if (isset($data['year']) && !is_numeric($data['year'])) {
            return [
                'success' => false,
                'message' =>'Year must be a number',
                'data' => null,
                'status' => 422
            ];
        }
        $book = Book::create([
            'title' => $data['title'],
            'author' => $data['author'] ?? null,
            'description' => $data['description'] ?? null,
            'year' => $data['year'],
        ]);
        return[
            'success' => true,
            'message' =>'Book created successfully',
            'data' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'description' => $book->description,
                'year' => $book->year,
            ],
            'status' => 201
        ];
    }

    /**
     * Delete a book by its ID.
     */
    public function deleteBook($id)
    {
        $book = Book::find($id);
        if (!$book) {  
            return false;
        }
        $book->delete();
        return true;
    }

    /**
     * Update a book by its ID.
     */
    public function updateBook($id, array $data)
    {
        $book = Book::find($id);
        if (!$book) {   
            return [
                'success' => false,
                'message' =>'Book not found',
                'data' => null,
                'status' => 404
            ];
        }
        if (isset($data['title']) && empty($data['title'])) {
            return [
                'success' => false,
                'message' =>'Title is required(cannot be empty)',
                'data' => null,
                'status' => 422
            ];
        }
        if (!isset($data['year']) && !is_numeric($data['year'])) {
            return [
                'success' => false,
                'message' =>'Year must be a number',
                'data' => null,
                'status' => 422
            ];
        }
        $book->update($data);
        return [
            'success' => true,
            'message' =>'Book updated successfully',
            'data' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'description' => $book->description,
                'year' => $book->year,
            ],
            'status' => 200
        ];
    }
}
