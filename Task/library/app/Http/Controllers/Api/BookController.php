<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\BookService;

/**
 * @OA\Tag(
 *     name="Books",
 *     description="API Endpoints for Books"
 * )
 *
 * @OA\Schema(
 *     schema="Book",
 *     @OA\Property(property="book_id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Book Title"),
 *     @OA\Property(property="author", type="string", example="Author Name"),
 *     @OA\Property(property="description", type="string", example="Description"),
 *     @OA\Property(property="year", type="integer", example=2025)
 * )
 *
 * @OA\Schema(
 *     schema="BookCreateRequest",
 *     @OA\Property(property="title", type="string", example="Book Title"),
 *     @OA\Property(property="author", type="string", example="Author Name"),
 *     @OA\Property(property="description", type="string", example="Description"),
 *     @OA\Property(property="year", type="integer", example=2025)
 * )
 *
 * @OA\Schema(
 *     schema="BookResponse",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Book created successfully"),
 *     @OA\Property(property="data", ref="#/components/schemas/Book"),
 *     @OA\Property(property="status_code", type="integer", example=201)
 * )
 */
class BookController extends Controller
{
    protected $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

            /**
             * @OA\Post(
             *     path="/api/books",
             *     summary="Create a new book",
             *     description="Creates a new book record.",
             *     operationId="createBook",
             *     tags={"Book"},
             *     security={{"bearerAuth":{}}},
             *     @OA\RequestBody(
             *         required=true,
             *         @OA\JsonContent(
             *             required={"title", "year"},
             *             @OA\Property(property="title", type="string", example="Book Title"),
             *             @OA\Property(property="author", type="string", example="Author Name"),
             *             @OA\Property(property="description", type="string", example="Description"),
             *             @OA\Property(property="year", type="integer", example=2025)
             *         )
             *     ),
             *     @OA\Response(
             *         response=201,
             *         description="Book created successfulllllllllllllllllllllllllllly",
             *         @OA\JsonContent(
             *             @OA\Property(property="success", type="boolean", example=true),
             *             @OA\Property(property="message", type="string", example="Book created successfully"),
             *             @OA\Property(property="data", type="object",
             *                 @OA\Property(property="book_id", type="integer", example=1),
             *                 @OA\Property(property="title", type="string", example="Book Title"),
             *                 @OA\Property(property="author", type="string", example="Author Name"),
             *                 @OA\Property(property="description", type="string", example="Description"),
             *                 @OA\Property(property="year", type="integer", example=2025)
             *             ),
             *         )
             *     ),
             *     @OA\Response(
             *         response=422,
             *         description="Validation error",
             *         @OA\JsonContent(
             *             @OA\Property(property="success", type="boolean", example=false),
             *             @OA\Property(property="message", type="string", example="Title is required or year not a number")
             *         )
             *     ),
             * 
             * 
             * )
             */
    public function store(Request $request)
    {
        $data = $request->only(['title', 'author', 'description', 'year']);
        $result = $this->bookService->createBook($data);
        if($result){

        }
        if (!empty($result)) {
            $payload = [
                'success' => $result['success'],
                'message' => $result['message'],
                'data' => $result['data'],
            ];
            return response()->json($payload, $result['status']);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unexpected response from service',
            'data' => null
        ], 500);
    }

    /**
     * @OA\Get(
     *     path="/api/books/{id}",
     *     summary="Get a book by ID",
     *     description="Retrieves a book record by its ID.",
     *     operationId="getBook",
     *     tags={"Book"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="The ID of the book",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Book retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Book retrieved successfully"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="book_id", type="integer", example=1),
     *                 @OA\Property(property="title", type="string", example="Book Title"),
     *                 @OA\Property(property="author", type="string", example="Author Name"),
     *                 @OA\Property(property="description", type="string", example="Description"),
     *                 @OA\Property(property="year", type="integer", example=2025)
     *             ),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Book not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Book not found")
     *         )
     *     )
     * )
     */
public function show($id)
{
$result = $this->bookService->getBook($id);
return response()->json($result, $result['status']);
}

    /**
     * @OA\Put(
     *     path="/api/books/{id}",
     *     summary="Update a book",
     *     description="Updates a book record by its ID.",
     *     operationId="updateBook",
     *     tags={"Book"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="The ID of the book",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Book Title"),
     *             @OA\Property(property="author", type="string", example="Author Name"),
     *             @OA\Property(property="description", type="string", example="Description"),
     *             @OA\Property(property="year", type="integer", example=2025)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Book updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Book updated successfully"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="title", type="string", example="Book Title"),
     *                 @OA\Property(property="author", type="string", example="Author Name"),
     *                 @OA\Property(property="description", type="string", example="Description"),
     *                 @OA\Property(property="year", type="integer", example=2025)
     *             ),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Book not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Book not found")
     *         )
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $data = $request->only(['title', 'author', 'description', 'year']);
        $result = $this->bookService->updateBook($id, $data);
        if (!empty($result)) {
            $payload = [
                'success' => $result['success'],
                'message' => $result['message'],
                'data' => $result['data'],
            ];
            return response()->json($payload, $result['status']);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Unexpected response from service',
            'data' => null
        ], 500);
    }

    /**
     * @OA\Delete(
     *     path="/api/books/{id}",
     *     summary="Delete a book",
     *     description="Deletes a book record by its ID.",
     *     operationId="deleteBook",
     *     tags={"Book"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="The ID of the book",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Book deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Book deleted successfully"),
     *             @OA\Property(property="data", type="null"),
     *             @OA\Property(property="status_code", type="integer", example=200)
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Book not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Book not found")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        $deleted = $this->bookService->deleteBook($id);
        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Book deleted successfully',
                'data' => null,
                'status_code' => 200
            ], 200);
        }
        return response()->json([
            'success' => false,
            'message' => 'Book not found',
            'data' => null,
            'status_code' => 404
        ], 404);
    }
}
