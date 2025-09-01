<?php

namespace Usuario\BiblioteKaPhp;

class Library
{
    private OpenLibraryAPI $api;
    private array $books = [];

    public function __construct()
    {
        $this->api = new OpenLibraryAPI();
    }

    /**
     * Busca libros en la API y los agrega a la colección de la biblioteca.
     * @param string $query
     * @return array Un array de objetos Book.
     */
    public function findAndAddBooks(string $query): array
    {
        $results = $this->api->searchBooks($query);
        $foundBooks = [];

        foreach ($results as $item) {
            $title = $item['title'] ?? 'Título no disponible';
            $author = $item['author_name'][0] ?? 'Autor no disponible';
            $isbn = $item['isbn'][0] ?? null;

            // Filtra los resultados para que solo se agreguen libros
            // (puedes mejorar esta lógica para ser más específica)
            if (
                !str_contains($title, 'TAZA') && 
                !str_contains($title, 'LIBRETA') && 
                !str_contains($title, 'CUADERNO') &&
                !str_contains($title, 'BOLSA') &&
                !str_contains($title, 'TARJETERO')
            ) {
                $book = new Book($title, $author, $isbn);
                $this->addBook($book); // Agrega el libro usando el nuevo método
                $foundBooks[] = $book;
            }
        }

        return $foundBooks;
    }

    /**
     * Agrega un objeto Book a la colección de la biblioteca.
     * @param Book $book
     */
    public function addBook(Book $book): void
    {
        // Verifica si el libro ya existe en la colección antes de agregarlo
        foreach ($this->books as $existingBook) {
            if ($existingBook->getIsbn() === $book->getIsbn() && $book->getIsbn() !== null) {
                return; // No agrega el libro si ya existe
            }
        }
        $this->books[] = $book;
    }

    /**
     * Elimina un libro de la colección de la biblioteca usando su ISBN.
     * @param string $isbn El ISBN del libro a eliminar.
     * @return bool True si el libro fue eliminado, false si no se encontró.
     */
    public function removeBookByIsbn(string $isbn): bool
    {
        foreach ($this->books as $index => $book) {
            if ($book->getIsbn() === $isbn) {
                unset($this->books[$index]);
                $this->books = array_values($this->books); // Reindexa el array
                return true;
            }
        }
        return false;
    }

    /**
     * Obtiene todos los libros en la colección actual de la biblioteca.
     * @return array
     */
    public function getAllBooks(): array
    {
        return $this->books;
    }
}