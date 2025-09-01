<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador y Biblioteca de Libros</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="main-content"> <div class="container mt-5">
            <h1 class="text-center">Mi BiblioteKa en Línea PHP</h1>
            <p class="text-center text-muted">Explora los libros mejor calificados o busca nuevos títulos.</p>

            <h2 class="mt-5 mb-3 text-center">Libros Populares</h2>
            <div id="popularBooksCarousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    require_once __DIR__ . '/vendor/autoload.php';
                    use Usuario\BiblioteKaPhp\OpenLibraryAPI;

                    // Instancia la API para obtener los libros populares
                    $api = new OpenLibraryAPI();
                    $popularBooks = $api->getPopularBooks(20); // Obtiene los 20 libros más populares

                    if (!empty($popularBooks)) {
                        $bookGroups = array_chunk($popularBooks, 5); // Agrupa los libros en conjuntos de 5
                        foreach ($bookGroups as $index => $group) {
                            $activeClass = ($index === 0) ? 'active' : '';
                            echo "<div class='carousel-item {$activeClass}'>";
                            echo "<div class='row justify-content-center'>"; // Fila para las tarjetas
                            foreach ($group as $book) {
                                $title = htmlspecialchars($book['title']);
                                $author = implode(', ', $book['author_name'] ?? ['Autor no disponible']);
                                $coverId = $book['cover_i'] ?? null;
                                $coverUrl = $coverId ? "https://covers.openlibrary.org/b/id/{$coverId}-M.jpg" : 'https://via.placeholder.com/150x200.png?text=No+Cover';

                                echo "
                                <div class='col-md-2 d-flex'>
                                    <div class='card mb-4 book-card'>
                                        <img src='{$coverUrl}' class='card-img-top' alt='Portada de {$title}'>
                                        <div class='card-body d-flex flex-column p-2'>
                                            <h6 class='card-title'>{$title}</h6>
                                            <p class='card-text mt-auto'><small class='text-muted'>{$author}</small></p>
                                        </div>
                                    </div>
                                </div>
                                ";
                            }
                            echo "</div>"; // Cierra la fila
                            echo "</div>"; // Cierra el carrusel
                        }
                    } else {
                        echo "<div class='carousel-item active'><p class='text-center'>No se pudieron cargar los libros populares.</p></div>";
                    }
                    ?>
                </div>
                <a class="carousel-control-prev" href="#popularBooksCarousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Anterior</span>
                </a>
                <a class="carousel-control-next" href="#popularBooksCarousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Siguiente</span>
                </a>
            </div>

            <hr class="mt-5 mb-5">

            <h2 class="text-center">Buscador de Libros</h2>
            <form action="" method="get" class="form-inline justify-content-center mb-4">
                <input type="text" name="q" class="form-control-custom mr-sm-2" placeholder="Introduce el título o autor" required>
                <button type="submit" class="btn-custom my-2 my-sm-0">Buscar</button>
            </form>

            <?php
            use Usuario\BiblioteKaPhp\Library;
            // Instancia la clase Library para la funcionalidad de búsqueda y gestión
            $library = new Library();

            // 1. Lógica para buscar libros
            if (isset($_GET['q']) && !empty($_GET['q'])) {
                $searchTerm = $_GET['q'];
                $foundBooks = $library->findAndAddBooks($searchTerm);

                if (!empty($foundBooks)) {
                    echo '<h3 class="mt-4 text-center">Resultados de la búsqueda:</h3>';
                    echo '<div class="row">';
                    foreach ($foundBooks as $book) {
                        $title = htmlspecialchars($book->getTitle());
                        $author = htmlspecialchars($book->getAuthor());
                        $isbn = htmlspecialchars($book->getIsbn() ?? 'No disponible');
                        echo "
                        <div class='col-md-4 mb-4'>
                            <div class='card'>
                                <div class='card-body'>
                                    <h5 class='card-title'>{$title}</h5>
                                    <p class='card-text'>Autor: {$author}</p>
                                    <p class='card-text'>ISBN: {$isbn}</p>
                                </div>
                            </div>
                        </div>
                        ";
                    }
                    echo '</div>';
                } else {
                    echo '<p class="text-center">No se encontraron libros. Intenta con otro término de búsqueda.</p>';
                }
            }
            
            // 2. Lógica para mostrar la colección de libros actual
            $collection = $library->getAllBooks();
            if (!empty($collection)) {
                echo '<h3 class="mt-5 text-center">Mi Colección de Libros:</h3>';
                echo '<div class="row">';
                foreach ($collection as $book) {
                    $title = htmlspecialchars($book->getTitle());
                    $author = htmlspecialchars($book->getAuthor());
                    $isbn = htmlspecialchars($book->getIsbn() ?? 'No disponible');
                    echo "
                    <div class='col-md-4 mb-4'>
                        <div class='card'>
                            <div class='card-body'>
                                <h5 class='card-title'>{$title}</h5>
                                <p class='card-text'>Autor: {$author}</p>
                                <p class='card-text'>ISBN: {$isbn}</p>
                            </div>
                        </div>
                    </div>
                    ";
                }
                echo '</div>';
            } else {
                echo '<p class="text-center">Tu colección de libros está vacía.</p>';
            }
            ?>
        </div>
    </div>
    
    <footer class="footer mt-5">
        <div class="container">
            <p><h5>&copy; 2025 - Todos los derechos reservados - IssaVela_Ingrid</h5></p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>