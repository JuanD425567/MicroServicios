<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use App\Services\BookService;
use Illuminate\Http\Response;
use App\Services\AuthorService;
use App\Services\NotificationService; //

class BookController extends Controller
{
    use ApiResponser;

    /**
     * El servicio para consumir el microservicio de libros
     * @var BookService
     */
    public $bookService;

    /**
     * El servicio para consumir el microservicio de autores
     * @var AuthorService
     */
    public $authorService;

    /**
     * El servicio para consumir el microservicio de notificaciones (Servicio 18)
     * @var NotificationService
     */
    public $notificationService; //

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        BookService $bookService,
        AuthorService $authorService,
        NotificationService $notificationService // Inyectamos el servicio
    ) {
        $this->bookService = $bookService;
        $this->authorService = $authorService;
        $this->notificationService = $notificationService; //
    }

    /**
     * Retrieve and show all the Books
     * @return Illuminate\Http\Response
     */
    public function index()
    {
        return $this->successResponse($this->bookService->obtainBooks());
    }

    /**
     * Crea un libro y dispara una notificación automática
     * @return Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // 1. Validamos que el autor existe antes de crear el libro
        $this->authorService->obtainAuthor($request->author_id);

        // 2. Creamos el libro en el microservicio de libros
        $book = $this->bookService->createBook($request->all());

        // 3. Generamos la notificación automática en el microservicio 18
        $this->notificationService->createNotification([
            'user_id' => 1, // ID de usuario administrativo por defecto
            'type' => 'Inventario',
            'title' => 'Nuevo Libro en Catálogo',
            'message' => "Se ha registrado el libro con éxito."
        ]);

        return $this->successResponse($book, Response::HTTP_CREATED);
    }

    /**
     * Obtain and show an instance of Book
     * @return Illuminate\Http\Response
     */
    public function show($book)
    {
        return $this->successResponse($this->bookService->obtainBook($book));
    }

    /**
     * Updated an instance of Book
     * @return Illuminate\Http\Response
     */
    public function update(Request $request, $book)
    {
        // Validate author_id if provided
        if ($request->has('author_id')) {
            $this->authorService->obtainAuthor($request->author_id);
        }

        return $this->successResponse($this->bookService->editBook($request->all(), $book));
    }

    /**
     * Removes an instance of Book
     * @return Illuminate\Http\Response
     */
    public function destroy($book)
    {
        return $this->successResponse($this->bookService->deleteBook($book));
    }
}